<?php
require_once 'Database.php';

class Buku {
    private $db;
    private $table_name = "buku";
    public $id;
    public $judul;
    public $penulis;
    public $tahun_terbit;

    public function __construct() {
        $database = new Database();
        $this->db = $database->conn;
    }
    public function tampilkanSemua() {
        $query = "SELECT id, judul, penulis, tahun_terbit FROM " . $this->table_name . " ORDER BY judul ASC";

        $result = $this->db->query($query);
        
        return $result; 
    }
}