<?php
namespace src\app\controller;

use src\app\view\admin\AdminUser;
use src\app\view\admin\AdminUserCreate;
use src\app\view\admin\AdminUserEdit;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use src\app\model\User;
use src\app\repository\CompanyRepository;
use src\app\repository\UserRepository;

class UserController{

    private UserRepository $userRepository;
    private CompanyRepository $companyRepository;

    public function __construct(){
        $this->userRepository = new UserRepository();
        $this->companyRepository = new CompanyRepository();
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


    public function createUser(Request $request){
        $firstname = trim((string) $request->request->get('firstname'));
        $lastname  = trim((string) $request->request->get('lastname'));
        $email     = trim((string) $request->request->get('email'));
        $roleId    = $request->request->get('role');
        $companyId = $request->request->get('company_id');
        $status    = $request->request->has('status');


        if ($firstname !== '' && $lastname !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && $roleId && $companyId) {          
            $passwordHash = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
            $companyObj   = $this->companyRepository->getCompanyById($companyId);

            $user = new User($status, $firstname, $lastname, $email, $passwordHash, $roleId, $companyObj);     
            $this->userRepository->save($user); 
            return new RedirectResponse('/course_management/public/index.php/admin/user');
        }
        return new RedirectResponse('/course_management/public/index.php/admin/user/create');
    }

    public function editUser(Request $request, $id){ 
        $firstname = trim((string) $request->request->get('firstname'));        
        $lastname  = trim((string) $request->request->get('lastname'));
        $email     = trim((string) $request->request->get('email'));
        $roleId    = (string) $request->request->get('role');
        $companyId = (int) $request->request->get('company_id');
        $status    = $request->request->has('status');

        if ($firstname !== '' && $lastname !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && $roleId !== '' && $companyId > 0) {
            $existingUser = $this->userRepository->getUserById($id);
            $companyObj   = $this->companyRepository->getCompanyById($companyId);

            $user = new User($status, $firstname, $lastname, $email, $existingUser->getPassword(), $roleId, $companyObj, (int) $id);
            $this->userRepository->update($user);
            return new RedirectResponse('/course_management/public/index.php/admin/user/edit/' . $id);
        }
        return new RedirectResponse('/course_management/public/index.php/admin/user/edit/' . $id);
    }
    
    public function deleteUser(Request $request):Response{
        $this->userRepository->delete((int) ($request->request->get('delete_id')));
        return new RedirectResponse('/course_management/public/index.php/admin/user');
    }

    public function changeUserState(){

    }

    private function listAllUsers(){
        return $this->userRepository->load();
    }

    private function showUser(int $id){
        return $this->userRepository->getUserById($id);
    }
}
?>