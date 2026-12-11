<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Project extends BaseController
{

    protected string $title = 'Proyectos';
    protected string $subtitle = 'Gestión de proyectos de Kairis';
    protected string $parent = 'Proyectos';
    protected string $page = 'projects';
    protected string $icon = 'fa-solid fa-diagram-project';
    protected string $folder = 'backend/';

    /**
     * Página principal con el listado de proyectos.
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
            'clients' => (new \App\Models\ClientModel())->orderBy('name', 'ASC')->findAll(),
        ];

        return view($this->folder . 'layout/header', $data) .
            view($this->folder . 'project/index', $data) .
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

            $MyModel = new \App\Models\ProjectModel();

            $parametros = [];
            $arrayExc = ['orderBy', 'orderSort', 'registros'];
            foreach (request()->getPost() as $k => $v) {
                if ($v !== '' && !in_array($k, $arrayExc, true)) {
                    $parametros[$k] = $v;
                }
            }

            $parametrosLike = [];
            foreach (['title', 'description'] as $campo) {
                if (isset($parametros[$campo])) {
                    $parametrosLike[$campo] = $parametros[$campo];
                    unset($parametros[$campo]);
                }
            }

            $ordenes = [
                'id' => 'id',
                'title' => 'title',
                'status' => 'status',
                'start_date' => 'start_date',
                'budget' => 'budget',
            ];
            $orderBy = $ordenes[request()->getPost('orderBy')] ?? 'title';
            $orderSortPost = request()->getPost('orderSort');
            $orderSort = in_array($orderSortPost, ['ASC', 'DESC'], true) ? $orderSortPost : 'ASC';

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

            $clientes = [];
            foreach ((new \App\Models\ClientModel())->select('id, name')->findAll() as $cliente) {
                $clientes[(int) $cliente->id] = $cliente->name;
            }

            foreach ($resultado['resultado'] as &$item) {

                $nombre = esc($item->title ?? '-');
                $item->title = '<a href="' . base_url('projects/' . $item->id . '/form/') . '">' . $nombre . '</a>';

                $item->client_name = esc($clientes[(int) ($item->id_client ?? 0)] ?? '-');

                $item->status = \App\Models\ProjectModel::$status_tag[$item->status] ?? esc($item->status ?? '-');

                $porcentaje = round((float) $item->percentage, 2);
                $item->percentage = '<div class="is-inline-flex is-align-items-center" style="gap:.6rem;"><div class="hz-progress"><span style="width:' . $porcentaje . '%"></span></div><small>' . $porcentaje . '%</small></div>';

                $item->budget = number_format((float) $item->budget, 2, ',', '.') . ' €';

                $item->start_date = !empty($item->start_date) ? date('d/m/Y', strtotime($item->start_date)) : '-';
                $item->end_date = !empty($item->end_date) ? date('d/m/Y', strtotime($item->end_date)) : '-';

                $item->actions = '<div class="buttons is-centered"><a href="' . base_url('projects/' . $item->id . '/form/') . '" class="hz-action" title="Editar"><span class="icon"><i class="fa-solid fa-pen"></i></span></a><a class="hz-action is-danger" onclick="javascript:eliminar(' . $item->id . ');" title="Eliminar"><span class="icon"><i class="fa-solid fa-trash-can"></i></span></a></div>';
            }

            return response()->setJSON(['status' => true, 'message' => $resultado['total'] . ' resultado(s) encontrados', 'object' => $resultado]);

        } catch (\Exception $e) {
            return response()->setJSON(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Formulario de inserción y modificación de un elemento.
     * @param int|null $id Id del elemento a modificar
     * @author Juampe Ruiz
     * @version 1.0
     */
    public function form($id = null): string
    {
        $MyModel = new \App\Models\ProjectModel();

        $data = [
            'parent' => $this->parent,
            'title' => isset($id) ? 'Editar proyecto' : 'Nuevo proyecto',
            'subtitle' => $this->subtitle,
            'page' => $this->page,
            'icon' => $this->icon,
            'action' => isset($id) ? 'update' : 'add',
            'clients' => (new \App\Models\ClientModel())->orderBy('name', 'ASC')->findAll(),
        ];

        if (isset($id)) {
            $data['project'] = $MyModel->find($id);
            if (!$data['project']) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Elemento no encontrado');
            }
        }

        return view($this->folder . 'layout/header', $data) .
            view($this->folder . 'project/form', $data) .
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
            $MyModel = new \App\Models\ProjectModel();
            $action = request()->getPost('action');
            $id = (int) request()->getPost('id');

            $parametros = [];
            foreach ((request()->getPost() ?? []) as $k => $v) {
                if (in_array($k, ['action', 'id'], true)) {
                    continue;
                }
                $parametros[$k] = ($v !== '') ? $v : null;
            }

            $parametros['id_client'] = !empty($parametros['id_client'] ?? null) ? (int) $parametros['id_client'] : null;

            if ($action === 'add') {
                $parametros['status'] = ($parametros['status'] ?? null) ?: 'PENDING';
                $parametros['percentage'] = ($parametros['percentage'] ?? null) ?: 0;
                $parametros['budget'] = ($parametros['budget'] ?? null) ?: 0;
                $parametros['hourly_rate'] = ($parametros['hourly_rate'] ?? null) ?: 0;
            } else {
                // No sobrescribir los enumerados y decimales obligatorios si llegan vacíos.
                foreach (['status', 'percentage', 'budget', 'hourly_rate'] as $campo) {
                    if (($parametros[$campo] ?? null) === null) {
                        unset($parametros[$campo]);
                    }
                }
            }

            $idClient = $parametros['id_client'];

            switch ($action) {
                case 'update':
                    $parametros['id'] = $id;
                    $resultado = $MyModel->update($id, $parametros);
                    if (!$resultado) {
                        throw new \Exception($MyModel->errors() ? implode('<br/>', $MyModel->errors()) : 'Error en la actualización');
                    }
                    \App\Helpers\Audit::register('PROJECT_UPDATE', null, $idClient, $id);
                    $mensaje = 'Actualización correcta';
                    break;

                default:
                    $resultado = $MyModel->insert($parametros);
                    if (!$resultado) {
                        throw new \Exception($MyModel->errors() ? implode('<br/>', $MyModel->errors()) : 'Error en la inserción');
                    }
                    \App\Helpers\Audit::register('PROJECT_CREATE', null, $idClient, (int) $resultado);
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
        $MyModel = new \App\Models\ProjectModel();

        $id = request()->getPost('id');
        if (!$id) {
            return response()->setJSON(['status' => false, 'message' => 'Elemento no encontrado']);
        }

        $arrayIds = is_array($id) ? $id : [$id];

        foreach ($arrayIds as $value) {
            $projectId = (int) $value;
            $item = $MyModel->find($projectId);
            $idClient = !empty($item->id_client) ? (int) $item->id_client : null;

            if (!$MyModel->delete($projectId)) {
                return response()->setJSON(['status' => false, 'message' => 'Error en la eliminación']);
            }
            \App\Helpers\Audit::register('PROJECT_DELETE', null, $idClient, $projectId);
        }

        return response()->setJSON(['status' => true, 'message' => 'Eliminación correcta']);
    }
}
