<?php
namespace src\app\repository;
use src\app\model\Registration;
use src\app\core\DB;

use DateTime;
use src\app\model\User;

class RegistrationRepository{
    private DB $db;
    private UserRepository $userRepository;
    private CourseSessionRepository $courseSessionRepository;

    function __construct() {
        $this->db = new DB();
        $this->userRepository = new UserRepository();
        $this->courseSessionRepository = new CourseSessionRepository();
    }



    /**
     * Summary of save
     * @param Registration $registration
     * saves a registration to the database
     */
    public function save(Registration $registration){
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "INSERT INTO registrations 
                                (user_id, 
                                session_id, 
                                registration_state) 
                                VALUES 
                                (:user_id, 
                                :session_id, 
                                :registration_state)"
                                );

        return $stmt->execute([
            ':user_id'              => $registration->getUser()->getId(),
            ':session_id'           => $registration->getSession()->getId(),
            ':registration_state'   => $registration->getRegistrationState(),
        ]);
    }



    /**
     * Summary of load
     * loads all registrations from the database
     * returns an array of Registration objects
     */
    public function load(): array {
        $pdo  = $this->db->getConnection();
        $stmt = $pdo->prepare(
            "SELECT 
            id, 
            user_id, 
            session_id, 
            registration_state, 
            cancelled_at, 
            cancellation_reason
            FROM registrations"
        );
        $stmt->execute();
        $registrations = [];

        while ($data = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $registrations[] = new Registration(
                $this->userRepository ->getUserById((int) $data['user_id']),
                (string) $data['registration_state'],
                $this->courseSessionRepository->getCourseSessionById((int) $data['session_id']),
                !empty($data['cancelled_at']) ? new DateTime($data['cancelled_at']) : new DateTime(),
                (string) ($data['cancellation_reason'] ?? ''),
                (int) $data['id']
            );
        }
        return $registrations;
    }



    /**
     * Summary of upodate
     * updates a registration in the database
     * @param Registration $registration
     */
    public function update(Registration $registration){
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "UPDATE registrations 
                                SET 
                                user_id = :user_id, 
                                session_id = :session_id, 
                                registration_state = :registration_state, 
                                cancelled_at = :cancelled_at, 
                                cancellation_reason = :cancellation_reason
                                WHERE id = :id"
                                );

        return $stmt->execute([
            ':id'                   => $registration->getId(),
            ':user_id'              => $registration->getUser()->getId(),
            ':session_id'           => $registration->getSession()->getId(),
            ':registration_state'   => $registration->getRegistrationState(),
            ':cancelled_at'         => $registration->getCancelledAt()->format('Y-m-d'),
            ':cancellation_reason'  => $registration->getCancellationReason()
        ]);
    }



    public function loadBySessionId(int $sessionId): array {
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "SELECT
                                id,
                                user_id,
                                session_id,
                                registration_state,
                                cancelled_at,
                                cancellation_reason
                                FROM registrations
                                WHERE session_id = :session_id"
                                );

        $stmt->execute([':session_id' => $sessionId]);
        $registrations = [];

        while ($data = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $registrations[] = new Registration(
                $this->userRepository ->getUserById((int) $data['user_id']),
                (string) $data['registration_state'],
                $this->courseSessionRepository->getCourseSessionById((int) $data['session_id']),
                !empty($data['cancelled_at']) ? new DateTime($data['cancelled_at']) : new DateTime(),
                (string) ($data['cancellation_reason'] ?? ''),
                (int) $data['id']
            );
        }
        return $registrations;
    }



    public function getRegistrationByUserId(int $userId){
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "SELECT
                                id,
                                user_id,
                                session_id,
                                registration_state,
                                cancelled_at,
                                cancellation_reason
                                FROM registrations
                                WHERE user_id = :user_id"
                                );
        
        $stmt->execute(['user_id' => $userId]);
        $registrations = [];
        
        while ($data = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $registrations[] = new Registration(
                $this->userRepository ->getUserById((int) $data['user_id']),
                (string) $data['registration_state'],
                $this->courseSessionRepository->getCourseSessionById((int) $data['session_id']),
                !empty($data['cancelled_at']) ? new DateTime($data['cancelled_at']) : new DateTime(),
                (string) ($data['cancellation_reason'] ?? ''),
                (int) $data['id']
            );
        }
        return $registrations;
    }



    public function getRegistrationById(int $id): ?Registration {
        $pdo  = $this->db->getConnection();
        $stmt = $pdo->prepare(
            "SELECT 
                id, 
                user_id, 
                session_id, 
                registration_state, 
                cancelled_at, 
                cancellation_reason 
            FROM registrations 
            WHERE id = :id"
        );

        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch(\PDO::FETCH_ASSOC);

        if ($data) {
            return new Registration(
                $this->userRepository ->getUserById((int) $data['user_id']),
                (string) $data['registration_state'],
                $this->courseSessionRepository->getCourseSessionById((int) $data['session_id']),
                !empty($data['cancelled_at']) ? new DateTime($data['cancelled_at']) : new DateTime(),
                (string) ($data['cancellation_reason'] ?? ''),
                (int) $data['id']
            );
        }
        return null;
    }



    public function countActiveRegistrationsBySessionId(int $sessionId): int {
        $pdo  = $this->db->getConnection();
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) 
            FROM registrations 
            WHERE session_id = :session_id 
            AND registration_state != 'cancelled'"
        );

        $stmt->execute([':session_id' => $sessionId]);
        return (int) $stmt->fetchColumn();
    }


}
?>