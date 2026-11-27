<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Administrator extends BaseController
{

    protected string $title = 'Administradores';
    protected string $subtitle = 'Altas, edición y permisos de acceso al backend';
    protected string $parent = 'Administradores';
    protected string $page = 'administrators';
    protected string $icon = 'fa-solid fa-users-gear';
    protected string $folder = 'backend/';
    protected string $path = 'documents/avatar/';

    /**
     * Página principal con el listado inicial de administradores.
     * @author Juampe Ruiz
     * @version 1.0
     */
    public function index(): string {

        $data = [
            'title'    => $this->title,
            'subtitle' => $this->subtitle,
            'page'     => $this->page,
            'icon'     => $this->icon,
        ];

        return view($this->folder . 'layout/header', $data) .
            view($this->folder . 'administrator/index', $data) .
            view($this->folder . 'layout/footer', $data);
    }

    /**
     * Función de búsqueda de elementos y paginación
     * @param Int $pagina Número de página
     * @author Juampe Ruiz
     * @version 1.0
     */
    public function search($pagina = null): ResponseInterface
    {
        try {

            // Models
            $MyModel = new \App\Models\AdministratorModel();

            // Establezco los parámetros de la búsqueda
            $parametros = [];
            $arrayExc = [ 'orderBy', 'orderSort', 'registros' ];
            foreach (request()->getPost() as $k => $v) { if ($v != '' && !in_array($k, $arrayExc)) { $parametros[$k] = $v; } }

            $parametrosLike = [];
            if (isset($parametros['name'])) { $parametrosLike['name'] = $parametros['name']; unset($parametros['name']); }
            if (isset($parametros['surname'])) { $parametrosLike['surname'] = $parametros['surname']; unset($parametros['surname']); }

            // Paginación
            $limite = (request()->getPost('registros')) ? request()->getPost('registros') : 0;
            $inicio = (!isset($pagina)) ? 0 : ($pagina - 1) * $limite;

            // Número de registros para mostrar
            if (request()->getPost('registros') != "") {

                $uri = service('uri');

                // Inicio de la librería pagination de CodeIgniter
                $config['base_url'] = base_url($uri->getSegment(1) . '/' . $uri->getSegment(2)) . "/";
                $config['per_page'] = request()->getPost('registros');

                // Calcular la página
                (!isset($pagina)) ? $inicio = 0 : $inicio = ($pagina - 1) * $config['per_page'];
                $limite = $config['per_page'];
            }

            // Realizo la búsqueda
            $resultado['resultado'] = $MyModel->where($parametros)->like($parametrosLike)->orderBy(request()->getPost('orderBy'), request()->getPost('orderSort'))->findAll($limite, $inicio);
            if (!$resultado['resultado']) { throw new \Exception('Sin resultado(s)'); }
            $resultado['total'] = $MyModel->where($parametros)->like($parametrosLike)->countAllResults();

            if (isset($config['per_page']) && ($resultado['total'] > $config['per_page'])) {
                $pager = service('pager');
                $resultado['pagination'] = $pager->makeLinks(($pagina) ?? 1, $config['per_page'], $resultado['total'], 'pagination');
            }

            foreach ($resultado['resultado'] as &$item) {

                // Avatar
                $item->avatar = ($item->avatar) ? '<span class="hz-avatar hz-avatar-wrap"><img class="avatar is-rounded" src="'.base_url($this->path.$item->avatar).'"></span>' : '<span class="hz-avatar hz-avatar-wrap">' . \App\Helpers\Avatar::get($item->name . ' ' . substr($item->surname, 0, 1), 60) . '</span>';

                // Fullname
                $item->fullname = '<a href="'.base_url('administrators/'.$item->id.'/form/').'">'. $item->name . ' ' . $item->surname . '</a>';

                // Login last
                $item->login_last = isset($item->login_last) ? date('d/m/Y H:i', strtotime($item->login_last)) : '-';

                // Role
                $item->role = $MyModel::$role_tag[$item->role];

                // Status
                $item->status = ($item->status == 1) 
                ? '<div class="cl-toggle-switch"><label class="cl-switch"><input type="checkbox" checked onclick="switchToggle(\'status\', ' . $item->id . ', 0)"><span></span></label></div>'
                : '<div class="cl-toggle-switch"><label class="cl-switch"><input type="checkbox" onclick="switchToggle(\'status\', ' . $item->id . ', 1)"><span></span></label></div>';

                // Actions
                $item->actions = '<div class="buttons is-centered"><a href="'.base_url('administrators/'.$item->id.'/form/'). '" class="hz-action" title="Editar"><span class="icon"><i class="fa-solid fa-pen"></i></span></a><a class="hz-action is-danger" onclick="javascript:eliminar('.$item->id. ');" title="Eliminar"><span class="icon"><i class="fa-solid fa-trash-can"></i></span></a></div>';
                
            }

            return response()->setJSON(['status' => true, 'message' => $resultado['total'] . ' resultado(s) encontrados', 'object' => $resultado]);
            
        } catch (\Exception $e) {
            return response()->setJSON(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Formulario de inserción y modificación de un elemento.
     * @param Int $id Id del elemento a modificar
     * @author Juampe Ruiz
     * @version 1.0
     */
    public function form($id = null): string
    {
        $MyModel = new \App\Models\AdministratorModel();

        $data = [
            'parent' => $this->parent,
            'title'    => isset($id) ? 'Editar administrador' : 'Nuevo administrador',
            'subtitle' => $this->subtitle,
            'page'     => $this->page,
            'icon'   => $this->icon,
            'action' => isset($id) ? 'update' : 'add',
        ];

        if (isset($id)) {
            $data['administrator'] = $MyModel->find($id);
            if (! $data['administrator']) { throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Elemento no encontrado'); }
        }

        return view($this->folder . 'layout/header', $data) .
            view($this->folder . 'administrator/form', $data) .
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
            $MyModel = new \App\Models\AdministratorModel();
            $action  = request()->getPost('action');
            $id      = (int) request()->getPost('id');

            $parametros = [];
            foreach ((request()->getPost() ?? []) as $k => $v) {
                if (in_array($k, ['action', 'id'], true)) {
                    continue;
                }
                $parametros[$k] = ($v !== '') ? $v : null;
            }

            // La contraseña vacía en una edición significa "mantener la actual".
            if ($action === 'update' && empty($parametros['password'])) {
                unset($parametros['password']);
            }

            // Un checkbox no enviado equivale a 0 en edición; 1 por defecto en altas.
            if (! array_key_exists('status', $parametros) || $parametros['status'] === null) {
                $parametros['status'] = ($action === 'update') ? 0 : 1;
            }

            // Avatar.
            $file = request()->getFile('avatar');
            if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
                if (! $file->isValid() || $file->hasMoved()) {
                    return response()->setJSON(['status' => false, 'message' => 'El avatar no es válido']);
                }

                $avatar = \App\Helpers\File::uploadSingle('avatar', ROOTPATH . $this->path, null, IMAGE_FILES);
                if (! $avatar) {
                    return response()->setJSON(['status' => false, 'message' => 'Error al subir el avatar. Compruebe el formato del archivo']);
                }

                $parametros['avatar'] = $avatar;
            }

            switch ($action) {
                case 'update':
                    // El id se incluye para que is_unique ignore el propio registro.
                    $parametros['id'] = $id;
                    $resultado        = $MyModel->update($id, $parametros);
                    if (! $resultado) {
                        throw new \Exception($MyModel->errors() ? implode('<br/>', $MyModel->errors()) : 'Error en la actualización');
                    }
                    $mensaje = 'Actualización correcta';
                    break;

                default:
                    $resultado = $MyModel->insert($parametros);
                    if (! $resultado) {
                        throw new \Exception($MyModel->errors() ? implode('<br/>', $MyModel->errors()) : 'Error en la inserción');
                    }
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
        $MyModel = new \App\Models\AdministratorModel();

        $id = request()->getPost('id');
        if (! $id) {
            return response()->setJSON(['status' => false, 'message' => 'Elemento no encontrado']);
        }

        $arrayIds = is_array($id) ? $id : [$id];

        foreach ($arrayIds as $value) {
            if (! $MyModel->delete($value)) {
                return response()->setJSON(['status' => false, 'message' => 'Error en la eliminación']);
            }
        }

        return response()->setJSON(['status' => true, 'message' => 'Eliminación correcta']);
    }

    /**
     * Eliminación del avatar asociado a un elemento.
     * @author Juampe Ruiz
     * @version 1.0
     */
    public function deleteImage(): ResponseInterface
    {
        $MyModel = new \App\Models\AdministratorModel();

        $id = request()->getPost('id');
        if (! $id) {
            return response()->setJSON(['status' => false, 'message' => 'Elemento no encontrado']);
        }

        $item = $MyModel->find($id);
        if (! $item) {
            return response()->setJSON(['status' => false, 'message' => 'Elemento no encontrado']);
        }

        if (! empty($item->avatar) && file_exists(ROOTPATH . $this->path . $item->avatar)) {
            unlink(ROOTPATH . $this->path . $item->avatar);
        }

        if (! $MyModel->update($id, ['avatar' => null])) {
            return response()->setJSON(['status' => false, 'message' => 'Error en la eliminación']);
        }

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

        $MyModel = new \App\Models\AdministratorModel();
        $result  = $MyModel->update((int) request()->getPost('id'), [
            $campo => (int) request()->getPost('value') ? 1 : 0,
        ]);

        return response()->setJSON([
            'status'  => (bool) $result,
            'message' => $result ? 'Estado actualizado' : 'Error al actualizar el estado',
        ]);
    }
}
