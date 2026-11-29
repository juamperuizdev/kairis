<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Auth extends BaseController
{

    protected $folder = 'backend/';
    protected $title = 'Iniciar sesión';
    protected $path = 'documents/avatar/';

    /**
     * Formulario de inicio de sesión
     * @author Juampe Ruiz
     * @version 1.0
     */
    public function index(): string
    {

        $data['title'] = $this->title;
        return view($this->folder . 'auth/form', $data);
    }

    /**
     * Página para recuperar la contraseña
     * @author Juampe Ruiz
     * @version 1.0
     */
    public function recoveryForm(): string
    {

        $data['title'] = 'He olvidado mi contraseña';
        return view($this->folder . 'auth/form', $data);
    }

    /**
     * Función para el intento de conexión del usuario al backend de gestión
     * @author Juampe Ruiz
     * @version 1.0
     */
    public function logIn(): ResponseInterface
    {

        try {

            // Carga de modelos
            $AdministratorModel = new \App\Models\AdministratorModel();

            $email = (string) $this->request->getPost('email');
            $usuario = $AdministratorModel->where(['email' => $email])->first();
            if (!$usuario) {
                \App\Helpers\Audit::register('LOGIN_FAILED');
                throw new \Exception('Usuario no encontrado');
            }

            $resultado = password_verify((string)$this->request->getPost('password'), $usuario->password);
            if (!$resultado) {
                \App\Helpers\Audit::register('LOGIN_FAILED', (int) $usuario->id);
                throw new \Exception('Contraseña incorrecta');
            }

            // Si el usuario está bloqueado no puede acceder
            if (!$usuario->status) {
                \App\Helpers\Audit::register('LOGIN_BLOCKED', (int) $usuario->id);
                throw new \Exception('Usuario bloqueado');
            }

            // Tratamiento del avatar
            $usuario->avatar = !empty($usuario->avatar) ? '<img class="avatar" src="' . base_url($this->path . $usuario->avatar) . '">' : \App\Helpers\Avatar::get($usuario->name . ' ' . substr($usuario->surname, 0, 1));

            // Actualizo la fecha de la última conexión
            $AdministratorModel->update($usuario->id, ['login_last' => date('Y-m-d H:i:s')]);

            $session = session();
            $session->set(['administrator' => $usuario]);

            \App\Helpers\Audit::register('LOGIN', (int) $usuario->id);

            return response()->setJSON(['status' => true, 'message' => 'Inicio de sesión correcto']);
        } catch (\Exception $e) {
            return response()->setJSON(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Función para la solicitud de nueva contraseña desde el formulario de he olvidado mis credenciales
     * @author Juampe Ruiz
     * @version 1.0
     */
    public function recoveryTry(): ResponseInterface
    {

        $MyModel = new \App\Models\AdministratorModel();

        // Buscamos el email
        $existe = $MyModel->where(['email' => request()->getPost('email')])->first();
        if ($existe) {

            \App\Helpers\Audit::register('PASSWORD_RECOVERY_REQUEST', (int) $existe->id);

            // Generamos token de seguridad
            $token = randomToken(100);

            // Si existe el usuario, generamos los campos necesarios para la comprobación que se enviará por email al interesado
            $MyModel->update($existe->id, ['recovery_token' => $token, 'recovery_request' => date('Y-m-d H:i:s')]);

            // Enviamos email con instrucciones
            $result = \App\Helpers\Email::send('recovery_instructions', $existe->email, [], 'Solicitud de nuevas credenciales', ['nombre' => $existe->name ?? '', 'apellidos' => $existe->surname ?? '', 'token' => $token]);
            if (!$result) {
                return response()->setJSON(['status' => false, 'message' => 'Error al enviar el correo']);
            }
        } else {
            \App\Helpers\Audit::register('PASSWORD_RECOVERY_REQUEST');
        }

        return response()->setJSON(['status' => true, 'message' => 'Si el correo introducido es correcto, recibirás en tu buzón las instrucciones para generar unas nuevas credenciales. Si no lo recibes en los próximos minutos, por favor revisa la bandeja de correo no deseado.']);
    }

    /**
     * Función para la generación de nuevas credenciales al hacer clic en el botón de solicitud nuevas credenciales del email de seguridad
     * Debe comprobar la validez del token y la fecha de solicitud
     * Si la fecha de solicitud es superior a 1 hora, debe recomendar la solicitud de nuevas credenciales y restablecer la solicitud original
     * @param string $token Token de seguridad
     * @author Juampe Ruiz
     * @version 1.0
     */
    public function recoveryNewCredentials($token): string
    {

        // Models
        $MyModel = new \App\Models\AdministratorModel();

        // Comprobaciones sobre el token

        // El token debe tener exactamente 100 caracteres
        if (strlen($token) != 100) {
            \App\Helpers\Audit::register('PASSWORD_RECOVERY_INVALID');
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('El código de seguridad no es válido');
        }

        // El token debe coincidir con el del usuario
        $existe = $MyModel->where(['recovery_token' => $token])->first();
        if (!$existe) {
            \App\Helpers\Audit::register('PASSWORD_RECOVERY_INVALID');
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('El código de seguridad no existe');
        }

        // La solicitud debe estar activa
        if (empty($existe->recovery_request)) {
            \App\Helpers\Audit::register('PASSWORD_RECOVERY_INVALID', (int) $existe->id);
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('La solicitud de restablecimiento de credenciales no es correcta');
        }

        // La fecha de recovery_request no debe ser superior a 1 hora con respecto a la actual
        if (time() - strtotime($existe->recovery_request) > 3600) {
            \App\Helpers\Audit::register('PASSWORD_RECOVERY_EXPIRED', (int) $existe->id);
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('La solicitud de restablecimiento de credenciales ha caducado, debe solicitar nuevas credenciales');
        }

        // Si todo es correcto, generamos nuevas credenciales y reseteamos datos del usuario
        $newPassword = randomToken(8);
        $MyModel->update($existe->id, ['password' => password_hash($newPassword, PASSWORD_DEFAULT), 'recovery_token' => null, 'recovery_request' => null, 'login_tries' => 0, 'login_last' => null]);

        // Notificamos por email al usuario
        $result = \App\Helpers\Email::send('recovery_new_credentials', $existe->email, [], 'Nuevas credenciales', ['nombre' => $existe->name ?? '', 'apellidos' => $existe->surname ?? '', 'password' => $newPassword]);
        if (!$result) {
            \App\Helpers\Audit::register('PASSWORD_RECOVERY_INVALID', (int) $existe->id);
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Error en el envío de las nuevas credenciales');
        }

        \App\Helpers\Audit::register('PASSWORD_RESET', (int) $existe->id);

        $data['title'] = 'He olvidado mi contraseña';
        return view($this->folder . 'auth/recovery_success', $data);
    }

    /**
     * Cierra la sesión del backend y redirige al inicio del proyecto
     * @author Juampe Ruiz
     * @version 1.0
     */
    public function logOut(): ResponseInterface
    {

        $idAdministrator = (int) session('administrator')?->id;
        $session = session();
        $session->destroy();

        \App\Helpers\Audit::register('LOGOUT', $idAdministrator);

        return redirect()->to(base_url());
    }
}
