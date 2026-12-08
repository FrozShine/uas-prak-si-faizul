<?php 
include 'ceksession.php'; 
include 'function.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link href="css/styles.css" rel="stylesheet">
    <link href="css/style.min.css" rel="stylesheet" />
    <script src="js/jsdelivr.js"></script>
    <script src="js/all.js" crossorigin="anonymous"></script>
    <link rel="icon" href="assets/img/logo.png" type="image/x-icon">
</head>
<body class="sb-nav-fixed">
     <!-- Navbar -->
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-danger">
        <a class="navbar-brand ps-3" href="dashboard.php"> <img src="assets/img/logo.png" alt="Logo" style="height:30px; margin-right:8px;"> <span>PE Stock Master</span></a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle"><i class="fas fa-bars"></i></button>
        <ul class="navbar-nav ms-auto me-3">
            <li class="nav-item">
                <a class="nav-link" href="#" onclick="confirmLogout(event)">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </nav>

    <div id="layoutSidenav">
        <!-- Sidebar -->
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark bg-body-secondary" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <a class="nav-link" href="order.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-shopping-cart"></i></div>
                            Order
                        </a>
                        <a class="nav-link" href="warehouse.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-warehouse"></i></div>
                            Warehouse
                        </a>
                        <a class="nav-link" href="updateStock.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-edit "></i></div>
                            Update Stock
                        </a>
                        <a class="nav-link" href="chart.php">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-chart-simple"></i></div>
                            Chart Stock
                        </a>
                    </div>
                </div><!-- Sidebar Footer Copyright -->
            <div class="sb-sidenav-footer text-light text-center small" style="padding: 10px;">
                &copy; 2025 Faiz, Ecofah, Anye, Fina, Arief, Fathih
            </div>
            </nav>
        </div>

        
        <!-- Main Content -->
        <div id="layoutSidenav_content">
            <main class="container-fluid p-4">
                <h1 class="mt-4">Welcome, <?php echo $_SESSION['username']; ?>!</h1>
                <p>This is your dashboard.</p>

                <div class="row">

                <div class="col-xl-3 col-md-6">
                                <div class="card bg-danger text-white mb-4">
                                    <div class="card-body">Total barang di Warehouse</div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-white stretched-link" href="warehouse.php">
                                        <?php
                                        $queryWh = "SELECT SUM(available_stock) AS total_barang
                                                    FROM warehouse
                                                    ";
                                        $resultWh = mysqli_query($koneksi, $queryWh);
                                        $rowOut = mysqli_fetch_assoc($resultWh);
                                        $totalBarang = $rowOut['total_barang'] ?? 0;
                                        ?>
                                        <?= $totalBarang ?> barang 
                                        </a>
                                        <div class="small text-white">
                                        <i class="fas fa-angle-right"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                <div class="col-xl-3 col-md-6">
                               <div class="card bg-danger text-white mb-4">
                                    <div class="card-body">Barang keluar</div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-white stretched-link" href="stockOut.php">
                                        
                                        <?php
                                        // Query barang keluar
                                        $queryOut = "SELECT SUM(qty_changed) AS total_keluar 
                                                    FROM stock_log 
                                                    WHERE change_type = 'OUT' 
                                                    AND change_date >= CURDATE() - INTERVAL 100 DAY";
                                        $resultOut = mysqli_query($koneksi, $queryOut);
                                        $rowOut = mysqli_fetch_assoc($resultOut);
                                        $totalKeluar = $rowOut['total_keluar'] ?? 0;
                                        ?>
                                        <?= $totalKeluar ?> barang keluar
                                        </a>
                                        <div class="small text-white">
                                        <i class="fas fa-angle-right"></i>
                                        </div>
                                    </div>
                                    </div>
                                </div>

                                <div class="col-xl-3 col-md-6">
                                <div class="card bg-danger text-white mb-4">
                                    <div class="card-body">Barang masuk</div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-white stretched-link" href="stockIn.php">
                                        
                                        <?php
                                        // Query barang masuk
                                        $queryIn = "SELECT SUM(qty_changed) AS total_masuk 
                                                    FROM stock_log 
                                                    WHERE change_type = 'IN' 
                                                    AND change_date >= CURDATE() - INTERVAL 100 DAY";
                                        $resultIn = mysqli_query($koneksi, $queryIn);
                                        $rowIn = mysqli_fetch_assoc($resultIn);
                                        $totalMasuk = $rowIn['total_masuk'] ?? 0;
                                        ?>

                                        <?= $totalMasuk ?> barang masuk<br>
                                        </a>
                                        <div class="small text-white">
                                        <i class="fas fa-angle-right"></i>
                                        </div>
                                    </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Chart Barang -->
                <div class="card mt-4">
                        <div class="card-header"><i class="fas fa-chart-bar me-1"></i>Jumlah Sparepart</div>
                        <div class="card-body">
                            <canvas id="sparepartChart" height="170px"></canvas>
                        </div>
                    </div>
            </main>
        </div>
    </div>

    <!-- JS untuk Sidebar Toggle -->
    <script src="js/scripts.js"></script>
    <script src="js/chart.js"></script>
    <script src="js/chartjs-plugin-annotation.min.js"></script>
    <script src="npm/chart.js"></script>
        <script>
        const datatable = new simpleDatatables.DataTable("#datatablesSimple");

        function confirmLogout(event) {
            event.preventDefault();
            if (confirm("Apakah Anda yakin ingin logout?")) {
                window.location.href = "logout.php";
            }
        }
    </script>
    
</body>
</html>
