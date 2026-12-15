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
use src\app\view\admin\AdminRegistration;

use DateTime;
use src\app\repository\UserRepository;

class RegistrationController{

    private RegistrationRepository $registrationRepository;
    private CourseSessionRepository $courseSessionRepository;
    private UserRepository $userRepository;

    public function __construct(){
        $this->registrationRepository = new RegistrationRepository();
        $this->courseSessionRepository = new CourseSessionRepository();
        $this->userRepository = new UserRepository();
    }


    /**
     * ADMIN
     */
    public function adminRegistrationSite():Response{
        $registrations = $this->listAllRegistrations();
        $view = new AdminRegistration();
        $view->setData([
            'registrations' => $registrations
        ]);
        return new Response($view->render());
    }

    /**
     * EMPLOYEE
     */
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
    public function createSessionRegistration(Request $request, $id):Response{
        $userId = $request->getSession()->get('user_id');
        $user = $this->userRepository->getUserById($userId);
        $sessionId = $this->courseSessionRepository->getCourseSessionById($id);

        $registration = new Registration($user,'registered', $sessionId);
        $this->registrationRepository->save($registration);

        $courseId = $sessionId->getCourse()->getId();
        return new RedirectResponse('/course_management/public/index.php/employee/course/details/' . $courseId);
    }
    
    public function cancelRegistrationSite(Request $request, $id): Response{
        $registration = $this->registrationRepository->getRegistrationById($id);
        $view = new EmployeeRegistrationCancel();
        $view->setData([
            'registration' => $registration
        ]);
        return new Response($view->render());
    }

    /**
     * TRAINER
     */
    public function listAllTrainerRegistrations(Request $request, int $id): Response {
        $registrations = $this->registrationRepository->loadBySessionId($id);
        $session       = $this->courseSessionRepository->getCourseSessionById($id);

        $view = new RegistrationList();
        $view->setData([
            'registrations' => $registrations,
            'session'       => $session
        ]);
        return new Response($view->render());
    }
    public function saveAttendance(Request $request, $id): Response{
        $session = $this->courseSessionRepository->getCourseSessionById($id);
        if ($session->getEndTime()<new \DateTime()){
            $attendens = $request->request->all('attended');

           $this->registrationRepository->updateAttendance($id, $attendens);
        }
        return new RedirectResponse('/course_management/public/index.php/trainer/session/' . $id . '/registrations');
    }

    /**
     * BAUSTEINE
     */

    public function cancelRegistration(Request $request, $id): Response {

        $registration = $this->registrationRepository->getRegistrationById((int) $id);
        $registration->setRegistrationState('cancelled');
        $registration->setCancelledAt(new \DateTime());
        $registration->setCancellationReason(trim((string) $request->request->get('cancellation_reason')));

        $this->registrationRepository->update($registration); 
        return new RedirectResponse('/course_management/public/index.php/employee/registrations');
    }
    private function listAllRegistrations(){
        return $this->registrationRepository->load();
    }
}
?>