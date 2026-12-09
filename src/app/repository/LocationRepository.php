<?php
namespace src\app\repository;
use src\app\model\Location;
use src\app\core\DB;
class LocationRepository {
    private DB $db;
    function __construct() {
        $this->db = new DB();
    }


    public function save(Location $location): bool {
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "INSERT INTO locations  
                                    (state,
                                    name, 
                                    street, 
                                    city, 
                                    room, 
                                    capacity) 
                                VALUES 
                                    (1,
                                    :name, 
                                    :street, 
                                    :city, 
                                    :room, 
                                    :capacity)"
                                );

        return $stmt->execute([
            ':name'     => $location->getName(),
            ':street'   => $location->getStreet(),
            ':city'     => $location->getCity(),
            ':room'     => $location->getRoom(),
            ':capacity' => $location->getCapacity()
        ]);
    }


    public function load(): array {
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "SELECT 
                                    id,
                                    state,     
                                    name, 
                                    street, 
                                    city, 
                                    room, 
                                    capacity 
                                FROM locations"
                                );

        $stmt->execute();
        $locations = [];
        while ($data = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $locations[] = new Location(
                $data['state'],
                $data['name'], 
                $data['street'], 
                $data['city'], 
                $data['room'], 
                $data['capacity'],
                $data['id']
            );
        }
        return $locations;
    }


    public function delete(int $id): bool {
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "DELETE FROM locations 
                                WHERE id = :id"
                                );
        return $stmt->execute([
            ':id' => $id
        ]);
    }


    public function update(Location $location): bool {
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "UPDATE locations 
                                SET 
                                    state = :state,
                                    name = :name, 
                                    street = :street, 
                                    city = :city, 
                                    room = :room, 
                                    capacity = :capacity 
                                WHERE id = :id"
                                );

        return $stmt->execute([
            ':id'       => $location->getId(),
            ':state'    => $location->getState(),
            ':name'     => $location->getName(),
            ':street'   => $location->getStreet(),
            ':city'     => $location->getCity(),
            ':room'     => $location->getRoom(),
            ':capacity' => $location->getCapacity()
        ]);
    }


    public function changeState(Location $location): bool {
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "UPDATE locations 
                                SET state = :state 
                                WHERE id = :id"
                                );
        return $stmt->execute([
            ':id'       => $location->getId(),
            ':state'    => (int)$location->getState()
        ]);
    }


    public function getAllLocations():array{
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "SELECT 
                                    locations.id,
                                    locations.name,
                                    locations.room,
                                    locations.street,
                                    locations.city,
                                    locations.capacity
                                FROM locations"
                                );

        $stmt ->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    public function getLocationById(int $id){
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "SELECT 
                                    id, 
                                    state, 
                                    name, 
                                    street, 
                                    city, 
                                    room, 
                                    capacity
                                FROM locations
                                WHERE id = :id"
                                );

        $stmt -> execute([
            ':id'=>$id
        ]);
        $data = $stmt ->fetch(\PDO::FETCH_ASSOC);
        if($data){
            return new Location(
                $data['state'],
                $data['name'],
                $data['street'],
                $data['city'],
                $data['room'],
                $data['capacity'],
                $data['id']
            );
        }
        return null;
    }

    public function getLocationByIdActivState(int $id){
        $pdo    = $this->db->getConnection();
        $stmt   = $pdo->prepare(
                                "SELECT 
                                    id, 
                                    state, 
                                    name, 
                                    street, 
                                    city, 
                                    room, 
                                    capacity
                                FROM locations
                                WHERE id = :id AND state = 1"
                                );

        $stmt -> execute([
            ':id'=>$id
        ]);
        $data = $stmt ->fetch(\PDO::FETCH_ASSOC);
        if($data){
            return new Location(
                $data['state'],
                $data['name'],
                $data['street'],
                $data['city'],
                $data['room'],
                $data['capacity'],
                $data['id']
            );
        }
        return null;
    }
}
?>