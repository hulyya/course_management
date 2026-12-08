<?php
namespace src\app\repository;
use src\app\model\CourseSession;   
use src\app\repository\UserRepository;
use src\app\repository\LocationRepository;
use src\app\repository\CourseRepository;
use src\app\core\DB;

class CourseSessionRepository {
    private DB $db;
    private UserRepository $userRepository;
    private LocationRepository $locationRepository;
    private CompanyRepository $companyRepository;
    private CourseRepository $courseRepository;
    
    function __construct() {
        $this->db = new DB();
        $this->userRepository = new UserRepository();
        $this->locationRepository = new LocationRepository();
        $this->companyRepository = new CompanyRepository();
        $this->courseRepository = new CourseRepository();
    }



    /**
     * Summary of save
     * @param CourseSession $courseSession    
     * saves a course session to the database
     * 
     */
    public function save(CourseSession $courseSession){
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "INSERT INTO course_sessions 
                                (state,
                                course_id, 
                                start_time, 
                                end_time, 
                                location_id, 
                                trainer_id) 
                                 VALUES 
                                (1,
                                :course_id, 
                                :start_time, 
                                :end_time, 
                                :location_id, 
                                :trainer_id)"
                                );

        return $stmt->execute ([
            ':course_id'    => $courseSession->getCourse()->getId(),
            ':start_time'   => $courseSession->getStartTime()->format('Y-m-d H:i:s'),
            ':end_time'     => $courseSession->getEndTime()->format('Y-m-d H:i:s'),
            ':location_id'  => $courseSession->getLocation()->getId(),
            ':trainer_id'   => $courseSession->getTrainer()->getId()
        ]);
    }



    /**
     * Summary of load
     * @return array<CourseSession> returns an array of course sessions from the database
     * by course id!
     */
    public function load(int $courseId):array{
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "SELECT * 
                                FROM course_sessions 
                                WHERE course_id = :course_id"
                                );

        $stmt->execute([
            ':course_id' => $courseId
        ]);

        $course_sessions = [];
        while ($data = $stmt->fetch(\PDO::FETCH_ASSOC)) {
        new CourseSession(
            new \DateTime($data['start_time']),
            new \DateTime($data['end_time']),
            $this->userRepository->getUserById((int) $data['trainer_id']),
            $this->locationRepository->getLocationById((int) $data['location_id']),
            $this->courseRepository->getCourseById((int) $data['course_id']),
            (int) $data['id']
        );
        }
        return $course_sessions;
    }



    /**
     * Summary of delete
     * @param int $id
     * deletes a course session from the database by id
     */
    public function delete(int $id):bool{
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "DELETE FROM course_sessions 
                                WHERE id = :id"
                                );
        return $stmt->execute([
            ':id' => $id
        ]);
    }



    /**
     * Summary of update()
     * @param CourseSession $courseSession
     * updates edits in course session in the database
     */
    public function update(CourseSession $courseSession):bool{
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "UPDATE course_sessions 
                                 SET 
                                 start_time = :start_time, 
                                 end_time = :end_time, 
                                 location_id = :location_id, 
                                 trainer_id = :trainer_id, 
                                 course_id = :course_id
                                 WHERE id = :id"
                                );

        return $stmt->execute([
            ':id'           => $courseSession->getId(),
            ':start_time'   => $courseSession->getStartTime()->format('Y-m-d H:i:s'),
            ':end_time'     => $courseSession->getEndTime()->format('Y-m-d H:i:s'),
            ':location_id'  => $courseSession->getLocation()->getId(),
            ':trainer_id'   => $courseSession->getTrainer()->getId(),
            ':course_id'    => $courseSession->getCourse()->getId()
        ]);
    }



    /**
     * Summary of loadAllTrainerSessions
     * @param int $trainer_id
     * returns an array of course sessions from the database by trainer id
     */
    public function loadAllTrainerSessions(int $trainer_id):array{
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "SELECT * 
                                FROM course_sessions 
                                WHERE trainer_id = :trainer_id"
                                );

        $stmt->execute([
            ':trainer_id' => $trainer_id
        ]);
        $userRepo     = new UserRepository();
        $locationRepo = new LocationRepository();
        $courseRepo   = new CourseRepository();
        $course_sessions = [];
        while ($data = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            new CourseSession(
                new \DateTime($data['start_time']),
                new \DateTime($data['end_time']),
                $this->userRepository->getUserById((int) $data['trainer_id']),
                $this->locationRepository->getLocationById((int) $data['location_id']),
                $this->courseRepository->getCourseById((int) $data['course_id']),
                (int) $data['id']
            );
        }
        return $course_sessions;
    }



    /**
     * Summary of getCourseSessionById
     * 
     */
    public function getCourseSessionByCourseId(int $id): ?CourseSession {
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "SELECT *
                                FROM course_sessions
                                WHERE course_id = :course_id
                                LIMIT 1"
                                );

        $stmt->execute([
            'course_id' => $id
        ]);
        $data =$stmt->fetch(\PDO::FETCH_ASSOC);
        if ($data) {
            new CourseSession(
                new \DateTime($data['start_time']),
                new \DateTime($data['end_time']),
                $this->userRepository->getUserById((int) $data['trainer_id']),
                $this->locationRepository->getLocationById((int) $data['location_id']),
                $this->courseRepository->getCourseById((int) $data['course_id']),
                (int) $data['id']
            );  
        }
        return null;
    }



    public function getCourseSessionById(int $id): ?CourseSession {
    $pdo    = $this->db->getConnection();
    $stmt   = $pdo->prepare(
                            "SELECT *
                            FROM course_sessions
                            WHERE id = :id"
                            );

    $stmt->execute([
        'id' => $id
    ]);
    $data = $stmt->fetch(\PDO::FETCH_ASSOC);
    if ($data) {
        new CourseSession(
            new \DateTime($data['start_time']),
            new \DateTime($data['end_time']),
            $this->userRepository->getUserById((int) $data['trainer_id']),
            $this->locationRepository->getLocationById((int) $data['location_id']),
            $this->courseRepository->getCourseById((int) $data['course_id']),
            (int) $data['id']
        );
    }
    return null;
    }
    


    /**
     * Summary of getAllTrainers
     * @return array
     */
    public function getAllTrainers(): array {
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "SELECT u.id, u.firstname, u.lastname 
                                FROM users u
                                INNER JOIN roles r ON u.role_id = r.id
                                WHERE r.name = :role AND u.state = 1"
                                );
        $stmt->execute([':role' => 'trainer']);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }


    
    /**
     * Summary of getAllLocations
     * @return array
     */
    public function getAllLocations(): array {
    $pdo = $this->db->getConnection();
    $stmt = $pdo->query("SELECT 
                        id,
                        name 
                        FROM locations 
                        WHERE state = 1"
                        );

    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }


}
?>