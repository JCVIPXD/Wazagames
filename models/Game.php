<?php

class Game {

    private $db;

    public function __construct($pdo){
        $this->db = $pdo;
    }

    public function getAll(){

        $sql = "SELECT * FROM games";

        return $this->db->query($sql)
                        ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id){

        $sql = "SELECT * FROM games WHERE id=?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

}