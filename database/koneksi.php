<?php
// Kelas untuk koneksi ke database
class Database {
    private $host = 'localhost';
    private $dbname = 'product_management';
    private $username = 'root';
    private $password = '';
    public $conn;

    // Fungsi untuk membuat koneksi ke database
    public function connect() {
        try {
            $this->conn = new PDO("mysql:host={$this->host};dbname={$this->dbname}", $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->conn;
        } catch (PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
            exit;
        }
    }
}
?>
