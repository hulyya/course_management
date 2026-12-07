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
    
    /**
     * Summary of adminListCourseSite
     * @return Response
     * Shows a page with all Courses and Sessions
     */
    public function adminListCourseSite():Response{
        $courses = $this->listAllCourses();
        $view = new AdminCourse();
        $view->setData($courses);
        return new Response($view->render());
    }

    /**
     * Summary of adminCreateCourseSite
     * @return Response
     */
    public function adminCreateCourseSite ():Response{
        $trainers = (new CourseSessionRepository())->getAllTrainers();
        $locations = (new CourseSessionRepository())->getAllLocations();

        $view = new AdminCourseCreate();
        $view->setData([
            'trainers'  => $trainers,
            'locations' => $locations,
        ]);
        return new Response($view->render());
    } 

    /**
     * Summary of adminEditCourseSite
     * @param Request $request
     * @param mixed $id
     * @return Response
     */
    public function adminEditCourseSite(Request $request, $id): Response {
    $course = $this->showCourse($id);
    $session = $this->listAllSessions($id);
    $view = new AdminCourseSessionEdit();
    $data = [
        "course" => $course,
        "session" => $session,
        "trainers"  => (new CourseSessionRepository())->getAllTrainers(),
        "locations" => (new CourseSessionRepository())->getAllLocations()
    ];
    $view->setData($data);
    return new Response($view->render());
    }
    
    /**
     * Summary of employeeCourseSite
     * @return Response
     */
    public function employeeCourseSite(Request $request): Response {
        $courses            = $this->listAllCourses();
        $registrationRepo   = new RegistrationRepository();
        $registrationCounts = [];
        foreach ($courses as $course) {
            foreach ($course->getCourseSessions() as $session) {
                $registrationCounts[$session->getId()] = $registrationRepo->countActiveRegistrationsBySessionId($session->getId());
            }
        }
        $view = new EmployeeCourse();
        $view->setData([
            'courses'            => $courses,
            'registrationCounts' => $registrationCounts
        ]);
        return new Response($view->render());
    }


    /**
     * Summary of employeeCourseDetailSite
     * @param Request $request
     * @param mixed $id
     * @return Response
     */
    public function employeeCourseDetailSite(Request $request, $id): Response {
        $course  = $this->showCourse($id);
        $session = $this->listAllSessions($id);
        $registrationRepo   = new RegistrationRepository();
        $registrationCounts = [];
        foreach ($session as $data) {
            $registrationCounts[$data->getId()] = $registrationRepo->countActiveRegistrationsBySessionId($data->getId());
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
        $sessions = (new CourseSessionRepository())->loadAllTrainerSessions($trainerId);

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
            "trainers"  => (new CourseSessionRepository())->getAllTrainers(),
            "locations" => (new CourseSessionRepository())->getAllLocations()
        ]);
        return new Response($view->render());
    }

    /**
     * Summary of createCourse()
     * creates one course
     */
    public function createCourse(Request $request) {
        $title       = trim($request->request->get('title', ''));
        $description = trim($request->request->get('description', ''));

        $course = new Course(0, $title, $description, true, []);
        $data = new CourseRepository();
        $data->save($course);
        $courseObj = $data->getCourseById($data->getLastCourseId());

        $session = new CourseSession(
            0,
            new \DateTime(trim($request->request->get('start_time'))),
            new \DateTime(trim($request->request->get('end_time'))),
            (new UserRepository())->getUserById($request->request->getInt('trainer_id')),
            (new LocationRepository())->getLocationById($request->request->getInt('location_id')),
            $courseObj
        );
        (new CourseSessionRepository())->save($session);
        return new RedirectResponse('/course_management/public/index.php/admin/course');
    }

    /**
     * Summary of editCourse
     * @param Request $request
     * @param mixed $id
     * @return RedirectResponse
     */
    public function editCourse(Request $request, $id){
        $id          = (int) $id;
        $title       = trim($request->request->get('title'));
        $description = trim($request->request->get('description'));
        $course = new Course($id, $title, $description, true, []);
        (new CourseRepository())->update($course);
        $courseObj = (new CourseRepository())->getCourseById($id);
        $sessionRepo  = new CourseSessionRepository();
        $userRepo     = new UserRepository();
        $locationRepo = new LocationRepository();

        foreach ($request->request->all('sessions') as $sessionId => $s) {
            $session = new CourseSession(
                (int) $sessionId,
                new \DateTime($s['start_time']),
                new \DateTime($s['end_time']),
                (new UserRepository())->getUserById((int) $s['trainer_id']),
                (new LocationRepository())->getLocationById((int) $s['location_id']),
                $courseObj
            );
            (new CourseSessionRepository())->update($session);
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

    /**
     * Summary of deleteCourse()
     * deletes a course
     */
    public function deleteCourse(Request $request):Response{
        (new CourseRepository())->delete((int) ($request->request->get('delete_id')));
        return new RedirectResponse('/course_management/public/index.php/admin/course');
    }

    /**
     * Summary of listAllCourses
     * lists all Courses from the database
     */
    private function listAllCourses(){
        $courseList = (new CourseRepository())->load();
        foreach ($courseList as $course ){
            $sessionList = $this->listAllSessions($course->getId());
            $course->setCourseSessions($sessionList);
        }
        return $courseList;
    }

    /**
     * Summary of showCourse
     * shows a specific Course
     */
    private function showCourse(int $id){
        return (new CourseRepository())->getCourseById($id);
    }

    /**
     * Summary of createSession
     * @param Request $request
     * @return RedirectResponse
     */
    public function createSession(Request $request): Response {
        $startObj    = new \DateTime(trim($request->request->get('start_time')));
        $endObj      = new \DateTime(trim($request->request->get('end_time')));
        $trainerObj  = (new UserRepository())->getUserById($request->request->getInt('trainer_id'));
        $locationObj = (new LocationRepository())->getLocationById($request->request->getInt('location_id'));
        $courseId    = $request->request->getInt('courseId');
        $courseObj   = (new CourseRepository())->getCourseById($courseId);

        $session = new CourseSession(0, $startObj, $endObj, $trainerObj, $locationObj, $courseObj);
        (new CourseSessionRepository())->save($session);

        return new RedirectResponse('/course_management/public/index.php/admin/course/edit/' . $courseId);
    }

    /**
     * Summmary of editSession
     */
    public function editSession(Request $request): array {
        $trainers  = (new UserRepository())->getAllTrainer();
        $locations = (new LocationRepository())->getAllLocations();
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
                (new UserRepository())->getUserById($formData['trainer']),
                (new LocationRepository())->getLocationById($formData['location']),
                (new CourseRepository())->getCourseById($formData['courseId'])
            );
            (new CourseSessionRepository())->update($session);
        }
        return $formData;
    }

    /**
     * Summary of deleteSession
     */
    public function deleteSession(Request $request){
            return (new CourseSessionRepository())->delete((int) ($request->request->get('delete_id')));
    }

    /**
     * Summary of listAllSessions
     * @return array 
     */
    private function listAllSessions(int $courseId): array{
        return (new CourseSessionRepository())->load($courseId);
    }
    
    /**
     * Summary of listAllOldSessions
     */
    public function listAllOldSessions(){
    }
    
    /**
     * Summary of listAllTrainerSessions
     * shows all trainer sessions  /???????
     */
    private function listAllTrainerSessions(int $trainerId){
        return (new CourseSessionRepository())->loadAllTrainerSessions($trainerId);
    }

    private function showSession(int $sessionId): ?CourseSession {
        return (new CourseSessionRepository())->getCourseSessionById($sessionId);
    }
}
?>