<?php
require_once("function.php");

// ----------------------------------------
// Ambil data log barang masuk & keluar
// ----------------------------------------

// Tabel log masuk
$sql_in = "SELECT * FROM stock_log WHERE change_type = 'IN' ORDER BY change_date DESC";
$result_in = mysqli_query($koneksi, $sql_in);

// Tabel log keluar
$sql_out = "SELECT * FROM stock_log WHERE change_type = 'OUT' ORDER BY change_date DESC";
$result_out = mysqli_query($koneksi, $sql_out);

// ----------------------------------------
// Hitung total qty masuk & keluar (untuk grafik pie/doughnut)
// ----------------------------------------
$query_total_in  = "SELECT SUM(qty_changed) AS total_masuk FROM stock_log WHERE change_type = 'IN'";
$query_total_out = "SELECT SUM(qty_changed) AS total_keluar FROM stock_log WHERE change_type = 'OUT'";

$result_total_in  = mysqli_query($koneksi, $query_total_in);
$result_total_out = mysqli_query($koneksi, $query_total_out);

$row_total_in  = mysqli_fetch_assoc($result_total_in);
$row_total_out = mysqli_fetch_assoc($result_total_out);

$data['total_masuk']  = isset($row_total_in['total_masuk']) ? (int)$row_total_in['total_masuk'] : 0;
$data['total_keluar'] = isset($row_total_out['total_keluar']) ? (int)$row_total_out['total_keluar'] : 0;

// ----------------------------------------
// Ambil data qty keluar (30 hari terakhir, untuk grafik line)
// ----------------------------------------
$query_out = "
    SELECT change_date, SUM(qty_changed) AS total_keluar
    FROM stock_log
    WHERE change_type = 'OUT' AND change_date >= CURDATE() - INTERVAL 30 DAY
    GROUP BY change_date
    ORDER BY change_date ASC
";

// Ambil data qty masuk (30 hari terakhir)
$query_in = "
    SELECT change_date, SUM(qty_changed) AS total_masuk
    FROM stock_log
    WHERE change_type = 'IN' AND change_date >= CURDATE() - INTERVAL 30 DAY
    GROUP BY change_date
    ORDER BY change_date ASC
";

$result_out = mysqli_query($koneksi, $query_out);
$result_in  = mysqli_query($koneksi, $query_in);

// ----------------------------------------
// Format data untuk dikirim ke JavaScript
// ----------------------------------------
$tanggal    = [];
$totalOut30 = [];
$totalIn30  = [];

// Ambil data barang keluar
while ($row = mysqli_fetch_assoc($result_out)) {
    $tanggal[]    = $row['change_date'];
    $totalOut30[] = $row['total_keluar'];
}

// Ambil data barang masuk
while ($row = mysqli_fetch_assoc($result_in)) {
    $totalIn30[] = $row['total_masuk'];
}

// Gabungkan ke dalam array $data
$data['labels']    = $tanggal;      // tanggal dari barang keluar
$data['data_out']  = $totalOut30;
$data['data_in']   = $totalIn30;

// ----------------------------------------
// Kirim data sebagai JSON ke frontend
// ----------------------------------------
header('Content-Type: application/json');
echo json_encode($data);
?>
