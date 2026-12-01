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
    
    /**
     * Summary of adminUserSite
     * @return Response
     */
    public function adminUserSite():Response{
        $user = $this->listAllUsers();
        $view = new AdminUser();
        $view->setData($user);
        return new Response($view->render());
    }

    /**
     * Summary of adminEditUserSite
     * @param Request $request
     * @param mixed $id
     * @return Response
     */
    public function adminEditUserSite(Request $request, $id):Response{
        $user = $this->showUser($id);
        $view = new AdminUserEdit();
        $data = [
            "user" => $user,
            "role" => (new UserRepository())->getAllRoles(),
            "company" => (new CompanyRepository())->getAllCompanies()
        ]; 
        $view->setData($data);
        return new Response($view->render());
    }

    /**
     * Summary of adminCreateUserSite
     * @return Response
     */
    public function adminCreateUserSite(){
        $company = (new CompanyRepository())->getAllCompanies();
        $role = (new UserRepository())->getAllRoles();

        $view = new AdminUserCreate();
        $view->setData([
            'role' => $role,
            'company' => $company
        ]);
        return new Response($view->render());
    }

    /**
     * Summary of trainerUserSite
     */
    public function trainerUserSite(){

    }

    /**
     * Summary of createUser
     * @param Request $request
     * @return RedirectResponse
     */
    public function createUser(Request $request){
        $firstname = trim((string) $request->request->get('firstname'));
        $lastname  = trim((string) $request->request->get('lastname'));
        $email     = trim((string) $request->request->get('email'));
        $roleId    = $request->request->get('role_id');
        $companyId = $request->request->get('company_id');
        $status    = $request->request->has('status');

        if ($firstname !== '' && $lastname !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && $roleId && $companyId) {
            $companyRepo = new CompanyRepository();            
            $passwordHash = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
            $companyObj   = $companyRepo->getCompanyById($companyId);

            $user = new User(0, $status, $firstname, $lastname, $email, $passwordHash, $roleId, $companyObj);     
            (new UserRepository())->save($user); 
            return new RedirectResponse('/course_management/public/index.php/admin/user');
        }
        return new RedirectResponse('/course_management/public/index.php/admin/user/create');
    }

    /**
     * Summary of editUser
     * @param Request $request
     * @param mixed $id
     * @return RedirectResponse
     */
    public function editUser(Request $request, $id){ 
        $id        = (int) $id;
        $firstname = trim((string) $request->request->get('firstname'));        
        $lastname  = trim((string) $request->request->get('lastname'));
        $email     = trim((string) $request->request->get('email'));
        $roleId    = (string) $request->request->get('role_id');
        $companyId = (int) $request->request->get('company_id');
        $status    = $request->request->has('status');

        if ($id > 0 && $firstname !== '' && $lastname !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && $roleId !== '' && $companyId > 0) {
            $companyRepo = new CompanyRepository();
            $existingUser = (new UserRepository())->getUserById($id);
            $companyObj   = $companyRepo->getCompanyById($companyId);

            $user = new User($id, $status, $firstname, $lastname, $email, $existingUser->getPassword(), $roleId, $companyObj);
            (new UserRepository())->update($user);
            return new RedirectResponse('/course_management/public/index.php/admin/user/edit/' . $id);
        }
        return new RedirectResponse('/course_management/public/index.php/admin/user/edit/' . $id);
    }
    
    /**
     * Summary of deleteUser
     * Users should not be deleted 
     * deleteUser function is only for testing
     */
    public function deleteUser(Request $request):Response{
        (new UserRepository())->delete((int) ($request->request->get('delete_id')));
        return new RedirectResponse('/course_management/public/index.php/admin/user');
    }

    /**
     * Summary of changeUserState
    */
    public function changeUserState(){

    }

    /**
     * Summary of listAllUsers
     * @return array
     */
    private function listAllUsers(){
        $userList = (new UserRepository())->load();
        return $userList;
    }

    /**
     * Summary of showUser
     * @param int $id
     * @return User|null
     */
    private function showUser(int $id){
        $userData = (new UserRepository())->getUserById($id);
        return $userData;
    }
}
?>