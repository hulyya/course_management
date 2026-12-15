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


    private function createRegistrationFromRow(array $data): ?Registration {
        $user    = $this->userRepository->getUserById((int) $data['user_id']);
        $session = $this->courseSessionRepository->getCourseSessionById((int) $data['session_id']);

        if ($user === null || $session === null) {
            return null;
        }
        return new Registration(
            $user,
            (string) $data['registration_state'],
            $session,
            !empty($data['cancelled_at']) ? new DateTime($data['cancelled_at']) : new DateTime(),
            (string) ($data['cancellation_reason'] ?? ''),
            (int) $data['id']
        );
    }


    public function save(Registration $registration){
        $pdo        = $this->db->getConnection();
        $userId     = $registration->getUser()->getId();
        $sessionId  = $registration->getSession()->getId();
        $check      = $pdo->prepare(
                                    "SELECT id 
                                    FROM registrations 
                                    WHERE user_id = :user_id 
                                    AND session_id = :session_id"
                                    );

        $check->execute([
            ':user_id'      => $userId,
            ':session_id'   => $sessionId
        ]);
        $existing = $check->fetch(\PDO::FETCH_ASSOC);

        if ($existing) {
            $stmt   = $pdo->prepare(
                                    "UPDATE registrations 
                                    SET 
                                        registration_state  = :registration_state,
                                        cancelled_at        = NULL,
                                        cancellation_reason = NULL
                                    WHERE id = :id"
                                    );

            return $stmt->execute([
                ':registration_state'   => $registration->getRegistrationState(),
                ':id'                   => $existing['id']
            ]);
        }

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
            ':user_id'              => $userId,
            ':session_id'           => $sessionId,
            ':registration_state'   => $registration->getRegistrationState(),
        ]);
    }




    /**
     * Summary of load
     * loads all registrations from the database
     * returns an array of Registration objects
     */
    public function load(): array {
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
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
            $reg = $this->createRegistrationFromRow($data);
            if ($reg !== null) {
                $registrations[] = $reg;
            }
        }
        return $registrations;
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
            $reg = $this->createRegistrationFromRow($data);
            if ($reg !== null) {
                $registrations[] = $reg;
            }
        }
        return $registrations;
    }


    /**
     * Summary of update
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


    public function updateAttendance(int $sessionId, array $registrationIds): void{
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare("UPDATE registrations
                                SET
                                  registration_state = 'attended'
                                WHERE id =:id 
                                AND session_id = :session_id 
                                AND registration_state = 'registered'
                                ");

        foreach ($registrationIds as $id) {
            $stmt->execute([
                ':id'         => (int)$id,
                ':session_id' => $sessionId
            ]);
        }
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
            $reg = $this->createRegistrationFromRow($data);
            if ($reg !== null) {
                $registrations[] = $reg;
            }
        }
        return $registrations;
    }



    public function getRegistrationById(int $id): ?Registration {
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
                                WHERE id = :id"
                                );

        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch(\PDO::FETCH_ASSOC);

        if ($data) {
            return $this->createRegistrationFromRow($data);
        }
        return null;
    }


    public function countActiveRegistrationsBySessionId(int $sessionId): int {
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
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