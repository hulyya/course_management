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

    public function adminListCourseSite():Response{
        $courses = $this->listAllCourses();
        $view = new AdminCourse();
        $view->setData($courses);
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

    public function employeeCourseSite(Request $request): Response {
        $courses            = $this->listAllCourses();
        $registrationCounts = [];
        foreach ($courses as $course) {
            foreach ($course->getCourseSessions() as $session) {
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
        $session = $this->listAllSessions($id);
        $registrationCounts = [];
        foreach ($session as $data) {
            $registrationCounts[$data->getId()] = $this->registrationRepository->countActiveRegistrationsBySessionId($data->getId());
        }
        $view = new EmployeeCourseDetails();
        $view->setData([
            'course'             => $course,
            'session'            => $session,
            'registrationCounts' => $registrationCounts
        ]);
        return new Response($view->render());
    }
    
    public function trainerCourseSite(Request $request): Response {
        $trainerId = (int) $request->getSession()->get('user_id');
        $sessions = $this->courseSessionRepository->loadAllTrainerSessions($trainerId);

        $view = new TrainerCourse();
        $view->setData($sessions);
        return new Response($view->render());
    }
    public function trainerCourseDetailSite(Request $request, $id):Response{
        $session = $this->showSession((int)$id);
        $course  = $session ? $session->getCourse() : null;

        $view = new TrainerCourseDetails();
        $view->setData([
            'course' => $course,
            'session' => $session,
            "trainers"  => $this->courseSessionRepository->getAllTrainers(),
            "locations" => $this->courseSessionRepository->getAllLocations()
        ]);
        return new Response($view->render());
    }



    public function createCourse(Request $request) {
        $title       = trim($request->request->get('title', ''));
        $description = trim($request->request->get('description', ''));

        $course = new Course($title, $description, true, []);
        $data = $this->courseRepository;
        $data->save($course);
        $courseObj = $data->getCourseById($data->getLastCourseId());
        $session = new CourseSession(
            0,
            new \DateTime(trim($request->request->get('start_time'))),
            new \DateTime(trim($request->request->get('end_time'))),
            $this->userRepository->getUserById($request->request->getInt('trainer_id')),
            $this->locationRepository->getLocationById($request->request->getInt('location_id')),
            $courseObj
        );
        $this->courseSessionRepository->save($session);
        return new RedirectResponse('/course_management/public/index.php/admin/course');
    }

    public function editCourse(Request $request, $id){
        $id          = (int) $id;
        $title       = trim($request->request->get('title'));
        $description = trim($request->request->get('description'));
        $course = new Course($id, $title, $description, true, []);
        $this->courseRepository->update($course);
        $courseObj = $this->courseRepository->getCourseById($id);
        $sessionRepo  = $this->courseSessionRepository;
        $userRepo     = $this->userRepository;
        $locationRepo = $this->locationRepository;

        foreach ($request->request->all('sessions') as $sessionId => $s) {
            $session = new CourseSession(
                (int) $sessionId,
                new \DateTime($s['start_time']),
                new \DateTime($s['end_time']),
                $userRepo->getUserById((int) $s['trainer_id']),
                $locationRepo->getLocationById((int) $s['location_id']),
                $courseObj
            );
            $this->courseSessionRepository->update($session);
        }
        foreach ($request->request->all('new_sessions') as $s) {
            $newSession = new CourseSession(
                0,
                new \DateTime($s['start_time']),
                new \DateTime($s['end_time']),
                $userRepo->getUserById((int) $s['trainer_id']),
                $locationRepo->getLocationById((int) $s['location_id']),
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
        $startObj    = new \DateTime(trim($request->request->get('start_time')));
        $endObj      = new \DateTime(trim($request->request->get('end_time')));
        $trainerObj  = $this->userRepository->getUserById($request->request->getInt('trainer_id'));
        $locationObj = $this->locationRepository->getLocationById($request->request->getInt('location_id'));
        $courseId    = $request->request->getInt('courseId');
        $courseObj   = $this->courseRepository->getCourseById($courseId);

        $session = new CourseSession(0, $startObj, $endObj, $trainerObj, $locationObj, $courseObj);
        $this->courseSessionRepository->save($session);
        return new RedirectResponse('/course_management/public/index.php/admin/course/edit/' . $courseId);
    }

    public function editSession(Request $request): array {
        $trainers  = $this->userRepository->getAllTrainer();
        $locations = $this->locationRepository->getAllLocations();
        $formData = [
            'id'         => 0,
            'start_time' => '',
            'end_time'   => '',
            'trainer'    => 0,
            'location'   => 0,
            'courseId'   => 0,
            'trainers'   => $trainers,
            'locations'  => $locations,
        ];
        if ($request->isMethod('POST') && $request->request->has('edit_id')) {
            $formData['id']         = (int) $request->request->get('edit_id');
            $formData['start_time'] = trim($request->request->get('start_time'));
            $formData['end_time']   = trim($request->request->get('end_time'));
            $formData['trainer']    = $request->request->getInt('trainer');
            $formData['location']   = $request->request->getInt('location');
            $formData['courseId']   = $request->request->getInt('courseId');

            $session = new CourseSession(
                $formData['id'],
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
    public function listAllOldSessions(){
    }
    private function listAllTrainerSessions(int $trainerId){
        return $this->courseSessionRepository->loadAllTrainerSessions($trainerId);
    }
    private function showSession(int $sessionId): ?CourseSession {
        return $this->courseSessionRepository->getCourseSessionById($sessionId);
    }
}
?>