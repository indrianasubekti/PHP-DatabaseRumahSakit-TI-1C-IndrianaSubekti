<?php
// Menyertakan file database.php yang berisi koneksi utama
require_once 'database.php';

// Membuat kelas Dokter yang mewarisi kelas Database
class Dokter extends Database {
    
    // Method untuk mengambil semua data dokter dari tabel
    public function tampilkanSemua() {
        $sql = "SELECT id_dokter, nama, spesialisasi FROM dokter";
        
        // Menggunakan properti $conn yang diwarisi dari kelas Database
        $result = $this->conn->query($sql);
        
        return $result;
    }
}

// Menginstansiasi objek dari kelas Dokter
$dokterObjek = new Dokter();
$dataDokter = $dokterObjek->tampilkanSemua();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Dokter Rumah Sakit</title>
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
            background-color: #008CBA;
            color: white;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .center-text {
            text-align: center;
        }
    </style>
</head>
<body>

    <h2>Daftar Dokter Rumah Sakit</h2>

    <table>
        <thead>
            <tr>
                <th class="center-text" style="width: 15%;">ID Dokter</th>
                <th>Nama Dokter</th>
                <th>Spesialisasi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            // Memeriksa apakah ada data di dalam tabel dokter
            if ($dataDokter && $dataDokter->num_rows > 0) {
                // Melakukan perulangan untuk mengambil data dokter
                while($row = $dataDokter->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td class='center-text'>" . htmlspecialchars($row['id_dokter']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['spesialisasi']) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='3' style='text-align:center;'>Tidak ada data dokter ditemukan.</td></tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>