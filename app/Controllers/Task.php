<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Task extends BaseController
{

    protected string $title = 'Tareas';
    protected string $subtitle = 'Gestión de tareas de Kairis';
    protected string $parent = 'Tareas';
    protected string $page = 'tasks';
    protected string $icon = 'fa-solid fa-list-check';
    protected string $folder = 'backend/';

    /**
     * Página principal con el listado de tareas.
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
            'projects' => (new \App\Models\ProjectModel())
                ->select('kr_project.id, kr_project.title, kr_client.name AS client_name')
                ->join('kr_client', 'kr_client.id = kr_project.id_client', 'left')
                ->orderBy('kr_project.title', 'ASC')
                ->findAll(),
        ];

        return view($this->folder . 'layout/header', $data) .
            view($this->folder . 'task/index', $data) .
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

            $MyModel = new \App\Models\TaskModel();

            $parametros = [];
            $arrayExc = ['orderBy', 'orderSort', 'registros'];
            foreach (request()->getPost() as $k => $v) {
                if ($v !== '' && !in_array($k, $arrayExc, true)) {
                    $parametros[$k] = $v;
                }
            }

            $parametrosLike = [];
            foreach (['title', 'description', 'tag'] as $campo) {
                if (isset($parametros[$campo])) {
                    $parametrosLike[$campo] = $parametros[$campo];
                    unset($parametros[$campo]);
                }
            }

            $ordenes = [
                'id' => 'id',
                'title' => 'title',
                'status' => 'status',
                'type' => 'type',
                'priority' => 'priority',
                'minutes' => 'minutes',
            ];
            $orderBy = $ordenes[request()->getPost('orderBy')] ?? 'id';
            $orderSortPost = request()->getPost('orderSort');
            $orderSort = in_array($orderSortPost, ['ASC', 'DESC'], true) ? $orderSortPost : 'DESC';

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

            $proyectos = [];
            $consultaProyectos = (new \App\Models\ProjectModel())
                ->select('kr_project.id, kr_project.title, kr_client.name AS client_name')
                ->join('kr_client', 'kr_client.id = kr_project.id_client', 'left')
                ->findAll();
            foreach ($consultaProyectos as $proyecto) {
                $proyectos[(int) $proyecto->id] = [
                    'title' => $proyecto->title,
                    'client' => $proyecto->client_name,
                ];
            }

            foreach ($resultado['resultado'] as &$item) {

                $titulo = esc($item->title ?? '-');
                $item->title = '<a href="' . base_url('tasks/' . $item->id . '/form/') . '">' . $titulo . '</a>';

                $proyecto = $proyectos[(int) ($item->id_project ?? 0)] ?? null;
                if ($proyecto) {
                    $item->project_name = esc($proyecto['title']);
                    if (!empty($proyecto['client'])) {
                        $item->project_name .= '<br/><small class="has-text-grey">' . esc($proyecto['client']) . '</small>';
                    }
                } else {
                    $item->project_name = '-';
                }

                $item->type = \App\Models\TaskModel::$type_tag[$item->type] ?? esc($item->type ?? '-');
                $item->priority = \App\Models\TaskModel::$priority_tag[$item->priority] ?? esc($item->priority ?? '-');
                $item->status = \App\Models\TaskModel::$status_tag[$item->status] ?? esc($item->status ?? '-');

                $item->minutes = (int) ($item->minutes ?? 0);

                $item->tag = !empty($item->tag) ? '<span class="tag is-light is-family-monospace">' . esc($item->tag) . '</span>' : '-';

                $item->actions = '<div class="buttons is-centered"><a href="' . base_url('tasks/' . $item->id . '/form/') . '" class="hz-action" title="Editar"><span class="icon"><i class="fa-solid fa-pen"></i></span></a><a class="hz-action is-danger" onclick="javascript:eliminar(' . $item->id . ');" title="Eliminar"><span class="icon"><i class="fa-solid fa-trash-can"></i></span></a></div>';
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
        $MyModel = new \App\Models\TaskModel();

        $data = [
            'parent' => $this->parent,
            'title' => isset($id) ? 'Editar tarea' : 'Nueva tarea',
            'subtitle' => $this->subtitle,
            'page' => $this->page,
            'icon' => $this->icon,
            'action' => isset($id) ? 'update' : 'add',
            'projects' => (new \App\Models\ProjectModel())
                ->select('kr_project.id, kr_project.title, kr_client.name AS client_name')
                ->join('kr_client', 'kr_client.id = kr_project.id_client', 'left')
                ->orderBy('kr_project.title', 'ASC')
                ->findAll(),
            'administrator' => session('administrator'),
        ];

        if (isset($id)) {
            $data['task'] = $MyModel->find($id);
            if (!$data['task']) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Elemento no encontrado');
            }
        }

        return view($this->folder . 'layout/header', $data) .
            view($this->folder . 'task/form', $data) .
            view($this->folder . 'layout/footer', $data);
    }

    /**
     * Guardado de un elemento (alta o edición).
     * El responsable se toma siempre del administrador en sesión.
     * @author Juampe Ruiz
     * @version 1.0
     */
    public function save(): ResponseInterface
    {
        try {
            $MyModel = new \App\Models\TaskModel();
            $action = request()->getPost('action');
            $id = (int) request()->getPost('id');

            $parametros = [];
            foreach ((request()->getPost() ?? []) as $k => $v) {
                if (in_array($k, ['action', 'id', 'id_administrator'], true)) {
                    continue;
                }
                $parametros[$k] = ($v !== '') ? $v : null;
            }

            $parametros['id_project'] = !empty($parametros['id_project'] ?? null) ? (int) $parametros['id_project'] : null;
            $parametros['github_issue_id'] = !empty($parametros['github_issue_id'] ?? null) ? (int) $parametros['github_issue_id'] : null;
            $parametros['minutes'] = !empty($parametros['minutes'] ?? null) ? (int) $parametros['minutes'] : 0;
            $parametros['id_administrator'] = session('administrator')->id ?? null;

            if ($action === 'add') {
                $parametros['status'] = ($parametros['status'] ?? null) ?: 'PENDING';
                $parametros['type'] = ($parametros['type'] ?? null) ?: 'TASK';
                $parametros['priority'] = ($parametros['priority'] ?? null) ?: 'MEDIUM';
            } else {
                // No sobrescribir los enumerados obligatorios si llegan vacíos.
                foreach (['status', 'type', 'priority'] as $campo) {
                    if (($parametros[$campo] ?? null) === null) {
                        unset($parametros[$campo]);
                    }
                }
            }

            $idProject = $parametros['id_project'];
            $idClient = $this->getClientFromProject($idProject);

            switch ($action) {
                case 'update':
                    $parametros['id'] = $id;
                    $resultado = $MyModel->update($id, $parametros);
                    if (!$resultado) {
                        throw new \Exception($MyModel->errors() ? implode('<br/>', $MyModel->errors()) : 'Error en la actualización');
                    }
                    \App\Helpers\Audit::register('TASK_UPDATE', null, $idClient, $idProject);
                    $mensaje = 'Actualización correcta';
                    break;

                default:
                    $resultado = $MyModel->insert($parametros);
                    if (!$resultado) {
                        throw new \Exception($MyModel->errors() ? implode('<br/>', $MyModel->errors()) : 'Error en la inserción');
                    }
                    \App\Helpers\Audit::register('TASK_CREATE', null, $idClient, $idProject);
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
        $MyModel = new \App\Models\TaskModel();

        $id = request()->getPost('id');
        if (!$id) {
            return response()->setJSON(['status' => false, 'message' => 'Elemento no encontrado']);
        }

        $arrayIds = is_array($id) ? $id : [$id];

        foreach ($arrayIds as $value) {
            $taskId = (int) $value;
            $item = $MyModel->find($taskId);
            $idProject = !empty($item->id_project) ? (int) $item->id_project : null;
            $idClient = $this->getClientFromProject($idProject);

            if (!$MyModel->delete($taskId)) {
                return response()->setJSON(['status' => false, 'message' => 'Error en la eliminación']);
            }
            \App\Helpers\Audit::register('TASK_DELETE', null, $idClient, $idProject);
        }

        return response()->setJSON(['status' => true, 'message' => 'Eliminación correcta']);
    }

    /**
     * Obtiene el cliente asociado a un proyecto.
     * @param int|null $idProject Identificador del proyecto
     * @return int|null Identificador del cliente o null
     * @author Juampe Ruiz
     * @version 1.0
     */
    private function getClientFromProject(?int $idProject): ?int
    {
        if (empty($idProject)) {
            return null;
        }

        $project = (new \App\Models\ProjectModel())->find($idProject);

        return !empty($project->id_client) ? (int) $project->id_client : null;
    }
}
