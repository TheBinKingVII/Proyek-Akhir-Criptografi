<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .register-card {
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            border-radius: 15px;
            overflow: hidden;
        }
        .register-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-register {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            transition: transform 0.2s;
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card register-card">
                    <div class="register-header">
                        <i class="bi bi-person-plus-fill fs-1 mb-3"></i>
                        <h3 class="mb-0">Register</h3>
                        <p class="mb-0 mt-2 opacity-75">Buat akun baru Anda</p>
                    </div>
                    <div class="card-body p-4">
                        <?php
                        // Tampilkan pesan error jika ada
                        if (isset($_SESSION['register_errors']) && !empty($_SESSION['register_errors'])) {
                            echo '<div class="alert alert-danger" role="alert">';
                            echo '<i class="bi bi-exclamation-triangle-fill me-2"></i>';
                            echo '<ul class="mb-0">';
                            foreach ($_SESSION['register_errors'] as $error) {
                                echo '<li>' . htmlspecialchars($error) . '</li>';
                            }
                            echo '</ul>';
                            echo '</div>';
                            unset($_SESSION['register_errors']);
                        }
                        
                        // Tampilkan pesan sukses jika ada
                        if (isset($_SESSION['register_success'])) {
                            echo '<div class="alert alert-success" role="alert">';
                            echo '<i class="bi bi-check-circle-fill me-2"></i>';
                            echo htmlspecialchars($_SESSION['register_success']);
                            echo '</div>';
                            unset($_SESSION['register_success']);
                        }
                        
                        // Ambil data yang sudah diisi sebelumnya
                        $saved_username = isset($_SESSION['register_data']['username']) ? htmlspecialchars($_SESSION['register_data']['username']) : '';
                        $saved_email = isset($_SESSION['register_data']['email']) ? htmlspecialchars($_SESSION['register_data']['email']) : '';
                        unset($_SESSION['register_data']);
                        ?>
                        <form action="../logic/register_process.php" method="POST">
                            <div class="mb-3">
                                <label for="username" class="form-label">
                                    <i class="bi bi-person-fill me-2"></i>Username
                                </label>
                                <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" value="<?php echo $saved_username; ?>" required minlength="8">
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    <i class="bi bi-envelope-fill me-2"></i>Email
                                </label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan email" value="<?php echo $saved_email; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">
                                    <i class="bi bi-lock-fill me-2"></i>Password
                                </label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required minlength="8">
                            </div>
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">
                                    <i class="bi bi-lock-fill me-2"></i>Konfirmasi Password
                                </label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Ulangi password" required minlength="8">
                            </div>
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="agree" name="agree" required>
                                <label class="form-check-label" for="agree">
                                    Saya setuju dengan syarat dan ketentuan
                                </label>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-register text-white py-2">
                                    <i class="bi bi-person-plus me-2"></i>Daftar
                                </button>
                            </div>
                        </form>
                        <hr class="my-4">
                        <div class="text-center">
                            <p class="mb-0">Sudah punya akun? 
                                <a href="login.php" class="text-decoration-none">Login di sini</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5.3.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>

