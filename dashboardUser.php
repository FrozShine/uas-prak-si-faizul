<?php include 'ceksession.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link href="css/styles.css" rel="stylesheet">
    <link href="css/style.min.css" rel="stylesheet" />
    <link href="css/all.min.css" rel="stylesheet">
    <script src="js/all.js" crossorigin="anonymous"></script>
    
    <link rel="icon" href="assets/img/logo.png" type="image/x-icon">
</head>

<body class="sb-nav-fixed">
     <!-- Navbar -->
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-danger">
        <a class="navbar-brand ps-3" href="dashboardUser.php"> <img src="assets/img/logo.png" alt="Logo" style="height:30px; margin-right:8px;"> <span>PE Stock Master</span></a>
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
                        <a class="nav-link" href="orderUser.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-shopping-cart"></i></div>
                            Order
                        </a>
                        <a class="nav-link" href="warehouseUser.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-warehouse"></i></div>
                            Warehouse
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
                <h1 class="mt-4">Welcome, <?php echo $_SESSION['username']; ?>!</h1>
                <p>This is your dashboard.</p>
                
                <div style="display: flex; justify-content: center; align-items: center;">
                    <img src="assets/img/login.png" alt="Logo" style="height:400px;  opacity:0.6;">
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
    function confirmLogout(event) {
       event.preventDefault();
       if (confirm("Apakah Anda yakin ingin logout?")) {
           window.location.href = "logout.php";
        }
    }
    </script>
</body>
</html>
