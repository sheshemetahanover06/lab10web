<?php
require_once 'database.php';

class Mobil {
    private $conn;
    private $table = 'mobil';
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    // Get all data
    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY id DESC";
        $result = $this->conn->query($query);
        return $result;
    }
    
    // Get single data by ID
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Create new data
    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (foto, merk, warna, harga) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("sssi", $data['foto'], $data['merk'], $data['warna'], $data['harga']);
        
        if($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return false;
    }
    
    // Update data
    public function update($id, $data) {
        if(isset($data['foto']) && !empty($data['foto'])) {
            $query = "UPDATE " . $this->table . " SET foto = ?, merk = ?, warna = ?, harga = ? WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("sssii", $data['foto'], $data['merk'], $data['warna'], $data['harga'], $id);
        } else {
            $query = "UPDATE " . $this->table . " SET merk = ?, warna = ?, harga = ? WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("ssii", $data['merk'], $data['warna'], $data['harga'], $id);
        }
        
        return $stmt->execute();
    }
    
    // Delete data
    public function delete($id) {
        // Get foto path first
        $data = $this->getById($id);
        if($data && !empty($data['foto']) && file_exists($data['foto'])) {
            unlink($data['foto']);
        }
        
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>