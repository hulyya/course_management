<?php
namespace src\app\repository;
use src\app\core\DB;
use src\app\model\User; 
use src\app\repository\CompanyRepository;
class UserRepository{
    private DB $db;
    private CompanyRepository $companyRepository;
    function __construct() {
        $this->db = new DB();
        $this->companyRepository = new CompanyRepository();
    }
 

    public function save(User $user){
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "INSERT INTO users 
                                    (state,
                                    firstname, 
                                    lastname, 
                                    email, 
                                    password_hash, 
                                    role_id, 
                                    company_id) 
                                VALUES 
                                    (1, 
                                    :firstname, 
                                    :lastname, 
                                    :email, 
                                    :password_hash,
                                (SELECT 
                                    id 
                                FROM roles 
                                WHERE 
                                    name = :role), 
                                :company_id)"
                                );

        return $stmt->execute ([
            ':firstname'        => $user->getFirstname(),
            ':lastname'         => $user->getLastname(),
            ':email'            => $user->getEmail(),
            ':password_hash'    => $user->getPassword(),
            ':role_id'          => (int)$user->getRole(),
            ':company_id'       => $user->getCompany()->getId()
        ]);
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
                $data['state'], 
                $data['firstname'], 
                $data['lastname'], 
                $data['email'], 
                '',
                $data['role'] ?? 'Unbekannt',
                $this->companyRepository->getCompanyById((int) $data['company_id']),
                $data['id']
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


    public function changeState(User $user):bool{
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "UPDATE users 
                                 SET state = :state
                                 WHERE id = :id"
                                );

        return $stmt->execute([
            ':id'       => $user->getId(),
            ':state'    => $user->getState()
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
                                
                                WHERE roles.name = 'trainer'"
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
                                
                                WHERE users.email = :email"
                                );

        $stmt->execute([':email' => $email]);
        $data = $stmt->fetch(\PDO::FETCH_ASSOC);

        if ($data) {
            return new User( 
                $data['state'], 
                $data['firstname'], 
                $data['lastname'], 
                $data['email'], 
                $data['password_hash'],
                $data['role'] ?? 'Unbekannt',
                $this->companyRepository->getCompanyById((int) $data['company_id']),
                $data['id']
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
                                
                                WHERE users.id = :id"
                                );

        $stmt->execute([
            ':id' => $id
        ]);
        $data = $stmt->fetch(\PDO::FETCH_ASSOC);
        if($data){
            return new User( 
                $data['state'], 
                $data['firstname'], 
                $data['lastname'], 
                $data['email'], 
                '',
                $data['role'] ?? 'Unbekannt',
                $this->companyRepository->getCompanyById((int) $data['company_id']),
                $data['id']
            );
        }
        return null;
    }
}
?>