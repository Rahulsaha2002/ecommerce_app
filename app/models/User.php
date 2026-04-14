<?php

require_once "../app/core/Model.php";

class User extends Model
{
    private $table = "users";

    // 1️⃣ Register User
    public function create($data)
    {
        $sql = "INSERT INTO {$this->table} (name, email, password, created_at) 
                VALUES (:name, :email, :password, NOW())";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':name'     => $data['name'],
            ':email'    => $data['email'],
            ':password' => $data['password']
        ]);
    }

    // 2️⃣ Find user by email
    public function findByEmail($email)
    {
        $sql = "SELECT * FROM {$this->table} WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 3️⃣ Find user by ID
    public function findById($id)
    {
        $sql = "SELECT id, name, email FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAll()
    {
        $sql = "SELECT id, name, email, role, created_at FROM {$this->table} ORDER BY id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}