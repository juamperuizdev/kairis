<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Renewal extends BaseController
{

    protected string $parent = 'Renovaciones';
    protected string $page = 'services';
    protected string $icon = 'fa-solid fa-arrows-rotate';
    protected string $folder = 'backend/';

    /**
     * Formulario de renovación dentro del contexto de un servicio.
     * @param int|null $idService Id del servicio
     * @param int|null $id Id de la renovación a modificar
     * @author Juampe Ruiz
     * @version 1.1
     */
    public function formForService($idService = null, $id = null): string
    {
        $servicio = (new \App\Models\ServiceModel())->find((int) $idService);

        if (!$servicio) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Servicio no encontrado');
        }

        // Al editar, la renovación debe pertenecer al servicio indicado en la URL.
        if (isset($id)) {
            $renewal = (new \App\Models\RenewalModel())->find($id);
            if (!$renewal || (int) $renewal->id_service !== (int) $servicio->id) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Elemento no encontrado');
            }
        }

        return $this->renderForm($id, $servicio);
    }

    /**
     * Composición del formulario de renovaciones.
     * @param int|null $id Id de la renovación a modificar
     * @param object $serviceContext Servicio que contextualiza el formulario
     * @author Juampe Ruiz
     * @version 1.1
     */
    protected function renderForm($id, $serviceContext): string
    {
        $MyModel = new \App\Models\RenewalModel();
        $ClientModel = new \App\Models\ClientModel();

        $clientes = [];
        foreach ($ClientModel->withDeleted()->select('id, name')->findAll() as $cliente) {
            $clientes[(int) $cliente->id] = $cliente->name;
        }

        $serviceContext->client_name = $clientes[(int) ($serviceContext->id_client ?? 0)] ?? '';
        $idService = (int) $serviceContext->id;

        $data = [
            'parent' => $this->parent,
            'title' => isset($id) ? 'Editar renovación' : 'Nueva renovación',
            'subtitle' => $serviceContext->name,
            'page' => $this->page,
            'icon' => $this->icon,
            'action' => isset($id) ? 'update' : 'add',
            'services' => [$serviceContext],
            'id_service' => $idService,
            'return_url' => base_url('services/' . $idService . '/renewals/'),
            'save_url' => base_url('services/' . $idService . '/renewals/save'),
        ];

        if (isset($id)) {
            $data['renewal'] = $MyModel->find($id);
            if (!$data['renewal']) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Elemento no encontrado');
            }
        }

        return view($this->folder . 'layout/header', $data) .
            view($this->folder . 'renewal/form', $data) .
            view($this->folder . 'layout/footer', $data);
    }

    /**
     * Guardado de una renovación dentro de un servicio.
     * @param int|null $idService Id del servicio
     * @author Juampe Ruiz
     * @version 1.1
     */
    public function save($idService = null): ResponseInterface
    {
        try {
            $MyModel = new \App\Models\RenewalModel();
            $servicio = (new \App\Models\ServiceModel())->find((int) $idService);

            if (!$servicio) {
                throw new \Exception('Servicio no encontrado');
            }

            $action = request()->getPost('action');
            $id = (int) request()->getPost('id');

            $parametros = [];
            foreach ((request()->getPost() ?? []) as $k => $v) {
                if (in_array($k, ['action', 'id', 'id_service'], true)) {
                    continue;
                }
                $parametros[$k] = ($v !== '') ? $v : null;
            }

            // El servicio siempre viene impuesto por la URL.
            $parametros['id_service'] = (int) $servicio->id;

            if (($parametros['renewal_amount'] ?? null) === null) {
                $parametros['renewal_amount'] = 0;
            }

            if ($action === 'add') {
                $parametros['status'] = ($parametros['status'] ?? null) ?: 'PENDING';
            } elseif (($parametros['status'] ?? null) === null) {
                unset($parametros['status']);
            }

            $idClient = !empty($servicio->id_client) ? (int) $servicio->id_client : null;
            $idProject = !empty($servicio->id_project) ? (int) $servicio->id_project : null;

            switch ($action) {
                case 'update':
                    $renewal = $MyModel->find($id);
                    if (!$renewal || (int) $renewal->id_service !== (int) $servicio->id) {
                        throw new \Exception('Elemento no encontrado');
                    }

                    $parametros['id'] = $id;
                    $resultado = $MyModel->update($id, $parametros);
                    if (!$resultado) {
                        throw new \Exception($MyModel->errors() ? implode('<br/>', $MyModel->errors()) : 'Error en la actualización');
                    }
                    \App\Helpers\Audit::register('RENEWAL_UPDATE', null, $idClient, $idProject);
                    $mensaje = 'Actualización correcta';
                    break;

                default:
                    $resultado = $MyModel->insert($parametros);
                    if (!$resultado) {
                        throw new \Exception($MyModel->errors() ? implode('<br/>', $MyModel->errors()) : 'Error en la inserción');
                    }
                    \App\Helpers\Audit::register('RENEWAL_CREATE', null, $idClient, $idProject);
                    $mensaje = 'Inserción correcta';
                    break;
            }

            return response()->setJSON(['status' => true, 'message' => $mensaje]);
        } catch (\Exception $e) {
            return response()->setJSON(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Eliminación de renovaciones de un servicio.
     * @param int|null $idService Id del servicio
     * @author Juampe Ruiz
     * @version 1.1
     */
    public function delete($idService = null): ResponseInterface
    {
        $MyModel = new \App\Models\RenewalModel();
        $servicio = (new \App\Models\ServiceModel())->find((int) $idService);

        if (!$servicio) {
            return response()->setJSON(['status' => false, 'message' => 'Servicio no encontrado']);
        }

        $id = request()->getPost('id');
        if (!$id) {
            return response()->setJSON(['status' => false, 'message' => 'Elemento no encontrado']);
        }

        $arrayIds = is_array($id) ? $id : [$id];
        $idClient = !empty($servicio->id_client) ? (int) $servicio->id_client : null;
        $idProject = !empty($servicio->id_project) ? (int) $servicio->id_project : null;

        foreach ($arrayIds as $value) {
            $renewalId = (int) $value;
            $renewal = $MyModel->find($renewalId);

            if (!$renewal || (int) $renewal->id_service !== (int) $servicio->id) {
                return response()->setJSON(['status' => false, 'message' => 'Elemento no encontrado']);
            }

            if (!$MyModel->delete($renewalId)) {
                return response()->setJSON(['status' => false, 'message' => 'Error en la eliminación']);
            }
            \App\Helpers\Audit::register('RENEWAL_DELETE', null, $idClient, $idProject);
        }

        return response()->setJSON(['status' => true, 'message' => 'Eliminación correcta']);
    }
}
