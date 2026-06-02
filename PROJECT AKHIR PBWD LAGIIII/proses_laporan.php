<?php
require_once 'auth.php';
wajib_admin();

include 'koneksi.php';

$query_omset = "
    SELECT SUM(total_bayar) AS total 
    FROM pesanan 
    WHERE status_pesanan = 'Selesai / Diantar'
";
$eksekusi_omset = mysqli_query($conn, $query_omset);
$total_omset = mysqli_fetch_assoc($eksekusi_omset)['total'] ?? 0;

$query_sukses = "
    SELECT COUNT(*) AS total 
    FROM pesanan 
    WHERE status_pesanan = 'Selesai / Diantar'
";
$eksekusi_sukses = mysqli_query($conn, $query_sukses);
$total_sukses = mysqli_fetch_assoc($eksekusi_sukses)['total'] ?? 0;

$query_grafik = "
    SELECT DATE(tanggal) AS tgl, SUM(total_bayar) AS total
    FROM pesanan
    WHERE status_pesanan = 'Selesai / Diantar'
    GROUP BY DATE(tanggal)
    ORDER BY tgl ASC
    LIMIT 7
";
$eksekusi_grafik = mysqli_query($conn, $query_grafik);

$array_tanggal = [];
$array_omset = [];

while ($row = mysqli_fetch_assoc($eksekusi_grafik)) {
    $array_tanggal[] = date('d M', strtotime($row['tgl']));
    $array_omset[] = $row['total'];
}
?>