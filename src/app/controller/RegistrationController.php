<?php
namespace src\app\controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\RedirectResponse;

use src\app\model\Registration;
use src\app\repository\RegistrationRepository;
use src\app\repository\CourseSessionRepository;
use src\app\view\trainer\RegistrationList;
use src\app\view\employee\EmployeeRegistration;

class RegistrationController{
    public function employeeRegistrationSite(Request $request): Response {
        $id = (int) $request->getSession()->get('user_id');
        $registration = (new RegistrationRepository())->getRegistrationByUserId($id);
        $session       = (new CourseSessionRepository())->getCourseSessionById($id);
        $view = new EmployeeRegistration();
        $view->setData([
            'session' => $session,
            'registration' => $registration
        ]);
        return new Response($view->render());
    }
    
    /**
     * Summary of createSessionRegistration
     */
    public function createSessionRegistration(){
        $registration = (new RegistrationRepository())->save();
        
    }

    public function cancelRegistration(){
        
    }



    /**
     * Summary of cancelSessionRegistration
     */
    public function cancelSessionRegistration(){

    }



    /**
     * Summary of listAllRegistrations
     * TRAINER
     */
    public function listAllRegistrations(Request $request, int $id): Response {
        $registrations = (new RegistrationRepository())->loadBySessionId($id);
        $session       = (new CourseSessionRepository())->getCourseSessionById($id);

        $view = new RegistrationList();
        $view->setData([
            'registrations' => $registrations,
            'session'       => $session
        ]);
        return new Response($view->render());
    }



}

?>