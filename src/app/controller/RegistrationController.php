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
use src\app\view\employee\EmployeeRegistrationCancel;

use DateTime;

class RegistrationController{
    public function employeeRegistrationSite(Request $request): Response {
        $userId = (int) $request->getSession()->get('user_id');
        $registrationRepo   = new RegistrationRepository();
        $registrations      = $registrationRepo->getRegistrationByUserId($userId);
        $registrationCounts = [];
        foreach ($registrations as $reg) {
            $sessionId = $reg->getSession()->getId();
            $registrationCounts[$sessionId] = $registrationRepo->countActiveRegistrationsBySessionId($sessionId);
        }

        $view = new EmployeeRegistration();
        $view->setData([
            'registration'       => $registrations,
            'registrationCounts' => $registrationCounts
        ]);

        return new Response($view->render());
    }


    public function cancelRegistrationSite(Request $request, $id): Response{
        $registration = (new RegistrationRepository())->getRegistrationById($id);
        $view = new EmployeeRegistrationCancel();
        $view->setData([
            'registration' => $registration
        ]);
        return new Response($view->render());
    }

    public function cancelRegistration(Request $request, $id): Response {
        $repository = new RegistrationRepository();
        
        $registration = $repository->getRegistrationById((int) $id);
        $registration->setRegistrationState('cancelled');
        $registration->setCancelledAt(new \DateTime());
        $registration->setCancellationReason(trim((string) $request->request->get('cancellation_reason')));

        $repository->update($registration); 
        return new RedirectResponse('/course_management/public/index.php/employee/registrations');
    }





    /**
     * Summary of createSessionRegistration
     */
    public function createSessionRegistration(){
        $registration = (new RegistrationRepository())->save();
        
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