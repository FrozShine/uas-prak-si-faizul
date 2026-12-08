<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login</title>
    <link href="css/styles.css" rel="stylesheet" />
    <link rel="icon" href="assets/img/logo.png" type="image/x-icon">

    <!-- Tambahan style untuk perbaikan tampilan -->
    <style>
        body {
            background-color: #d9534f; /* Soft red */
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .login-card {
            margin-top: auto;
            margin-bottom: auto;
        }

        .card {
            border-radius: 10px;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #dc3545; /* Red border focus */
        }

        footer {
            margin-top: auto;
        }

        .footer-text {
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="container d-flex flex-column justify-content-center align-items-center" style="flex:1;">
        <div class="row justify-content-center login-card w-100">
            <div class="col-md-5">
                <div class="card shadow border-0">
                    <div class="card-header bg-white text-center">
                        <img src="assets/img/login.png" alt="Logo" style="height:80px;" />
                    </div>
                    <div class="card-body">
                        <form action="ceklogin.php" method="POST">
                            <div class="form-floating mb-3">
                                <input class="form-control" id="username" name="username" type="text" required />
                                <label for="username">Username</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="password" name="password" type="password" required />
                                <label for="password">Password</label>
                            </div>
                            <div class="d-flex justify-content-center mt-4 mb-0">
                                <button class="btn btn-danger px-4" type="submit">Login</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="py-3 bg-light text-center mt-auto">
        <div class="container-fluid">
            <span class="text-muted footer-text">
                &copy; 2025 Faiz, Ecofah, Anye, Fina, Arief, Fathih
            </span>
        </div>
    </footer>
</body>
</html>
