<?php
include("function.php");

function getLogMasuk($koneksi) {
    $sql = "
        SELECT 
            stock_log.*, 
            warehouse.part_name 
        FROM 
            stock_log 
        JOIN 
            warehouse 
        ON 
            stock_log.id_sparepart = warehouse.id_sparepart 
        WHERE 
            stock_log.change_type = 'IN' 
        ORDER BY 
            stock_log.change_date DESC
    ";
    return mysqli_query($koneksi, $sql);
}

function getLogKeluar($koneksi) {
    $sql = "
        SELECT 
            stock_log.*, 
            warehouse.part_name 
        FROM 
            stock_log 
        JOIN 
            warehouse 
        ON 
            stock_log.id_sparepart = warehouse.id_sparepart 
        WHERE 
            stock_log.change_type = 'OUT' 
        ORDER BY 
            stock_log.change_date DESC
    ";
    return mysqli_query($koneksi, $sql);
}
?>
