<?php
namespace src\app\repository;

use src\app\core\DB;
use src\app\model\User; 
use src\app\repository\CompanyRepository;

use DateTime;
class UserRepository{
    private DB $db;
    private CompanyRepository $companyRepository;
    
    function __construct() {
        $this->db = new DB();
        $this->companyRepository = new CompanyRepository();
    }

    public function save(User $user):bool{
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "INSERT INTO users 
                                    (state,
                                    firstname, 
                                    lastname, 
                                    email, 
                                    password_hash, 
                                    role_id, 
                                    company_id,
                                    reset_token,
                                    reset_token_expires_at) 
                                VALUES 
                                    (:state, 
                                    :firstname, 
                                    :lastname, 
                                    :email, 
                                    :password_hash,
                                    (SELECT id FROM roles WHERE name = :role), 
                                    :company_id,
                                    :reset_token,
                                    :reset_token_expires_at)"
                                );

        return $stmt->execute ([
            ':state'            => $user->getState(),
            ':firstname'        => $user->getFirstname(),
            ':lastname'         => $user->getLastname(),
            ':email'            => $user->getEmail(),
            ':password_hash'    => $user->getPassword(),
            ':role'             => $user->getRole(),
            ':company_id'       => $user->getCompany()->getId(),
            ':reset_token'      => $user->getResetToken(),
            ':reset_token_expires_at' => $user->getResetTokenExpiresAt()?->format('Y-m-d H:i:s')        ]);
    }


    public function load():array{
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "SELECT 
                                    users.*, 
                                    roles.name AS role
                                FROM users
                                LEFT JOIN roles ON users.role_id = roles.id"
                                );

        $stmt->execute();
        $users = [];
        while ($data = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $users[] = new User( 
                (bool) $data['state'], 
                $data['firstname'], 
                $data['lastname'], 
                $data['email'], 
                '',
                $data['role'] ?? 'Unbekannt',
                $this->companyRepository->getCompanyById((int) $data['company_id']),
                null,
                null,
                (int) $data['id']
            );
        }
        return $users;
    }


    public function delete(int $id):bool{
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "DELETE FROM users
                                WHERE id=:id"
                                );

        return $stmt->execute([
            'id'=>$id
        ]);
    }


    public function update(User $user): bool {
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "UPDATE users
                                SET
                                    state      = :state,
                                    firstname  = :firstname,
                                    lastname   = :lastname,
                                    email      = :email,
                                    role_id    = (SELECT id FROM roles WHERE name = :role),
                                    company_id = :company_id
                                WHERE id = :id"
                                );

        return $stmt->execute([
            ':id'         => $user->getId(),
            ':state'      => (int) $user->getState(),
            ':firstname'  => $user->getFirstname(),
            ':lastname'   => $user->getLastname(),
            ':email'      => $user->getEmail(),
            ':role'       => $user->getRole(),
            ':company_id' => $user->getCompany()->getId()
        ]);
    }   

    public function updatePasswordAndClearToken(int $userId, string $passwordHash): bool {
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "UPDATE users 
                                SET password_hash = :password_hash, 
                                    reset_token = NULL, 
                                    reset_token_expires_at = NULL 
                                WHERE id = :id"
                                );

        return $stmt->execute([
            ':password_hash' => $passwordHash,
            ':id'            => $userId
        ]);
    }

    public function updateResetToken(User $user){
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "UPDATE users
                                SET 
                                    reset_token = :reset_token,
                                    reset_token_expires_at = :reset_token_expires_at
                                WHERE id = :id"
                                );
    
        return $stmt->execute([
            ':id'                       => $user->getId(),
            ':reset_token'              => $user->getResetToken(),
            ':reset_token_expires_at'   => $user->getResetTokenExpiresAt()?->format('Y-m-d H:i:s')
        ]);
    }


    public function getAllTrainer():array{
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo ->prepare(
                                 "SELECT 
                                    users.id, 
                                    users.firstname, 
                                    users.lastname 
                                FROM users
                                
                                LEFT JOIN roles ON users.role_id = roles.id
                                
                                WHERE roles.name = 'trainer'
                                AND state = 1"
                               );

    $stmt->execute();
    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }


    public function getAllRoles():array{
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->query(
                            "SELECT 
                                id, 
                                name 
                            FROM roles"
                            );

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }    
    

    public function getUserByEmail(string $email): ?User {
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "SELECT
                                    users.id,
                                    users.state,
                                    users.firstname,
                                    users.lastname,
                                    users.email,
                                    users.password_hash,
                                    users.company_id,
                                    roles.name AS role
                                FROM users
                                
                                LEFT JOIN roles ON users.role_id = roles.id
                                
                                WHERE users.email = :email
                                AND state = 1"
                                );

        $stmt->execute([':email' => $email]);
        $data = $stmt->fetch(\PDO::FETCH_ASSOC);

        if ($data) {
            return new User( 
                (bool) $data['state'], 
                $data['firstname'], 
                $data['lastname'], 
                $data['email'], 
                $data['password_hash'],
                $data['role'] ?? 'Unbekannt',
                $this->companyRepository->getCompanyById((int) $data['company_id']),
                null,
                null,
                (int) $data['id']
            );
        }
        return null;
    }
    

    public function getUserById(int $id){
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "SELECT 
                                    users.id, 
                                    users.state, 
                                    users.firstname, 
                                    users.lastname, 
                                    users.email, 
                                    users.password_hash,
                                    users.company_id,
                                    roles.name AS role
                                FROM users

                                LEFT JOIN roles ON users.role_id = roles.id
                                
                                WHERE users.id = :id
                                AND state = 1"
                                );

        $stmt->execute([
            ':id' => $id
        ]);
        $data = $stmt->fetch(\PDO::FETCH_ASSOC);
        if($data){
            return new User( 
                (bool) $data['state'], 
                $data['firstname'], 
                $data['lastname'], 
                $data['email'], 
                '',
                $data['role'] ?? 'Unbekannt',
                $this->companyRepository->getCompanyById((int) $data['company_id']),
                null,
                null,
                (int) $data['id']
            );
        }
        return null;
    }

    public function getUserByResetToken(string $token): ?User {
    $pdo    = $this->db->getConnection();
    $stmt   = $pdo->prepare(
                            "SELECT 
                                users.*, 
                                roles.name AS role
                            FROM users
                            LEFT JOIN roles ON users.role_id = roles.id
                            WHERE users.reset_token = :token"
                                );

    $stmt->execute([':token' => $token]);
    $data = $stmt->fetch(\PDO::FETCH_ASSOC);

    if ($data) {
            if (!empty($data['reset_token_expires_at'])) {
                $resetTokenExpiresAt = new DateTime($data['reset_token_expires_at']);
            } else {
                $resetTokenExpiresAt = null;
            }
            return new User(
                (bool) $data['state'],
                $data['firstname'],
                $data['lastname'],
                $data['email'],
                $data['password_hash'],
                $data['role'] ?? 'Unbekannt',
                $this->companyRepository->getCompanyById((int) $data['company_id']),
                $data['reset_token'] ?? null,
                $resetTokenExpiresAt,
                (int) $data['id']
            );
        }
        return null;
    }
}
?>