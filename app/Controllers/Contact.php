<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Contact extends BaseController
{

    protected string $title = 'Contactos';
    protected string $subtitle = 'Gestión de contactos para clientes';
    protected string $parent = 'Contactos';
    protected string $page = 'contacts';
    protected string $icon = 'fa-solid fa-address-book';
    protected string $folder = 'backend/';

    /**
     * Página principal con el listado de contactos.
     * @author Juampe Ruiz
     * @version 1.0
     */
    public function index(): string
    {

        $ClientModel = new \App\Models\ClientModel();

        $data = [
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'page' => $this->page,
            'icon' => $this->icon,
            'clients' => $ClientModel->orderBy('name', 'ASC')->findAll(),
        ];

        return view($this->folder . 'layout/header', $data) .
            view($this->folder . 'contact/index', $data) .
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

            $MyModel = new \App\Models\ContactModel();

            $parametros = [];
            $arrayExc = ['orderBy', 'orderSort', 'registros'];
            foreach (request()->getPost() as $k => $v) {
                if ($v !== '' && !in_array($k, $arrayExc, true)) {
                    $parametros[$k] = $v;
                }
            }

            $parametrosLike = [];
            foreach (['name', 'surname', 'email', 'phone'] as $campo) {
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

                $nombreCompleto = trim(($item->name ?? '') . ' ' . ($item->surname ?? ''));
                $nombre = esc($nombreCompleto !== '' ? $nombreCompleto : '-');
                $item->name = '<a href="' . base_url('contacts/' . $item->id . '/form/') . '">' . $nombre . '</a>';

                $item->client_name = esc($clientes[(int) ($item->id_client ?? 0)] ?? '-');
                $item->phone = esc($item->phone ?? '-');
                $item->email = esc($item->email ?? '-');
                $item->created_at = !empty($item->created_at) ? date('d/m/Y', strtotime($item->created_at)) : '-';

                $item->actions = '<div class="buttons is-centered"><a href="' . base_url('contacts/' . $item->id . '/form/') . '" class="hz-action" title="Editar"><span class="icon"><i class="fa-solid fa-pen"></i></span></a><a class="hz-action is-danger" onclick="javascript:eliminar(' . $item->id . ');" title="Eliminar"><span class="icon"><i class="fa-solid fa-trash-can"></i></span></a></div>';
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
        $MyModel = new \App\Models\ContactModel();
        $ClientModel = new \App\Models\ClientModel();

        $data = [
            'parent' => $this->parent,
            'title' => isset($id) ? 'Editar contacto' : 'Nuevo contacto',
            'subtitle' => $this->subtitle,
            'page' => $this->page,
            'icon' => $this->icon,
            'action' => isset($id) ? 'update' : 'add',
            'clients' => $ClientModel->orderBy('name', 'ASC')->findAll(),
        ];

        if (isset($id)) {
            $data['contact'] = $MyModel->find($id);
            if (!$data['contact']) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Elemento no encontrado');
            }
        }

        return view($this->folder . 'layout/header', $data) .
            view($this->folder . 'contact/form', $data) .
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
            $MyModel = new \App\Models\ContactModel();
            $action = request()->getPost('action');
            $id = (int) request()->getPost('id');

            $parametros = [];
            foreach ((request()->getPost() ?? []) as $k => $v) {
                if (in_array($k, ['action', 'id'], true)) {
                    continue;
                }
                $parametros[$k] = ($v !== '') ? $v : null;
            }

            switch ($action) {
                case 'update':
                    $parametros['id'] = $id;
                    $resultado = $MyModel->update($id, $parametros);
                    if (!$resultado) {
                        throw new \Exception($MyModel->errors() ? implode('<br/>', $MyModel->errors()) : 'Error en la actualización');
                    }
                    \App\Helpers\Audit::register('CONTACT_UPDATE', null, !empty($parametros['id_client']) ? (int) $parametros['id_client'] : null);
                    $mensaje = 'Actualización correcta';
                    break;

                default:
                    $resultado = $MyModel->insert($parametros);
                    if (!$resultado) {
                        throw new \Exception($MyModel->errors() ? implode('<br/>', $MyModel->errors()) : 'Error en la inserción');
                    }
                    \App\Helpers\Audit::register('CONTACT_CREATE', null, !empty($parametros['id_client']) ? (int) $parametros['id_client'] : null);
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
        $MyModel = new \App\Models\ContactModel();

        $id = request()->getPost('id');
        if (!$id) {
            return response()->setJSON(['status' => false, 'message' => 'Elemento no encontrado']);
        }

        $arrayIds = is_array($id) ? $id : [$id];

        foreach ($arrayIds as $value) {
            $contact = $MyModel->find((int) $value);
            $idClient = !empty($contact?->id_client) ? (int) $contact->id_client : null;

            if (!$MyModel->delete((int) $value)) {
                return response()->setJSON(['status' => false, 'message' => 'Error en la eliminación']);
            }

            \App\Helpers\Audit::register('CONTACT_DELETE', null, $idClient);
        }

        return response()->setJSON(['status' => true, 'message' => 'Eliminación correcta']);
    }
}
