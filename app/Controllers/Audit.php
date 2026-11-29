<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Audit extends BaseController
{

    protected string $title = 'Auditoría';
    protected string $subtitle = 'Registro de actividad de la aplicación';
    protected string $parent = 'Auditoría';
    protected string $page = 'audit';
    protected string $icon = 'fa-solid fa-clipboard-list';
    protected string $folder = 'backend/';

    /**
     * Página principal con el listado de auditoría.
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
            'actions' => \App\Models\AuditModel::$action,
            'administrators' => (new \App\Models\AdministratorModel())->orderBy('name', 'ASC')->findAll(),
            'clients' => (new \App\Models\ClientModel())->orderBy('name', 'ASC')->findAll(),
            'projects' => (new \App\Models\ProjectModel())->orderBy('title', 'ASC')->findAll(),
        ];

        return view($this->folder . 'layout/header', $data) .
            view($this->folder . 'audit/index', $data) .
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

            $MyModel = new \App\Models\AuditModel();

            $parametros = [];
            $arrayExc = ['orderBy', 'orderSort', 'registros'];
            foreach (request()->getPost() as $k => $v) {
                if ($v !== '' && !in_array($k, $arrayExc, true)) {
                    $parametros[$k] = $v;
                }
            }

            $parametrosLike = [];
            foreach (['action', 'ip', 'user_agent'] as $campo) {
                if (isset($parametros[$campo])) {
                    $parametrosLike[$campo] = $parametros[$campo];
                    unset($parametros[$campo]);
                }
            }

            $ordenes = [
                'id' => 'id',
                'action' => 'action',
                'created_at' => 'created_at',
            ];
            $orderByPost = request()->getPost('orderBy');
            $orderBy = $ordenes[$orderByPost] ?? 'created_at';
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

            foreach ($resultado['resultado'] as &$item) {

                $item->action = \App\Models\AuditModel::$action_tag[$item->action] ?? esc($item->action ?? '-');
                $item->ip = esc($item->ip ?? '-');
                $item->user_agent = !empty($item->user_agent) ? esc(mb_substr($item->user_agent, 0, 80)) : '-';
                $item->created_at = !empty($item->created_at) ? date('d/m/Y H:i', strtotime($item->created_at)) : '-';

                $item->administrator = '-';
                if (!empty($item->id_administrator)) {
                    $administrator = (new \App\Models\AdministratorModel())->find($item->id_administrator);
                    if ($administrator) {
                        $item->administrator = esc($administrator->name . ' ' . $administrator->surname);
                    }
                }

                $item->client = '-';
                if (!empty($item->id_client)) {
                    $client = (new \App\Models\ClientModel())->find($item->id_client);
                    if ($client) {
                        $item->client = esc($client->name);
                    }
                }

                $item->project = '-';
                if (!empty($item->id_project)) {
                    $project = (new \App\Models\ProjectModel())->find($item->id_project);
                    if ($project) {
                        $item->project = esc($project->title);
                    }
                }
            }

            return response()->setJSON(['status' => true, 'message' => $resultado['total'] . ' resultado(s) encontrados', 'object' => $resultado]);

        } catch (\Exception $e) {
            return response()->setJSON(['status' => false, 'message' => $e->getMessage()]);
        }
    }
}
