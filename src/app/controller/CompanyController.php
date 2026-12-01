<?php
namespace src\app\controller;

use src\app\view\admin\AdminCompany;
use src\app\view\admin\AdminCompanyCreate;
use src\app\view\admin\AdminCompanyEdit;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use src\app\model\Company;
use src\app\repository\CompanyRepository;

class CompanyController{
    
    /**
     * Summary of adminCompanySite
     * @return Response
     */
    public function adminCompanySite(){
        $companyList = $this->listAllCompanies();
        $view = new AdminCompany();
        $view->setData($companyList);
        return new Response($view->render());
    }

    /**
     * Summary of adminCreateCompanySite
     * @return Response
     */
    public function adminCreateCompanySite(){
        $view = new AdminCompanyCreate();
        return new Response($view->render());
    }

    /**
     * Summary of adminEditCompanySite
     * @param Request $request
     * @param mixed $id
     * @return Response
     */
    public function adminEditCompanySite(Request $request, $id){
        $company = $this->showCompany($id);
        $view = new AdminCompanyEdit();
        $view->setData([
            'company' => $company
        ]);
        return new Response($view->render());
    }

    /**
     * Summary of createCompany
     * @param Request $request
     * @return RedirectResponse
     */
    public function createCompany(Request $request){
            $name           =   trim($request->request->get('name'));
            $contact_person =   trim($request->request->get('contact_person'));
            $contact_email  =   trim($request->request->get('contact_email'));

            $company = new Company(0, true, $name, $contact_person, $contact_email);
            (new CompanyRepository())->save($company);
            return new RedirectResponse('/course_management/public/index.php/admin/company');
    }

    /**
     * Summary of editCompany
     * @param Request $request
     * @param mixed $id
     * @return RedirectResponse
     */
    public function editCompany(Request $request, $id){
            $id             =   (int) $id;
            $name           =   trim($request->request->get('name'));
            $contact_person =   trim($request->request->get('contact_person'));
            $contact_email  =   trim($request->request->get('contact_email'));
            $state          = $request->request->has('status');

            $company = new Company($id, $state, $name, $contact_person, $contact_email);
            (new CompanyRepository())->update($company);
            return new RedirectResponse('/course_management/public/index.php/admin/company/edit/'.$id);
    }

    /**
     * Summary of deleteCompany
     * @param Request $request
     * @return RedirectResponse
     */
    public function deleteCompany(Request $request):Response{
        (new CompanyRepository())->delete(($request->request->get('delete_id')));
        return new RedirectResponse('/course_management/public/index.php/admin/company');
    }

    /**
     * Summary of changeCompanyState
     */
    public function changeCompanyState(){

    }

    /**
     * Summary of listAllCompanies
     * @return array
     */
    private function listAllCompanies(){
        $companyList = (new CompanyRepository())->load();
        return $companyList;
    }

    /**
     * Summary of showCompany
     * @param int $id
     * @return Company|null
     */
    private function showCompany(int $id){
        return (new CompanyRepository())->getCompanyById($id);
    }
}
?>