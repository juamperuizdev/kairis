<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Dashboard extends BaseController
{

    protected $title = 'Inicio';
    protected $page = 'dashboard';
    protected $icon = 'fa-solid fa-house-user';
    protected $folder = 'backend/';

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
        $data['page'] = $this->page;
        $data['icon'] = $this->icon;

        switch ($role) {

            case 'ADMIN':
            default:

                // $data['totalGroups'] = (new \App\Models\GroupModel())->countAll();
                // $data['totalLetters'] = (new \App\Models\LetterTemplateModel())->countAll();
                // $data['totalEvents'] = (new \App\Models\EventModel())->countAll();
                // $data['lastEvent'] = (new \App\Models\EventModel())->orderBy('date_start', 'DESC')->limit(1)->first();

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
