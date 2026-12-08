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

    private CompanyRepository $companyRepository ;

    public function __construct(){
        $this->companyRepository  = new CompanyRepository();
    }

    public function adminCompanySite(){
        $companyList = $this->listAllCompanies();
        $view = new AdminCompany();
        $view->setData($companyList);
        return new Response($view->render());
    }
    public function adminCreateCompanySite(){
        $view = new AdminCompanyCreate();
        return new Response($view->render());
    }
    public function adminEditCompanySite(Request $request, $id){
        $company = $this->showCompany($id);
        $view = new AdminCompanyEdit();
        $view->setData([
            'company' => $company
        ]);
        return new Response($view->render());
    }

    public function createCompany(Request $request){
            $name           =   trim($request->request->get('name'));
            $contact_person =   trim($request->request->get('contact_person'));
            $contact_email  =   trim($request->request->get('contact_email'));

            $company = new Company(true, $name, $contact_person, $contact_email);
            $this->companyRepository->save($company);
            return new RedirectResponse('/course_management/public/index.php/admin/company');
    }

    public function editCompany(Request $request, $id){
            $name           =   trim($request->request->get('name'));
            $contact_person =   trim($request->request->get('contact_person'));
            $contact_email  =   trim($request->request->get('contact_email'));
            $state          = $request->request->has('status');

            $company = new Company($state, $name, $contact_person, $contact_email, (int) $id);
            $this->companyRepository->update($company);
            return new RedirectResponse('/course_management/public/index.php/admin/company/edit/'.$id);
    }

    public function deleteCompany(Request $request):Response{
        $this->companyRepository->delete(($request->request->get('delete_id')));
        return new RedirectResponse('/course_management/public/index.php/admin/company');
    }

    public function changeCompanyState(){

    }

    private function listAllCompanies(){
        return $this->companyRepository->load();
    }

    private function showCompany(int $id){
        return $this->companyRepository->getCompanyById($id);
    }
}
?>