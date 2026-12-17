<?php
namespace src\app\controller;

use src\app\repository\RegistrationRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\RedirectResponse;

use src\app\model\CourseSession;
use src\app\model\Course;
use src\app\repository\CourseRepository;
use src\app\repository\CourseSessionRepository;
use src\app\repository\LocationRepository;
use src\app\repository\UserRepository;
use src\app\view\admin\AdminCourse;
use src\app\view\admin\AdminCourseSessionEdit;
use src\app\view\admin\AdminCourseCreate;
use src\app\view\employee\EmployeeCourse;
use src\app\view\employee\EmployeeCourseDetails;
use src\app\view\trainer\TrainerCourse;
use src\app\view\trainer\TrainerCourseDetails;

class CourseController {
    
    private CourseRepository $courseRepository;
    private CourseSessionRepository $courseSessionRepository;
    private RegistrationRepository $registrationRepository;
    private UserRepository $userRepository;
    private LocationRepository $locationRepository;

    public function __construct(){
        $this->courseRepository = new CourseRepository();
        $this->courseSessionRepository = new CourseSessionRepository();
        $this->registrationRepository = new RegistrationRepository();
        $this->userRepository = new UserRepository();
        $this->locationRepository = new LocationRepository();
    }

    /**
     * ADMIN 
     */
    public function adminCourseSite():Response{
        $courses = $this->listAllCourses();
        $registrationCounts = [];
        foreach ($courses as $course) {
            $activeSessions = $this->listAllSessions($course->getId());
            $course->setCourseSessions($activeSessions);
            foreach ($activeSessions as $session) {
                $registrationCounts[$session->getId()] = $this->registrationRepository->countActiveRegistrationsBySessionId($session->getId());
            }
        }
        $view = new AdminCourse();
        $view->setData([
            'courses'            => $courses,
            'registrationCounts' => $registrationCounts
        ]);
        return new Response($view->render());
    }
    public function adminCreateCourseSite ():Response{
        $trainers = $this->courseSessionRepository->getAllTrainers();
        $locations = $this->courseSessionRepository->getAllLocations();
        $view = new AdminCourseCreate();
        $view->setData([
            'trainers'  => $trainers,
            'locations' => $locations,
        ]);
        return new Response($view->render());
    } 
    public function adminEditCourseSite(Request $request, $id): Response {
    $course = $this->showCourse($id);
    $session = $this->listAllSessions($id);
    $view = new AdminCourseSessionEdit();
    $data = [
        "course" => $course,
        "session" => $session,
        "trainers"  => $this->courseSessionRepository->getAllTrainers(),
        "locations" => $this->courseSessionRepository->getAllLocations()
    ];
    $view->setData($data);
    return new Response($view->render());
    }

    /**
     * EMPLOYEE
     */
    public function employeeCourseSite(Request $request): Response {
        $courses = $this->listAllActiveCourses();
        $registrationCounts = [];

        foreach ($courses as $course) {
            $activeSessions = $this->listAllActivSessions($course->getId());
            $course->setCourseSessions($activeSessions);
            foreach ($activeSessions as $session) {
                $registrationCounts[$session->getId()] = $this->registrationRepository->countActiveRegistrationsBySessionId($session->getId());
            }
        }
        $view = new EmployeeCourse();
        $view->setData([
            'courses'            => $courses,
            'registrationCounts' => $registrationCounts
        ]);
        return new Response($view->render());
    }
    
    public function employeeCourseDetailSite(Request $request, $id): Response {
        $course  = $this->showCourse($id);
        $session = $this->listAllActivSessions($id);
        $registrationCounts = [];
        foreach ($session as $data) {
            $registrationCounts[$data->getId()] = $this->registrationRepository->countActiveRegistrationsBySessionId($data->getId());
        }

        $userId = $request->getSession()->get('user_id');
        $userRegistrations = $this->registrationRepository->getRegistrationByUserId($userId);
        $registrationStates = [];
        $courseState = null;
        foreach ($userRegistrations as $registration) {
            $regSession = $registration->getSession();
            $state      = $registration->getRegistrationState();
            $registrationStates[$regSession->getId()] = $state;

            if ($regSession->getCourse()->getId() === $course->getId()) {
                if ($state === 'attended') {
                    $courseState = 'attended';
                } elseif ($state === 'registered' && $courseState !== 'attended') {
                    $courseState = 'registered';
                }
            }
        }

        $view = new EmployeeCourseDetails();
        $view->setData([
            'course'             => $course,
            'session'            => $session,
            'registrationCounts' => $registrationCounts,
            'registrationStates' => $registrationStates,
            'courseStatus'       => $courseState
        ]);
        return new Response($view->render());
    }


    
    /**
     * TRAINER
     */
    public function trainerCourseSite(Request $request): Response {
        $trainerId = (int) $request->getSession()->get('user_id');
        $sessions = $this->listAllTrainerSessions($trainerId);
        $registrationCounts = [];
        foreach ($sessions as $data) {
            $registrationCounts[$data->getId()] = $this->registrationRepository->countActiveRegistrationsBySessionId($data->getId());
        }
        $view = new TrainerCourse();
        $view->setData([
            'session'   => $sessions,
            'registrationCounts' => $registrationCounts
        ]);
        return new Response($view->render());
    }
    
    public function trainerCourseDetailSite(Request $request, $id):Response{
        $session = $this->showSession((int)$id);
        $course  = $session ? $session->getCourse() : null;
        $registrationCounts = [];
        if ($session) {
            $registrationCounts[$session->getId()] = $this->registrationRepository->countActiveRegistrationsBySessionId($session->getId());
        }
        $view = new TrainerCourseDetails();
        $view->setData([
            'course' => $course,
            'session' => $session,
            "trainers"  => $this->courseSessionRepository->getAllTrainers(),
            "locations" => $this->courseSessionRepository->getAllLocations(),
            'registrationCounts' => $registrationCounts
        ]);
        return new Response($view->render());
    }



    public function createCourse(Request $request) {
        $state       = $request->request->has('state');
        $title       = trim($request->request->get('title', ''));
        $description = trim($request->request->get('description', ''));

        $course = new Course($title, $description, $state);
        $this->courseRepository->save($course);
        $courseObj = $this->courseRepository->getCourseById($this->courseRepository->getLastCourseId());

        foreach ($request->request->all('new_sessions') as $data) {
            $session = new CourseSession(
                (bool) ($data['state']?? false),
                new \DateTime(trim($data['start_time'])),
                new \DateTime(trim($data['end_time'])),
                $this->userRepository->getUserById((int) $data['trainer_id']),
                $this->locationRepository->getLocationByIdActivState((int) $data['location_id']),
                $courseObj
            );
            $this->courseSessionRepository->save($session);
        }
        return new RedirectResponse('/course_management/public/index.php/admin/course');
    }


    public function editCourse(Request $request, $id){
        $state       = $request->request->has('state');
        $title       = trim($request->request->get('title'));
        $description = trim($request->request->get('description'));
        $course = new Course($title, $description, $state, null ,$id);

        $this->courseRepository->update($course);
        $courseObj = $this->courseRepository->getCourseById($id);
        $sessionRepo  = $this->courseSessionRepository;
        $userRepo     = $this->userRepository;
        $locationRepo = $this->locationRepository;

        foreach ($request->request->all('sessions') as $sessionId => $data) {
            $session = new CourseSession(
                (bool) ($data['state'] ?? false),
                new \DateTime($data['start_time']),
                new \DateTime($data['end_time']),
                $userRepo->getUserById((int) $data['trainer_id']),
                $locationRepo->getLocationByIdActivState((int) $data['location_id']),
                $courseObj,
                (int) $sessionId
            );
            $this->courseSessionRepository->update($session);
        }
        foreach ($request->request->all('new_sessions') as $data) {
            $newSession = new CourseSession(
                (bool) ($data['state'] ?? false),
                new \DateTime($data['start_time']),
                new \DateTime($data['end_time']),
                $userRepo->getUserById((int) $data['trainer_id']),
                $locationRepo->getLocationByIdActivState((int) $data['location_id']),
                $courseObj
            );
            $sessionRepo->save($newSession);
        }
        return new RedirectResponse('/course_management/public/index.php/admin/course/edit/' . $id);
    }

    public function deleteCourse(Request $request):Response{
        $this->courseRepository->delete((int) ($request->request->get('delete_id')));
        return new RedirectResponse('/course_management/public/index.php/admin/course');
    }

    private function listAllActiveCourses(){
        $courseList = $this->courseRepository->loadOnlyActiveCourses();
        foreach ($courseList as $course ){
            $sessionList = $this->listAllSessions($course->getId());
            $course->setCourseSessions($sessionList);
        }
        return $courseList;
    }

    private function listAllCourses(){
        $courseList = $this->courseRepository->load();
        foreach ($courseList as $course ){
            $sessionList = $this->listAllSessions($course->getId());
            $course->setCourseSessions($sessionList);
        }
        return $courseList;
    }

    private function showCourse(int $id){
        return $this->courseRepository->getCourseById($id);
    }

    public function createSession(Request $request): Response {
        $state       = (bool) $request->request->get('state', false);
        $startObj    = new \DateTime(trim($request->request->get('start_time')));
        $endObj      = new \DateTime(trim($request->request->get('end_time')));
        $trainerObj  = $this->userRepository->getUserById($request->request->getInt('trainer_id'));
        $locationObj = $this->locationRepository->getLocationById($request->request->getInt('location_id'));
        $courseId    = $request->request->getInt('courseId');
        $courseObj   = $this->courseRepository->getCourseById($courseId);

        $session = new CourseSession($state, $startObj, $endObj, $trainerObj, $locationObj, $courseObj);
        $this->courseSessionRepository->save($session);
        return new RedirectResponse('/course_management/public/index.php/admin/course/edit/' . $courseId);
    }

    public function editSession(Request $request): array {
        $trainers  = $this->userRepository->getAllTrainer();
        $locations = $this->locationRepository->getAllLocations();
        $formData = [
            'start_time' => '',
            'end_time'   => '',
            'trainer'    => 0,
            'location'   => 0,
            'courseId'   => 0,
            'trainers'   => $trainers,
            'locations'  => $locations,
        ];
        if ($request->isMethod('POST') && $request->request->has('edit_id')) {
            $formData['start_time'] = trim($request->request->get('start_time'));
            $formData['end_time']   = trim($request->request->get('end_time'));
            $formData['trainer']    = $request->request->getInt('trainer');
            $formData['location']   = $request->request->getInt('location');
            $formData['courseId']   = $request->request->getInt('courseId');

            $session = new CourseSession(
                (bool) ($data['state'] ?? false),
                new \DateTime($formData['start_time']),
                new \DateTime($formData['end_time']),
                $this->userRepository->getUserById($formData['trainer']),
                $this->locationRepository->getLocationById($formData['location']),
                $this->courseRepository->getCourseById($formData['courseId'])
            );
            $this->courseSessionRepository->update($session);
        }
        return $formData;

    }
    public function deleteSession(Request $request){
            return $this->courseSessionRepository->delete((int) ($request->request->get('delete_id')));
    }
    private function listAllSessions(int $courseId): array{
        return $this->courseSessionRepository->load($courseId);
    }
    private function listAllActivSessions(int $courseId): array{
        return $this->courseSessionRepository->loadOnlyActivSessions($courseId);
    }
    private function listAllTrainerSessions(int $trainerId){
        return $this->courseSessionRepository->loadAllTrainerSessions($trainerId);
    }
    private function showSession(int $sessionId): ?CourseSession {
        return $this->courseSessionRepository->getCourseSessionById($sessionId);
    }
}
?>