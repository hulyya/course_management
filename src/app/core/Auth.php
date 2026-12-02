<?php
namespace src\app\core;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\RedirectResponse;
use src\app\repository\UserRepository;
use src\app\view\auth\Login;

class Auth {
    public static function login(Request $request): Response {
        $userRepositoryObject = new UserRepository();
        $view = new Login();
        $error = null;

        if ($request->isMethod('POST')) {
            $email = $request->request->get('email', '');
            $password = $request->request->get('password', '');
            $user = $userRepositoryObject->getUserByEmail($email);
            //var_dump($user?->getRole(), $user?->getPassword(), $user && password_verify($password, $user->getPassword()));
            //echo password_hash('employee', PASSWORD_DEFAULT);
            //exit;


            if ($user && password_verify($password, $user->getPassword())) {
                $session = $request->getSession();
                $session->migrate(true);
                $session->set('user_id', $user->getId());
                $session->set('role', $user->getRole());

                return match ($user->getRole()) {
                    'admin'    => new RedirectResponse('/course_management/public/index.php/admin/course'),
                    'trainer'  => new RedirectResponse('/course_management/public/index.php/trainer/course'),
                    'employee' => new RedirectResponse('/course_management/public/index.php/employee/course'),
                    default    => new RedirectResponse('/course_management/public/index.php/login'),
                };
            }
            $error = 'E-Mail oder Passwort ist falsch.';
        }
        return new Response($view->render(['error' => $error]), Response::HTTP_OK);
    }

    public static function logout(Request $request): RedirectResponse {
        $session = $request->getSession();
        $session->clear();
        $session->invalidate();

        return new RedirectResponse('/course_management/public/index.php/login');
    }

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
