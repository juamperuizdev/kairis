<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Dashboard extends BaseController
{

    protected string $title = 'Inicio';
    protected string $subtitle = 'Resumen general de la actividad';
    protected string $page = 'dashboard';
    protected string $icon = 'fa-solid fa-house-user';
    protected string $folder = 'backend/';

    /**
     * Función que muestra el panel inicial de administradores
     * @author Juampe Ruiz
     * @version 1.0
     */
    public function index(): string
    {

        $data = $this->getDashboardData(session('administrator')->role);

        return view($this->folder . 'layout/header', $data) .
            view($this->folder . 'dashboard/index', $data) .
            view($this->folder . 'layout/footer', $data);
    }

    /**
     * Función adicional que obtiene todos los datos del dashboard según el rol del usuario
     * @param string $role Rol del usuario administrador en sesión
     * @return array Array con los datos a enviar a la vista
     * @author Juampe Ruiz
     * @version 1.0
     */
    protected function getDashboardData($role): array
    {

        $data['title'] = $this->title;
        $data['subtitle'] = $this->subtitle;
        $data['page'] = $this->page;
        $data['icon'] = $this->icon;

        switch ($role) {

            case 'ADMIN':
            default:

                $data['totalClients'] = (new \App\Models\ClientModel())->countAll();
                $data['totalProjects'] = (new \App\Models\ProjectModel())->countAll();
                $data['pendingTasks'] = (new \App\Models\TaskModel())->where('status', 'PENDING')->orWhere('status', 'PROCESS')->countAllResults();
                //$data['annualIncome'] = (new \App\Models\InvoiceModel())->where('status', 'PAID')->sum('total_amount');
                $data['totalHours'] = (new \App\Models\TaskModel())->getCalculatedTime(date('Y-01-01'), date('Y-12-31'), true);

                // Renovaciones pendientes cuya fecha aún no ha pasado, de servicios no eliminados
                $db = db_connect();

                $data['totalRenewals'] = $db->table('kr_renewal r')
                    ->join('kr_service s', 's.id = r.id_service')
                    ->where('r.status', 'PENDING')
                    ->where('r.renewal_date >=', date('Y-m-d'))
                    ->where('s.deleted_at', null)
                    ->countAllResults();

                // Próximas renovaciones para el widget, ordenadas por fecha
                $data['renewals'] = $db->table('kr_renewal r')
                    ->select('r.renewal_date, r.renewal_amount, s.id AS service_id, s.name AS service_name, c.name AS client_name')
                    ->join('kr_service s', 's.id = r.id_service')
                    ->join('kr_client c', 'c.id = s.id_client', 'left')
                    ->where('r.status', 'PENDING')
                    ->where('r.renewal_date >=', date('Y-m-d'))
                    ->where('s.deleted_at', null)
                    ->orderBy('r.renewal_date', 'ASC')
                    ->limit(5)
                    ->get()
                    ->getResultArray();

                // Clientes destacados: 5 clientes activos aleatorios con su número de proyectos
                $data['featuredClients'] = $db->table('kr_client c')
                    ->select('c.id, c.name, (SELECT COUNT(*) FROM kr_project p WHERE p.id_client = c.id AND p.deleted_at IS NULL) AS total_projects', false)
                    ->where('c.status', 1)
                    ->where('c.deleted_at', null)
                    ->orderBy('RAND()', '', false)
                    ->limit(5)
                    ->get()
                    ->getResultArray();

                // Renovaciones del mes actual para el calendario, agrupadas por día
                $data['calendarRenewals'] = [];
                $calendarRenewals = $db->table('kr_renewal r')
                    ->select('r.renewal_date, r.renewal_amount, r.status, s.name AS service_name, c.name AS client_name')
                    ->join('kr_service s', 's.id = r.id_service')
                    ->join('kr_client c', 'c.id = s.id_client', 'left')
                    ->whereIn('r.status', ['PENDING', 'COMPLETED'])
                    ->where('r.renewal_date >=', date('Y-m-01'))
                    ->where('r.renewal_date <=', date('Y-m-t'))
                    ->where('s.deleted_at', null)
                    ->orderBy('r.renewal_date', 'ASC')
                    ->get()
                    ->getResultArray();

                foreach ($calendarRenewals as $renewal) {
                    $data['calendarRenewals'][(int) date('j', strtotime($renewal['renewal_date']))][] = $renewal;
                }

                break;
        }

        return $data;
    }

    /**
     * Función que comprueba el funcionamiento del servicio de correo electrónico
     * @author Juampe Ruiz
     * @version 1.0
     */
    public function testMail(): ResponseInterface
    {

        $email = (session('administrator')->email) ? session('administrator')->email : getenv('email.webmaster_mail');
        $resultado = \App\Helpers\Email::send('test', $email, [], 'Prueba de correo electrónico');
        if (!$resultado) {
            return response()->setJSON(['status' => false, 'message' => 'Error al enviar el correo electrónico. Revise el log en el servidor.']);
        }
        return response()->setJSON(['status' => true, 'message' => 'Correo electrónico enviado a ' . $email]);
    }
}
