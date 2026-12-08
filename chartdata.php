<?php
require_once("function.php");

$query = "SELECT part_name, available_stock, minimum_stock, maximum_stock 
          FROM warehouse 
          ORDER BY available_stock ASC ";
$result = mysqli_query($koneksi, $query);

$partNames = [];
$availableStocks = [];
$minStocks = [];
$maxStocks = [];

while ($row = mysqli_fetch_assoc($result)) {
    $partNames[] = $row['part_name'];
    $availableStocks[] = $row['available_stock'];
  
}

$data = [
    "labels" => $partNames,
    "available_stock" => $availableStocks,
    "minimum_stock" => $minStocks,
    "maximum_stock" => $maxStocks
];

header('Content-Type: application/json');
echo json_encode($data);
?>
