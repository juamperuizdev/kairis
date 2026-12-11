<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Service extends BaseController
{

    protected string $title = 'Servicios';
    protected string $subtitle = 'Gestión de servicios de Kairis';
    protected string $parent = 'Servicios';
    protected string $page = 'services';
    protected string $icon = 'fa-solid fa-server';
    protected string $folder = 'backend/';

    /**
     * Página principal con el listado de servicios.
     * @author Juampe Ruiz
     * @version 1.0
     */
    public function index(): string
    {

        $data = [
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'page' => $this->page,
            'icon' => $this->icon,
        ];

        return view($this->folder . 'layout/header', $data) .
            view($this->folder . 'service/index', $data) .
            view($this->folder . 'layout/footer', $data);
    }

    /**
     * Función de búsqueda de elementos y paginación.
     * @param int|null $pagina Número de página
     * @author Juampe Ruiz
     * @version 1.0
     */
    public function search($pagina = null): ResponseInterface
    {
        try {

            $MyModel = new \App\Models\ServiceModel();

            $parametros = [];
            $arrayExc = ['orderBy', 'orderSort', 'registros'];
            foreach (request()->getPost() as $k => $v) {
                if ($v !== '' && !in_array($k, $arrayExc, true)) {
                    $parametros[$k] = $v;
                }
            }

            $parametrosLike = [];
            foreach (['name', 'description'] as $campo) {
                if (isset($parametros[$campo])) {
                    $parametrosLike[$campo] = $parametros[$campo];
                    unset($parametros[$campo]);
                }
            }

            $orderBy = request()->getPost('orderBy') ?: 'name';
            $orderSort = request()->getPost('orderSort') ?: 'ASC';

            $limite = (request()->getPost('registros')) ? request()->getPost('registros') : 0;
            $inicio = (!isset($pagina)) ? 0 : ($pagina - 1) * $limite;

            if (request()->getPost('registros') != "") {
                $uri = service('uri');
                $config['base_url'] = base_url($uri->getSegment(1) . '/' . $uri->getSegment(2)) . "/";
                $config['per_page'] = request()->getPost('registros');
                $inicio = (!isset($pagina)) ? 0 : ($pagina - 1) * $config['per_page'];
                $limite = $config['per_page'];
            }

            $resultado['resultado'] = $MyModel->where($parametros)->like($parametrosLike)->orderBy($orderBy, $orderSort)->findAll($limite, $inicio);
            if (!$resultado['resultado']) {
                throw new \Exception('Sin resultado(s)');
            }
            $resultado['total'] = $MyModel->where($parametros)->like($parametrosLike)->countAllResults();

            if (isset($config['per_page']) && ($resultado['total'] > $config['per_page'])) {
                $pager = service('pager');
                $resultado['pagination'] = $pager->makeLinks(($pagina) ?? 1, $config['per_page'], $resultado['total'], 'pagination');
            }

            $ClientModel = new \App\Models\ClientModel();
            $clientes = [];
            foreach ($ClientModel->select('id, name')->findAll() as $cliente) {
                $clientes[(int) $cliente->id] = $cliente->name;
            }

            foreach ($resultado['resultado'] as &$item) {

                $nombre = esc($item->name ?? '-');
                $item->name = '<a href="' . base_url('services/' . $item->id . '/form/') . '">' . $nombre . '</a>';

                $item->client_name = esc($clientes[(int) ($item->id_client ?? 0)] ?? '-');

                $item->type = \App\Models\ServiceModel::$type_tag[$item->type] ?? esc($item->type ?? '-');
                $item->status = \App\Models\ServiceModel::$status_tag[$item->status] ?? esc($item->status ?? '-');
                $item->billing_cycle = \App\Models\ServiceModel::$billing_cycle_tag[$item->billing_cycle] ?? esc($item->billing_cycle ?? '-');

                $item->auto_renew_enabled = ($item->auto_renew_enabled == 1)
                    ? '<div class="cl-toggle-switch"><label class="cl-switch"><input type="checkbox" checked onclick="switchToggle(\'auto_renew_enabled\', ' . $item->id . ', 0)"><span></span></label></div>'
                    : '<div class="cl-toggle-switch"><label class="cl-switch"><input type="checkbox" onclick="switchToggle(\'auto_renew_enabled\', ' . $item->id . ', 1)"><span></span></label></div>';

                $item->actions = '<div class="buttons is-centered"><a href="' . base_url('services/' . $item->id . '/form/') . '" class="hz-action" title="Editar"><span class="icon"><i class="fa-solid fa-pen"></i></span></a><a href="' . base_url('services/' . $item->id . '/renewals/') . '" class="hz-action" title="Renovaciones"><span class="icon"><i class="fa-solid fa-arrows-rotate"></i></span></a><a class="hz-action is-danger" onclick="javascript:eliminar(' . $item->id . ');" title="Eliminar"><span class="icon"><i class="fa-solid fa-trash-can"></i></span></a></div>';
            }

            return response()->setJSON(['status' => true, 'message' => $resultado['total'] . ' resultado(s) encontrados', 'object' => $resultado]);

        } catch (\Exception $e) {
            return response()->setJSON(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Formulario de inserción y modificación de un elemento.
     * @param int|null $id Id del elemento a modificar
     * @param string|null $focus Sección en la que posicionar la vista
     * @author Juampe Ruiz
     * @version 1.1
     */
    public function form($id = null, $focus = null): string
    {
        $MyModel = new \App\Models\ServiceModel();
        $ClientModel = new \App\Models\ClientModel();
        $ProjectModel = new \App\Models\ProjectModel();
        $ProviderModel = new \App\Models\ProviderModel();

        $data = [
            'parent' => $this->parent,
            'title' => isset($id) ? 'Editar servicio' : 'Nuevo servicio',
            'subtitle' => $this->subtitle,
            'page' => $this->page,
            'icon' => $this->icon,
            'action' => isset($id) ? 'update' : 'add',
            'clients' => $ClientModel->orderBy('name', 'ASC')->findAll(),
            'projects' => $ProjectModel->orderBy('title', 'ASC')->findAll(),
            'providers' => $ProviderModel->orderBy('name', 'ASC')->findAll(),
        ];

        // URL de retorno por defecto tras guardar o cancelar
        $data['return_url'] = base_url('services/');

        if (isset($id)) {
            $data['service'] = $MyModel->find($id);
            if (!$data['service']) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Elemento no encontrado');
            }
            $data['renewals'] = (new \App\Models\RenewalModel())->where('id_service', $id)->orderBy('renewal_date', 'DESC')->findAll();

            // Acceso directo a las renovaciones del servicio
            if ($focus === 'renewals') {
                $data['focus'] = 'renewals';
                $data['title'] = 'Renovaciones del servicio';
                $data['subtitle'] = $data['service']->name;
                $data['return_url'] = base_url('services/' . $id . '/renewals/');
            }
        }

        return view($this->folder . 'layout/header', $data) .
            view($this->folder . 'service/form', $data) .
            view($this->folder . 'layout/footer', $data);
    }

    /**
     * Guardado de un elemento (alta o edición).
     * @author Juampe Ruiz
     * @version 1.0
     */
    public function save(): ResponseInterface
    {
        try {
            $MyModel = new \App\Models\ServiceModel();
            $action = request()->getPost('action');
            $id = (int) request()->getPost('id');

            $parametros = [];
            foreach ((request()->getPost() ?? []) as $k => $v) {
                if (in_array($k, ['action', 'id'], true)) {
                    continue;
                }
                $parametros[$k] = ($v !== '') ? $v : null;
            }

            // Los interruptores no se envían cuando están desactivados.
            $parametros['auto_renew_enabled'] = request()->getPost('auto_renew_enabled') ? 1 : 0;

            if ($action === 'add') {
                $parametros['status'] = ($parametros['status'] ?? null) ?: 'ACTIVE';
                $parametros['type'] = ($parametros['type'] ?? null) ?: 'DOMAIN';
                $parametros['billing_cycle'] = ($parametros['billing_cycle'] ?? null) ?: 'ANNUAL';
            } else {
                // No sobrescribir los enumerados obligatorios si llegan vacíos.
                foreach (['status', 'type', 'billing_cycle'] as $campo) {
                    if (($parametros[$campo] ?? null) === null) {
                        unset($parametros[$campo]);
                    }
                }
            }

            $idClient = !empty($parametros['id_client']) ? (int) $parametros['id_client'] : null;
            $idProject = !empty($parametros['id_project']) ? (int) $parametros['id_project'] : null;

            switch ($action) {
                case 'update':
                    $parametros['id'] = $id;
                    $resultado = $MyModel->update($id, $parametros);
                    if (!$resultado) {
                        throw new \Exception($MyModel->errors() ? implode('<br/>', $MyModel->errors()) : 'Error en la actualización');
                    }
                    \App\Helpers\Audit::register('SERVICE_UPDATE', null, $idClient, $idProject);
                    $mensaje = 'Actualización correcta';
                    break;

                default:
                    $resultado = $MyModel->insert($parametros);
                    if (!$resultado) {
                        throw new \Exception($MyModel->errors() ? implode('<br/>', $MyModel->errors()) : 'Error en la inserción');
                    }
                    \App\Helpers\Audit::register('SERVICE_CREATE', null, $idClient, $idProject);
                    $mensaje = 'Inserción correcta';
                    break;
            }

            return response()->setJSON(['status' => true, 'message' => $mensaje]);
        } catch (\Exception $e) {
            return response()->setJSON(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Eliminación de uno o varios elementos seleccionados.
     * @author Juampe Ruiz
     * @version 1.0
     */
    public function delete(): ResponseInterface
    {
        $MyModel = new \App\Models\ServiceModel();

        $id = request()->getPost('id');
        if (!$id) {
            return response()->setJSON(['status' => false, 'message' => 'Elemento no encontrado']);
        }

        $arrayIds = is_array($id) ? $id : [$id];

        foreach ($arrayIds as $value) {
            $serviceId = (int) $value;
            $servicio = $MyModel->find($serviceId);
            $idClient = !empty($servicio->id_client) ? (int) $servicio->id_client : null;
            $idProject = !empty($servicio->id_project) ? (int) $servicio->id_project : null;

            if (!$MyModel->delete($serviceId)) {
                return response()->setJSON(['status' => false, 'message' => 'Error en la eliminación']);
            }
            \App\Helpers\Audit::register('SERVICE_DELETE', null, $idClient, $idProject);
        }

        return response()->setJSON(['status' => true, 'message' => 'Eliminación correcta']);
    }

    /**
     * Actualización de los interruptores de un elemento.
     * @author Juampe Ruiz
     * @version 1.0
     */
    public function status(): ResponseInterface
    {
        $campo = request()->getPost('switch');
        if (!in_array($campo, ['auto_renew_enabled'], true)) {
            return response()->setJSON(['status' => false, 'message' => 'Campo no permitido']);
        }

        $id = (int) request()->getPost('id');
        $MyModel = new \App\Models\ServiceModel();
        $servicio = $MyModel->find($id);
        $result = $MyModel->update($id, [
            $campo => (int) request()->getPost('value') ? 1 : 0,
        ]);

        if ($result) {
            $idClient = !empty($servicio->id_client) ? (int) $servicio->id_client : null;
            $idProject = !empty($servicio->id_project) ? (int) $servicio->id_project : null;
            \App\Helpers\Audit::register('SERVICE_UPDATE', null, $idClient, $idProject);
        }

        return response()->setJSON([
            'status' => (bool) $result,
            'message' => $result ? 'Estado actualizado' : 'Error al actualizar el estado',
        ]);
    }
}
