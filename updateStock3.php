<?php 
include 'ceksession.php';
include 'function.php'; 

$success = null;
$error = null;

if (isset($_POST['add_sparepart'])) {
    $id = $_POST['id_sparepart'];
    $no = $_POST['no_part'];
    $name = $_POST['part_name'];
    $spec = $_POST['spec'];
    $loc = $_POST['storage_location'];
    $min = $_POST['minimum_stock'];
    $max = $_POST['maximum_stock'];
    $stock = $_POST['available_stock'];

    $img_name = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    $img_path = 'assets/img/' . basename($img_name);

    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    $ext = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        $error = "Format gambar tidak valid!";
    } elseif ($_FILES['image']['size'] > 2 * 1024 * 1024) {
        $error = "Ukuran gambar terlalu besar!";
    } else {
        move_uploaded_file($tmp_name, $img_path);
        $query = mysqli_query($koneksi, 
            "INSERT INTO warehouse (id_sparepart, no_part, part_name, spec, storage_location, minimum_stock, maximum_stock, available_stock, created_at, last_updated, image) 
            VALUES ('$id', '$no', '$name', '$spec', '$loc', $min, $max, $stock, NOW(), NOW(), 'assets/img/$img_name')"
        );
        $success = $query ? "Sparepart berhasil ditambahkan!" : "Gagal menambahkan sparepart!";
    }
}


if (isset($_POST['update_stock'])) {
    $id = $_POST['id_sparepart'];
    $type = $_POST['change_type'];
    $qty = intval($_POST['qty']);
    $logType = $type === 'IN' ? 'IN' : 'OUT';

    $cek = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT available_stock, minimum_stock, maximum_stock FROM warehouse WHERE id_sparepart = '$id'"));
    $stock_now = $cek['available_stock'];
    $min_stock = $cek['minimum_stock'];
    $max_stock = $cek['maximum_stock'];

    if ($type === 'OUT' && ($stock_now - $qty < $min_stock)) {
    $error = "Gagal: Pengurangan melebihi batas minimum stok!";
    } elseif ($type === 'IN' && ($stock_now + $qty > $max_stock)) {
    $error = "Gagal: Penambahan melebihi batas maksimum stok!";
    } else {
    $op = $type === 'IN' ? '+' : '-';
    mysqli_query($koneksi, "UPDATE warehouse SET available_stock = available_stock $op $qty WHERE id_sparepart = '$id'");
    mysqli_query($koneksi, "INSERT INTO stock_log (id_sparepart, change_type, qty_changed, changed_by) 
                            VALUES ('$id', '$logType', $qty, '{$_SESSION['username']}')");
    $success = "Stok berhasil diupdate!";
    }
}

if (isset($_POST['edit_sparepart'])) {
    $id = $_POST['edit_id_sparepart'];
    $no = $_POST['edit_no_part'];
    $name = $_POST['edit_part_name'];
    $spec = $_POST['edit_spec'];
    $loc = $_POST['edit_storage_location'];
    $min = $_POST['edit_minimum_stock'];
    $max = $_POST['edit_maximum_stock'];
    $stock = $_POST['edit_available_stock'];

    $query = mysqli_query($koneksi, "UPDATE warehouse SET 
        no_part = '$no', 
        part_name = '$name', 
        spec = '$spec', 
        storage_location = '$loc', 
        minimum_stock = $min, 
        maximum_stock = $max, 
        available_stock = $stock 
        WHERE id_sparepart = '$id'");

    $success = $query ? "Data sparepart berhasil diperbarui!" : "Gagal memperbarui data sparepart!";
}

if (isset($_POST['delete_sparepart'])) {
    $id = $_POST['delete_id_sparepart'];
    $query = mysqli_query($koneksi, "DELETE FROM warehouse WHERE id_sparepart = '$id'");
    $success = $query ? "Sparepart berhasil dihapus!" : "Gagal menghapus sparepart!";
} else {
    $error = "Aksi tidak dikenali!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Stock</title>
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
                &copy; 2023 Faiz, Ecofah, Anye, Fina, Arief, Fathih
            </div>
            </nav>
        </div>

        <!-- Main Content -->
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h2 class="mt-4">Tambah Sparepart</h2>
                    <form method="post" enctype="multipart/form-data" class="row g-3 mb-4">
                        <div class="col-md-3"><input type="text" name="id_sparepart" class="form-control" placeholder="ID Sparepart" required></div>
                        <div class="col-md-3"><input type="text" name="no_part" class="form-control" placeholder="No Part" required></div>
                        <div class="col-md-3"><input type="text" name="part_name" class="form-control" placeholder="Part Name" required></div>
                        <div class="col-md-3"><input type="text" name="spec" class="form-control" placeholder="Specification" required></div>
                        <div class="col-md-3"><input type="text" name="storage_location" class="form-control" placeholder="Location" required></div>
                        <div class="col-md-2"><input type="number" name="minimum_stock" class="form-control" placeholder="Min Stock" required></div>
                        <div class="col-md-2"><input type="number" name="maximum_stock" class="form-control" placeholder="Max Stock" required></div>
                        <div class="col-md-2"><input type="number" name="available_stock" class="form-control" placeholder="Available Stock" required></div>
                        <div class="mb-3 mt-3"><input class="form-control" type="file" name="image" placeholder="gambar" required></div>
                        <div class="col-md-2"><button type="submit" name="add_sparepart" class="btn btn-danger">Simpan</button></div>
                    </form>

                    <div id="editModal" style="display:none;">
                        <form method="post" id="editForm">
                            <div class="row g-3">
                            <input type="hidden" name="edit_id_sparepart">
                            <div class="col-12">
                                <label for="edit_no_part" class="form-label">No Part</label>
                                <input type="text" name="edit_no_part" id="edit_no_part" class="form-control" placeholder="Contoh: PN-001" required>
                            </div>
                            <div class="col-12">
                                <label for="edit_part_name" class="form-label">Part Name</label>
                                <input type="text" name="edit_part_name" id="edit_part_name" class="form-control" placeholder="Contoh: Bearing" required>
                            </div>
                            <div class="col-12">
                                <label for="edit_spec" class="form-label">Specification</label>
                                <input type="text" name="edit_spec" id="edit_spec" class="form-control" placeholder="Contoh: 6202 RS" required>
                            </div>
                            <div class="col-12">
                                <label for="edit_storage_location" class="form-label">Storage Location</label>
                                <input type="text" name="edit_storage_location" id="edit_storage_location" class="form-control" placeholder="Contoh: RACK A1" required>
                            </div>
                            <div class="col-12">
                                <label for="edit_minimum_stock" class="form-label">Minimum Stock</label>
                                <input type="number" name="edit_minimum_stock" id="edit_minimum_stock" class="form-control" placeholder="Contoh: 5" required>
                            </div>
                            <div class="col-12">
                                <label for="edit_maximum_stock" class="form-label">Maximum Stock</label>
                                <input type="number" name="edit_maximum_stock" id="edit_maximum_stock" class="form-control" placeholder="Contoh: 50" required>
                            </div>
                            <div class="col-12">
                                <label for="edit_available_stock" class="form-label">Available Stock</label>
                                <input type="number" name="edit_available_stock" id="edit_available_stock" class="form-control" placeholder="Contoh: 20" required>
                            </div>
                            <div class="col-12 text-center mt-3">
                                <button type="submit" name="edit_sparepart" class="btn btn-primary px-4">Simpan</button>
                            </div>
                            </div>
                        </form>
                    </div>

                    <!-- Search Form -->
                    <form method="get" class="row g-3 mb-3">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan ID atau Nama" value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-secondary">Cari</button>
                        </div>
                        <div class="col-md-2">
                            <a href="updateStock.php" class="btn btn-outline-secondary">Reset</a>
                        </div>
                    </form>

                    <h2 class="mt-4">Daftar Sparepart</h2>
                    <table id="datatablesSimple" class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th><th>No Part</th><th>Nama</th><th>Spec</th><th>Lokasi</th><th>Stok</th><th>Min</th><th>Max</th><th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';
                            $query = "SELECT * FROM warehouse";
                            if (!empty($search)) {
                                $query .= " WHERE id_sparepart LIKE '%$search%' OR part_name LIKE '%$search%' ";
                            }

                            $data = mysqli_query($koneksi, $query);
                            while($d = mysqli_fetch_array($data)) {
                                echo "<tr>
                                    <td>{$d['id_sparepart']}</td>
                                    <td>{$d['no_part']}</td>
                                    <td>{$d['part_name']}</td>
                                    <td>{$d['spec']}</td>
                                    <td>{$d['storage_location']}</td>
                                    <td>{$d['available_stock']}</td>
                                    <td>{$d['minimum_stock']}</td>
                                    <td>{$d['maximum_stock']}</td>
                                    <td>
                                    
                                        <button class='btn btn-warning btn-sm' onclick='editSparepart(" . htmlspecialchars(json_encode($d)) . ")'>Edit</button>

                                        <form method='post' class='d-inline' onsubmit=\"return confirm('Yakin ingin menghapus data ini?');\">
                                            <input type='hidden' name='delete_sparepart' value='1'>
                                            <input type='hidden' name='delete_id_sparepart' value='" . $d['id_sparepart'] . "'>
                                            <button type='submit' class='btn btn-danger btn-sm'>Delete</button>
                                        </form>
                                    </td>
                                </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>

    <script src="js/scripts.js"></script>
    <script>
    function editSparepart(data) {
    const formOriginal = document.querySelector("#editForm");
    const formClone = formOriginal.cloneNode(true); 
    formClone.id = "editFormClone";

    // Isi datanya ke form
    for (const key in data) {
        const input = formClone.querySelector(`[name='edit_${key}']`);
        if (input) {
            input.value = data[key];
        }
    }

    // Bungkus formClone di div
    const wrapper = document.createElement("div");
    wrapper.innerHTML = `<p><strong>Mengedit:</strong> ${data.part_name}</p>`;
    wrapper.appendChild(formClone);

    Swal.fire({
        title: 'Edit Sparepart',
        html: wrapper,
        showCancelButton: true,
        confirmButtonText: '<i class="fa fa-save"></i> Simpan',
        cancelButtonText: 'Batal',
        customClass: {
            confirmButton: 'btn btn-primary me-2',
            cancelButton: 'btn btn-secondary'
        },
        buttonsStyling: false,
        focusConfirm: false,
        preConfirm: () => {
            document.body.appendChild(formClone); // wajib, supaya bisa disubmit
            formClone.submit();
        }
    });
}


</script>
    <script>
    function confirmLogout(event) {
        event.preventDefault();
        if (confirm("Apakah Anda yakin ingin logout?")) {
            window.location.href = "logout.php";
        }
    }

    <?php if ($success): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '<?= $success ?>',
            showConfirmButton: false,
            timer: 2000
        });
    <?php elseif ($error): ?>
        Swal.fire({
            icon: 'error',
            title: 'Oops!',
            text: '<?= $error ?>',
            showConfirmButton: true
        });
    <?php endif; ?>
    </script>
    

</body>
</html>
