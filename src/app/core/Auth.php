<?php
namespace src\app\core;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\RedirectResponse;

use src\app\repository\UserRepository;
use src\app\view\auth\Login;

/**
 * Class Auth
 * @package src\app\core
 * 
 * Diese Klasse ist für die Authentifizierung der Benutzer verantwortlich. 
 * Sie enthält Methoden zum Einloggen, Ausloggen und zur Überprüfung der Benutzerrolle.
 */
class Auth {
    public static function login(Request $request): Response {
        $userRepositoryObject = new UserRepository();
        $view = new Login();
        $session = $request->getSession();

        if ($session->has('user_id') ){
            return match ($session->get('role')) {
                'admin'    => new RedirectResponse('/course_management/public/index.php/admin/course'),
                'trainer'  => new RedirectResponse('/course_management/public/index.php/trainer/course'),
                'employee' => new RedirectResponse('/course_management/public/index.php/employee/course'),
                default    => new RedirectResponse('/course_management/public/index.php/employee/course')
            };
        }
        if ($request->isMethod('POST')) {
        $email = $request->request->get('email', '');
        $password = $request->request->get('password', '');
        $user = $userRepositoryObject->getUserByEmail($email);
        //echo password_hash('123', PASSWORD_DEFAULT);
        //exit();

            if ($user && password_verify($password, $user->getPassword())) {
                $session = $request->getSession();
                $session->migrate(true);
                $session->set('user_id', $user->getId());
                $session->set('role', $user->getRole());

                return match ($user->getRole()) {
                    'admin'    => new RedirectResponse('/course_management/public/index.php/admin/course'),
                    'trainer'  => new RedirectResponse('/course_management/public/index.php/trainer/course'),
                    'employee' => new RedirectResponse('/course_management/public/index.php/employee/course'),
                    default    => new RedirectResponse('/course_management/public/index.php/login')
                };
            }
            $error = 'E-Mail oder Passwort ist falsch.';
        }
        return new Response($view->render(), Response::HTTP_OK);
    }
    
    public static function logout(Request $request): RedirectResponse {
        $session = $request->getSession();
        $session->clear();
        $session->invalidate();

        return new RedirectResponse('/course_management/public/index.php/login');
    }

    /**
     * Überprüft, ob der Benutzer angemeldet ist und ob er die erforderliche Rolle hat.
     * Wenn der Benutzer nicht angemeldet ist oder die erforderliche Rolle nicht hat, wird er zur Login-Seite umgeleitet.
     *
     * @param Request $request Die aktuelle HTTP-Anfrage.
     * @param array $roles Ein Array von Rollen, die für den Zugriff auf die Route erforderlich sind.
     * @return RedirectResponse|null Eine RedirectResponse zur Login-Seite, wenn der Benutzer nicht angemeldet ist oder die erforderliche Rolle nicht hat; andernfalls null.
     */
    public static function requireRole(Request $request, array $roles): ?RedirectResponse {
        $session = $request->getSession();
        $role = $session->get('role');

        if (!$session->has('user_id')) {
            return new RedirectResponse('/course_management/public/index.php/login');
        }
        if (!in_array($role, $roles, true)) {
            return new RedirectResponse('/course_management/public/index.php/login');
        }
        return null; 
    }
}
