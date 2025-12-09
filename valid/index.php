<?php
session_start();
if (isset($_SESSION['status'])) {
    header("Location: home.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('./login-pic.avif');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 0 30px rgba(0, 238, 255, 0.3);
            transition: transform 0.3s ease;
        }

        .login-card:hover {
            transform: translateY(-10px);
        }

        .gradient-side {
            background: linear-gradient(135deg, rgba(16, 31, 50, 0.9), rgba(0, 148, 255, 0.8));
            border-radius: 20px 0 0 20px;
            padding: 4rem 2rem;
        }

        .form-side {
            padding: 3rem 2rem;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: white !important;
            border-radius: 30px;
            padding: 12px 20px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 0 15px rgba(0, 238, 255, 0.3);
        }

        .btn-glow {
            background: linear-gradient(45deg, #00f2ff, #006eff);
            border: none;
            border-radius: 30px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-glow:hover {
            transform: scale(1.05);
            box-shadow: 0 0 25px rgba(0, 238, 255, 0.5);
        }

        .icon-shine {
            filter: drop-shadow(0 0 8px rgba(0, 238, 255, 0.7));
        }

        .text-gradient {
            background: linear-gradient(45deg, #00f2ff, #006eff);

            background-clip: text;
            color: transparent;

            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="login-card">
                    <div class="row g-0">
                        <!-- Left Side -->
                        <div class="col-md-6 gradient-side d-flex align-items-center">
                            <div class="text-center text-white">
                                <h1 class="text-gradient mb-4 fw-bold">Welcome!</h1>
                                <p class="lead">Hermeta Kebele Resident Registration System</p>
                                <hr class="my-4 bg-white">
                                <div class="mt-4">
                                    <i class="bi bi-shield-lock-fill icon-shine fs-1"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Right Side -->
                        <div class="col-md-6 form-side">
                            <div class="h-100 d-flex flex-column justify-content-center">
                                <?php if (isset($_SESSION['error'])): ?>
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <?= $_SESSION['error'];
                                        unset($_SESSION['error']); ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                <?php endif; ?>

                                <h2 class="text-center text-white mb-4">System Login <i class="bi bi-person-circle ms-2"></i></h2>

                                <form action="login.php" method="post">
                                    <div class="mb-4">
                                        <label for="username" class="form-label text-white">Username</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-transparent text-white border-end-0">
                                                <i class="bi bi-person-fill"></i>
                                            </span>
                                            <input type="text" class="form-control" id="username" name="username" placeholder="Enter username" required>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label for="password" class="form-label text-white">Password</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-transparent text-white border-end-0">
                                                <i class="bi bi-lock-fill"></i>
                                            </span>
                                            <input type="password" class="form-control" id="password" name="passwords" placeholder="Enter password" required>
                                        </div>
                                    </div>

                                    <div class="d-grid mb-3">
                                        <button type="submit" class="btn btn-glow text-dark fw-bold">Login <i class="bi bi-arrow-right-circle ms-2"></i></button>
                                    </div>

                                    <div class="text-center mt-3">
                                        <a href="#forgot-password" class="text-decoration-none text-white-50">Forgot Password?</a>

                                        <a href="main_home.php">Back to home</a>

                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>