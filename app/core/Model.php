<?php

require_once ROOT_PATH . "/config/Database.php";

class Model
{
    protected $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    // Query function 
    public function query($sql, $data = [])
    {
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute($data);
        
        // For INSERT, UPDATE, DELETE operations, return boolean result
        if (stripos($sql, 'INSERT') === 0 || stripos($sql, 'UPDATE') === 0 || stripos($sql, 'DELETE') === 0) {
            return $result;
        }
        
        // For SELECT operations, return data
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}