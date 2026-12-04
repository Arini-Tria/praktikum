<?php
include "koneksi.php";

// Mengambil data mata kuliah
$query = "SELECT * FROM matakuliah
          ORDER BY semester ASC, kode_mk ASC";

$result = mysqli_query($koneksi, $query);

// Menghitung total SKS
$query_sks = "SELECT SUM(sks) AS total_sks FROM matakuliah";

$hasil_sks = mysqli_query($koneksi, $query_sks);
$data_sks = mysqli_fetch_assoc($hasil_sks);

$total_sks = $data_sks['total_sks'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mata Kuliah</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%; }
        th, td {
            border: 1px solid black;
            padding: 8px; }
        th {
            background-color: lightgray;}
    </style>
</head>
<body>
    <h2>DAFTAR MATA KULIAH</h2>
    <table>
        <tr>
            <th>No</th>
            <th>Kode MK</th>
            <th>Nama Mata Kuliah</th>
            <th>SKS</th>
            <th>Semester</th>
            <th>Jenis</th>
            <th>Dosen Pengampu</th>
        </tr>

        <?php
        $no = 1;

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . htmlspecialchars($row['kode_mk']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nama_mk']) . "</td>";
            echo "<td>" . $row['sks'] . "</td>";
            echo "<td>" . $row['semester'] . "</td>";
            echo "<td>" . htmlspecialchars($row['jenis']) . "</td>";
            echo "<td>" . htmlspecialchars($row['dosen_pengampu']) . "</td>";
            echo "</tr>";
        }
        ?>

    </table>
    <h3>
        Total SKS Seluruh Mata Kuliah:
        <?php echo $total_sks; ?> SKS
    </h3>
</body>
</html>