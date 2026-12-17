<?php
namespace src\app\controller;

use src\app\view\admin\AdminUser;
use src\app\view\admin\AdminUserCreate;
use src\app\view\admin\AdminUserEdit;
use src\app\view\email\Invitation;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use src\app\model\User;
use src\app\repository\CompanyRepository;
use src\app\repository\UserRepository;
use src\app\service\MailerService;
use src\app\service\UserService;
use src\app\core\FlashMessage;
use src\app\view\email\ResetPassword;

class UserController{

    private UserRepository $userRepository;
    private CompanyRepository $companyRepository;
    private UserService $userService;
    private MailerService $mailerService;

    public function __construct(){
        $this->userRepository = new UserRepository();
        $this->companyRepository = new CompanyRepository();
        $this->userService = new UserService();
        $this->mailerService = new MailerService();
    }

    public function adminUserSite():Response{
        $user = $this->listAllUsers();
        $view = new AdminUser();
        $view->setData($user);
        return new Response($view->render());
    }
    public function adminCreateUserSite(){
        $company = $this->companyRepository->getAllCompanies();
        $role = $this->userRepository->getAllRoles();

        $view = new AdminUserCreate();
        $view->setData([
            'role' => $role,
            'company' => $company
        ]);
        return new Response($view->render());
    }
    public function adminEditUserSite(Request $request, $id):Response{
        $user = $this->showUser($id);
        $view = new AdminUserEdit();
        $data = [
            "user" => $user,
            "role" => $this->userRepository->getAllRoles(),
            "company" => $this->companyRepository->getAllCompanies()
        ]; 
        $view->setData($data);
        return new Response($view->render());
    }

    public function createUser(Request $request): Response{
        $firstname = trim((string) $request->request->get('firstname'));
        $lastname  = trim((string) $request->request->get('lastname'));
        $email     = trim((string) $request->request->get('email'));
        $roleId    = $request->request->get('role');
        $companyId = $request->request->get('company_id');
        $status    = $request->request->has('status');

        if ($firstname === '' || $lastname === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$roleId || !$companyId) {
            FlashMessage::error('Bitte alle Felder korrekt ausfüllen und eine gültige E-Mail-Adresse eingeben.');
            return new RedirectResponse('/course_management/public/index.php/admin/user/create');
        }
        $companyObj = $this->companyRepository->getCompanyById($companyId);
        $user       = new User($status, $firstname, $lastname, $email, '', $roleId, $companyObj);
        $activationLink = $this->userService->inviteUser($user);

        $emailView = new Invitation();
        $emailView->setData([
            'firstname'      => $firstname,
            'activationLink' => $activationLink,
        ]);
        try {
            $this->mailerService->sendHtmlMail(
                $email,
                'Dein neuer Account – Passwort festlegen',
                $emailView->render()
            );
        } catch (TransportExceptionInterface $e) {
            FlashMessage::error('Benutzer wurde angelegt, die Einladungsmail konnte aber nicht gesendet werden.');
            return new RedirectResponse('/course_management/public/index.php/admin/user');
        }
        FlashMessage::success('Benutzer wurde eingeladen.');
        return new RedirectResponse('/course_management/public/index.php/admin/user');
    }

    public function editUser(Request $request, $id){ 
        $firstname = trim((string) $request->request->get('firstname'));        
        $lastname  = trim((string) $request->request->get('lastname'));
        $email     = trim((string) $request->request->get('email'));
        $roleId    = (string) $request->request->get('role');
        $companyId = (int) $request->request->get('company_id');
        $state    = $request->request->has('state');

        if ($firstname !== '' && $lastname !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && $roleId !== '' && $companyId > 0) {
            $existingUser = $this->userRepository->getUserById($id);
            $companyObj   = $this->companyRepository->getCompanyById($companyId);

            $user = new User($state, $firstname, $lastname, $email, $existingUser->getPassword(), $roleId, $companyObj, null, null, (int) $id);
            $this->userRepository->update($user);
            return new RedirectResponse('/course_management/public/index.php/admin/user/edit/' . $id);
        }
        return new RedirectResponse('/course_management/public/index.php/admin/user/edit/' . $id);
    }

    public function resetPassword(Request $request, $id):Response{
        $user = $this->userRepository->getUserById($id);
        $resetLink = $this->userService->resetUserPassword($user);
        $emailView = new ResetPassword();
        
        $emailView->setData([
            'firstname'      => $user->getFirstname(),
            'activationLink' => $resetLink,
        ]);

        try{
            $this->mailerService->sendHtmlMail(
                $user->getEmail(), 
                'Neues Passwort erstellen',
                $emailView->render()
            );
        } catch (TransportExceptionInterface $e) {
            FlashMessage::error('Die Passwort-Reset-Mail konnte nicht gesendet werden.');
            return new RedirectResponse('/course_management/public/index.php/admin/user/edit/' . $id);
        }
        FlashMessage::success('E-Mail wurde versendet!.');
        return new RedirectResponse('/course_management/public/index.php/admin/user/edit/' . $id);
    }
    
    public function deleteUser(Request $request):Response{
        $this->userRepository->delete((int) ($request->request->get('delete_id')));
        return new RedirectResponse('/course_management/public/index.php/admin/user');
    }

    private function listAllUsers(){
        return $this->userRepository->load();
    }

    private function showUser(int $id){
        return $this->userRepository->getUserById($id);
    }
}
?>