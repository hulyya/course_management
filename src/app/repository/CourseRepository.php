<?php
namespace src\app\repository;
use src\app\model\Course;
use src\app\core\DB;

class CourseRepository {
    private DB $db;
    function __construct() {
        $this->db = new DB();
    }


    public function save(Course $course){
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "INSERT INTO courses 
                                    (state,
                                    title, 
                                    description) 
                                VALUES 
                                    (1,
                                    :title, 
                                    :description)"
                                );


        return $stmt->execute ([
            ':title'        => $course->getTitle(),
            ':description'  => $course->getDescription()
        ]);
    }


    public function load():array{
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->query(
                            "SELECT * 
                            FROM courses"
                            );

        $courses = [];
        while ($data = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $courses[] = new Course(  
                $data['title'], 
                $data['description'], 
                $data['state'], 
                [],
                $data['id']
            );
        }
        return $courses;
    }


    public function loadOnlyActiveCourses():array{
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->query(
                            "SELECT * 
                            FROM courses
                            WHERE state = 1"
                            );

        $courses = [];
        while ($data = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $courses[] = new Course(  
                $data['title'], 
                $data['description'], 
                $data['state'], 
                [],
                $data['id']
            );
        }
        return $courses;
    }


    public function delete(int $id):bool{
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "DELETE FROM courses 
                                 WHERE id = :id"
                                );
        return $stmt->execute([
            ':id' => $id
        ]);
    }


    public function update(Course $course):bool{
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "UPDATE courses 
                                SET 
                                    state       = :state,
                                    title       = :title, 
                                    description = :description 
                                WHERE id = :id"
                                );

        return $stmt->execute([
            ':id'           => $course->getId(),
            ':state'        => $course->getState(),
            ':title'        => $course->getTitle(),
            ':description'  => $course->getDescription()
        ]);
    }

    public function getLastCourseId(): int {
    $pdo  = $this->db->getConnection();
    $stmt = $pdo->query(
                        "SELECT MAX(id) 
                        FROM courses"
                        );
    return (int) $stmt->fetchColumn();
    }

    public function getCourseById(int $id):?Course{
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "SELECT * 
                                FROM courses 
                                WHERE id = :id"
                                );

        $stmt->execute([
            ':id' => $id
        ]);

        $data = $stmt->fetch(\PDO::FETCH_ASSOC);
        if ($data) {
            return new Course(
                (string) $data['title'],
                (string) $data['description'],
                (bool) $data['state'],
                [],
                (int) $data['id']
            );
        }
        return null;
    }
}
?>