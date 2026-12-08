<?php
namespace src\app\repository;
use src\app\model\Company;
use src\app\core\DB;

class CompanyRepository {
    private DB $db;
    function __construct() {
        $this->db = new DB();
    }


    public function save(Company $company){
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "INSERT INTO companies 
                                    (state,
                                    name, 
                                    contact_person, 
                                    contact_email) 

                                VALUES 
                                    (1,
                                    :name, 
                                    :contact_person,
                                    :contact_email)"    
                                    );

        return $stmt->execute ([
            ':name'             => $company->getName(),
            ':contact_person'   => $company->getContactPerson(),
            ':contact_email'    => $company->getContactEmail()
        ]);
    }


    public function load():array{
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "SELECT * 
                                FROM companies"
                                );

        $stmt->execute();
        $companies = [];
        while ($data = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $companies[] = new Company(
                $data['state'], 
                $data['name'], 
                $data['contact_person'], 
                $data['contact_email'],
                $data['id']
            );
        }
        return $companies;
    }


    public function loadAllCourses():array{
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "SELECT * 
                                FROM companies
                                WHERE state = 1"
                                );

        $stmt->execute();
        $companies = [];
        while ($data = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $companies[] = new Company(
                $data['state'], 
                $data['name'], 
                $data['contact_person'], 
                $data['contact_email'],
                $data['id']
            );
        }
        return $companies;
    }


    public function delete(int $id):bool{
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "DELETE FROM companies 
                                 WHERE id = :id"
                                );

        return $stmt->execute ([
            ':id' => $id
        ]);
    }


    public function update(Company $company):bool{
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "UPDATE companies 
                                 SET 
                                    name = :name, 
                                    contact_person = :contact_person, 
                                    contact_email = :contact_email
                                 WHERE id = :id"
                                );

        return $stmt->execute ([
            ':id'               => $company->getId(),
            ':name'             => $company->getName(),
            ':contact_person'   => $company->getContactPerson(),
            ':contact_email'    => $company->getContactEmail()
        ]);
    }


    public function changeState(Company $company):bool{
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "UPDATE companies 
                                 SET 
                                 state = :state
                                 WHERE id = :id"
                                );

        return $stmt->execute ([
            ':id'       => $company->getId(),
            ':state'    => $company->getState()
        ]);
    }


    public function getCompanyById(int $id){
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "SELECT
                                    id,
                                    state,
                                    name,
                                    contact_person,
                                    contact_email
                                FROM companies
                                WHERE id = :id"
                                );

        $stmt->execute([
            ':id' => $id
        ]);

        $data = $stmt->fetch(\PDO::FETCH_ASSOC);
        if($data){
            return new Company(
                (bool) $data['state'],
                $data['name'],
                $data['contact_person'],
                $data['contact_email'],
                (int) $data['id']
            );
        }
    return null;
    }


    public function getAllCompanies():array{
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "SELECT
                                    companies.id,
                                    companies.name
                                FROM companies"
                                );

        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
?>