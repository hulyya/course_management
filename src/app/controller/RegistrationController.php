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

    private RegistrationRepository $registrationRepository;
    private CourseSessionRepository $courseSessionRepository;

    public function __construct(){
        $this->registrationRepository = new RegistrationRepository();
        $this->courseSessionRepository = new CourseSessionRepository();
    }

    public function employeeRegistrationSite(Request $request): Response {
        $userId = (int) $request->getSession()->get('user_id');
        $registrations      = $this->registrationRepository->getRegistrationByUserId($userId);
        $registrationCounts = [];
        foreach ($registrations as $data) {
            $sessionId = $data->getSession()->getId();
            $registrationCounts[$sessionId] = $this->registrationRepository->countActiveRegistrationsBySessionId($sessionId);
        }
        $view = new EmployeeRegistration();
        $view->setData([
            'registration'       => $registrations,
            'registrationCounts' => $registrationCounts
        ]);
        return new Response($view->render());
    }

    public function cancelRegistrationSite(Request $request, $id): Response{
        $registration = $this->registrationRepository->getRegistrationById($id);
        $view = new EmployeeRegistrationCancel();
        $view->setData([
            'registration' => $registration
        ]);
        return new Response($view->render());
    }

    public function cancelRegistration(Request $request, $id): Response {

        $registration = $this->registrationRepository->getRegistrationById((int) $id);
        $registration->setRegistrationState('cancelled');
        $registration->setCancelledAt(new \DateTime());
        $registration->setCancellationReason(trim((string) $request->request->get('cancellation_reason')));

        $this->registrationRepository->update($registration); 
        return new RedirectResponse('/course_management/public/index.php/employee/registrations');
    }

    public function createSessionRegistration(){
        $registration = $this->registrationRepository->save();
    }

    public function cancelSessionRegistration(){
    }

    /**
     * TRAINER
     */
    public function listAllRegistrations(Request $request, int $id): Response {
        $registrations = $this->registrationRepository->loadBySessionId($id);
        $session       = $this->courseSessionRepository->getCourseSessionById($id);

        $view = new RegistrationList();
        $view->setData([
            'registrations' => $registrations,
            'session'       => $session
        ]);
        return new Response($view->render());
    }
}
?>