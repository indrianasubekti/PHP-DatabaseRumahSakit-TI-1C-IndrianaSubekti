<?php
// Menyertakan file database.php yang berisi koneksi utama
require_once 'database.php';

// Membuat kelas Pasien yang mewarisi kelas Database
class Pasien extends Database {
    
    // Method untuk mengambil semua data pasien dari tabel
    public function tampilkanSemua() {
        $sql = "SELECT no_rm, nama, alamat, nohp, jeniskel, jenis_layanan, tgl_lahir FROM pasien";
        
        // Menggunakan properti $conn yang diwarisi dari kelas Database
        $result = $this->conn->query($sql);
        
        return $result;
    }
}

// Menginstansiasi objek dari kelas Pasien
$pasienObjek = new Pasien();
$dataPasien = $pasienObjek->tampilkanSemua();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pasien Rumah Sakit</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f9f9f9;
        }
        h2 {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .gender {
            text-align: center;
        }
    </style>
</head>
<body>

    <h2>Daftar Pasien Rumah Sakit</h2>

    <table>
        <thead>
            <tr>
                <th>No. RM</th>
                <th>Nama Pasien</th>
                <th>Alamat</th>
                <th>No. HP</th>
                <th class="gender">L/P</th>
                <th>Jenis Layanan</th>
                <th>Tanggal Lahir</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            // Memeriksa apakah ada data yang ditemukan
            if ($dataPasien->num_rows > 0) {
                // Melakukan perulangan untuk menampilkan setiap baris data
                while($row = $dataPasien->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['no_rm']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['alamat']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['nohp']) . "</td>";
                    echo "<td class='gender'>" . htmlspecialchars($row['jeniskel']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['jenis_layanan']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['tgl_lahir']) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center;'>Tidak ada data pasien ditemukan.</td></tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>