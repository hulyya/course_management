<?php
namespace src\app\controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\RedirectResponse;

use src\app\model\Registration;
use src\app\repository\RegistrationRepository;
use src\app\repository\CourseSessionRepository;
use src\app\view\trainer\RegistrationList;

class RegistrationController{
    /**
     * Summary of createSessionRegistration
     */
    public function createSessionRegistration(){
        
    }



    /**
     * Summary of cancelSessionRegistration
     */
    public function cancelSessionRegistration(){

    }



    /**
     * Summary of listAllRegistrations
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