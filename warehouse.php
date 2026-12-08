<?php 
include 'ceksession.php';
include 'function.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Warehouse</title>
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
                </div>
                <div class="sb-sidenav-footer text-light text-center small" style="padding: 10px;">
                &copy; 2025 Faiz, Ecofah, Anye, Fina, Arief, Fathih
            </div>
            </nav>
        </div>

        <!-- Main Content -->
        <div id="layoutSidenav_content">
            <main class="container-fluid p-4">
                <h2 class="mb-4">Warehouse - Sparepart List</h2>

                <div class="card mb-4">
                    <div class="card-body">
                        <table id="datatablesSimple" class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>No Part</th>
                                    <th>Part Name</th>
                                    <th>Specification</th>
                                    <th>Storage Location</th>
                                    <th>Min Stock</th>
                                    <th>Max Stock</th>
                                    <th>Available</th>
                                    <th>Gambar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $result = mysqli_query($koneksi, "SELECT * FROM warehouse ORDER BY id_sparepart ASC");
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>
                                        <td>{$row['id_sparepart']}</td>
                                        <td>{$row['no_part']}</td>
                                        <td>{$row['part_name']}</td>
                                        <td>{$row['spec']}</td>
                                        <td>{$row['storage_location']}</td>
                                        <td>{$row['minimum_stock']}</td>
                                        <td>{$row['maximum_stock']}</td>
                                        <td>{$row['available_stock']}</td>
                                        <td><img src ='{$row['image']}' alt='gambar' width='150'></td>
                                    </tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- JS -->
    <script src="js/scripts.js"></script>
    <script src="npm/npm-simple-datatables.min.js"></script>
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
