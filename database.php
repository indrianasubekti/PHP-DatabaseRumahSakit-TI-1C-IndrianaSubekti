<?php
class Database {
    // Properti untuk menyimpan konfigurasi database menggunakan hak akses private
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "db_rumahsakit";
    
    // Properti untuk menyimpan objek koneksi
    public $conn;

    // Constructor otomatis berjalan saat objek diinstansiasi
    public function __construct() {
        // Membuat koneksi menggunakan ekstensi MySQLi secara Object-Oriented
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->database);

        // Memeriksa apakah koneksi mengalami error
        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }
        
        // Menampilkan pesan sukses jika berhasil terhubung
        echo "Koneksi Berhasil! Terhubung dengan basis data '" . $this->database . "' menggunakan konsep OOP.<br>";
    }
}

// Menguji koneksi dengan membuat objek dari kelas Database
$db = new Database();
?>