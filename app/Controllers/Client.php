<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Client extends BaseController
{

    protected string $title = 'Clientes';
    protected string $subtitle = 'Gestión de clientes de Kairis';
    protected string $parent = 'Clientes';
    protected string $page = 'clients';
    protected string $icon = 'fa-solid fa-building';
    protected string $folder = 'backend/';
    protected string $path = 'documents/client/';

    /**
     * Página principal con el listado de clientes.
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
            view($this->folder . 'client/index', $data) .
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

            $MyModel = new \App\Models\ClientModel();

            $parametros = [];
            $arrayExc = ['orderBy', 'orderSort', 'registros'];
            foreach (request()->getPost() as $k => $v) {
                if ($v !== '' && !in_array($k, $arrayExc, true)) {
                    $parametros[$k] = $v;
                }
            }

            $parametrosLike = [];
            foreach (['name', 'vat_number', 'email', 'phone', 'location'] as $campo) {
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

            foreach ($resultado['resultado'] as &$item) {

                $nombre = esc($item->name ?? '-');
                $item->name = '<a href="' . base_url('clients/' . $item->id . '/form/') . '">' . $nombre . '</a>';

                $item->image = !empty($item->image)
                    ? '<img class="avatar" src="' . base_url($this->path . $item->image) . '" alt="' . $nombre . '">'
                    : '-';

                $item->vat_number = esc($item->vat_number ?? '-');

                $location = esc($item->location ?? '');
                $state = '';
                if (!empty($item->state)) {
                    $state = \App\Helpers\Country::$states[$item->state] ?? $item->state;
                    $state = esc($state);
                }

                if ($location !== '' && $state !== '') {
                    $item->location = $location . '<br/>(' . $state . ')';
                } elseif ($location !== '') {
                    $item->location = $location;
                } elseif ($state !== '') {
                    $item->location = '(' . $state . ')';
                } else {
                    $item->location = '-';
                }

                $item->phone = esc($item->phone ?? '-');
                $item->email = esc($item->email ?? '-');

                $item->status = ($item->status == 1)
                    ? '<div class="cl-toggle-switch"><label class="cl-switch"><input type="checkbox" checked onclick="switchToggle(\'status\', ' . $item->id . ', 0)"><span></span></label></div>'
                    : '<div class="cl-toggle-switch"><label class="cl-switch"><input type="checkbox" onclick="switchToggle(\'status\', ' . $item->id . ', 1)"><span></span></label></div>';

                $item->actions = '<div class="buttons is-centered"><a href="' . base_url('clients/' . $item->id . '/form/') . '" class="hz-action" title="Editar"><span class="icon"><i class="fa-solid fa-pen"></i></span></a><a class="hz-action is-danger" onclick="javascript:eliminar(' . $item->id . ');" title="Eliminar"><span class="icon"><i class="fa-solid fa-trash-can"></i></span></a></div>';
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
        $MyModel = new \App\Models\ClientModel();
        $AdministratorModel = new \App\Models\AdministratorModel();

        $data = [
            'parent' => $this->parent,
            'title' => isset($id) ? 'Editar cliente' : 'Nuevo cliente',
            'subtitle' => $this->subtitle,
            'page' => $this->page,
            'icon' => $this->icon,
            'action' => isset($id) ? 'update' : 'add',
            'administrators' => $AdministratorModel->where('status', 1)->orderBy('name', 'ASC')->findAll(),
        ];

        if (isset($id)) {
            $data['client'] = $MyModel->find($id);
            if (!$data['client']) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Elemento no encontrado');
            }
        }

        return view($this->folder . 'layout/header', $data) .
            view($this->folder . 'client/form', $data) .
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
            $MyModel = new \App\Models\ClientModel();
            $action = request()->getPost('action');
            $id = (int) request()->getPost('id');

            $parametros = [];
            foreach ((request()->getPost() ?? []) as $k => $v) {
                if (in_array($k, ['action', 'id'], true)) {
                    continue;
                }
                $parametros[$k] = ($v !== '') ? $v : null;
            }

            if (!array_key_exists('status', $parametros) || $parametros['status'] === null) {
                $parametros['status'] = ($action === 'update') ? 0 : 1;
            }

            $file = request()->getFile('image');
            if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
                if (!$file->isValid() || $file->hasMoved()) {
                    return response()->setJSON(['status' => false, 'message' => 'La imagen no es válida']);
                }

                $image = \App\Helpers\File::uploadSingle('image', ROOTPATH . $this->path, null, IMAGE_FILES);
                if (!$image) {
                    return response()->setJSON(['status' => false, 'message' => 'Error al subir la imagen. Compruebe el formato del archivo']);
                }

                $parametros['image'] = $image;
            }

            switch ($action) {
                case 'update':
                    $parametros['id'] = $id;
                    $resultado = $MyModel->update($id, $parametros);
                    if (!$resultado) {
                        throw new \Exception($MyModel->errors() ? implode('<br/>', $MyModel->errors()) : 'Error en la actualización');
                    }
                    \App\Helpers\Audit::register('CLIENT_UPDATE', null, $id);
                    $mensaje = 'Actualización correcta';
                    break;

                default:
                    $resultado = $MyModel->insert($parametros);
                    if (!$resultado) {
                        throw new \Exception($MyModel->errors() ? implode('<br/>', $MyModel->errors()) : 'Error en la inserción');
                    }
                    \App\Helpers\Audit::register('CLIENT_CREATE', null, (int) $resultado);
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
        $MyModel = new \App\Models\ClientModel();

        $id = request()->getPost('id');
        if (!$id) {
            return response()->setJSON(['status' => false, 'message' => 'Elemento no encontrado']);
        }

        $arrayIds = is_array($id) ? $id : [$id];

        foreach ($arrayIds as $value) {
            $clientId = (int) $value;
            if (!$MyModel->delete($clientId)) {
                return response()->setJSON(['status' => false, 'message' => 'Error en la eliminación']);
            }
            \App\Helpers\Audit::register('CLIENT_DELETE', null, $clientId);
        }

        return response()->setJSON(['status' => true, 'message' => 'Eliminación correcta']);
    }

    /**
     * Eliminación de la imagen asociada a un elemento.
     * @author Juampe Ruiz
     * @version 1.0
     */
    public function deleteImage(): ResponseInterface
    {
        $MyModel = new \App\Models\ClientModel();

        $id = request()->getPost('id');
        if (!$id) {
            return response()->setJSON(['status' => false, 'message' => 'Elemento no encontrado']);
        }

        $item = $MyModel->find($id);
        if (!$item) {
            return response()->setJSON(['status' => false, 'message' => 'Elemento no encontrado']);
        }

        if (!empty($item->image) && file_exists(ROOTPATH . $this->path . $item->image)) {
            unlink(ROOTPATH . $this->path . $item->image);
        }

        if (!$MyModel->update($id, ['image' => null])) {
            return response()->setJSON(['status' => false, 'message' => 'Error en la eliminación']);
        }

        \App\Helpers\Audit::register('CLIENT_IMAGE_DELETE', null, (int) $id);

        return response()->setJSON(['status' => true, 'message' => 'Eliminación correcta']);
    }

    /**
     * Actualización del estado de un elemento.
     * @author Juampe Ruiz
     * @version 1.0
     */
    public function status(): ResponseInterface
    {
        $campo = request()->getPost('switch');
        if ($campo !== 'status') {
            return response()->setJSON(['status' => false, 'message' => 'Campo no permitido']);
        }

        $id = (int) request()->getPost('id');
        $MyModel = new \App\Models\ClientModel();
        $result = $MyModel->update($id, [
            $campo => (int) request()->getPost('value') ? 1 : 0,
        ]);

        if ($result) {
            \App\Helpers\Audit::register('CLIENT_UPDATE', null, $id);
        }

        return response()->setJSON([
            'status' => (bool) $result,
            'message' => $result ? 'Estado actualizado' : 'Error al actualizar el estado',
        ]);
    }
}
