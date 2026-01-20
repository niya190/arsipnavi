<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sistem Manajemen Arsip Navigasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1e3a8a 0%, #0f766e 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 2rem 0;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            top: -100px;
            right: -100px;
        }

        .register-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 500px;
        }

        .register-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            animation: slideIn 0.5s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .register-header {
            background: linear-gradient(135deg, #1e3a8a 0%, #0f766e 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }

        .register-header i {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .register-header h1 {
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .register-header p {
            margin: 0;
            opacity: 0.9;
            font-size: 0.95rem;
        }

        .register-body {
            padding: 2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            color: #1e3a8a;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-label i {
            color: #0f766e;
            font-size: 1rem;
        }

        .form-control {
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #0f766e;
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.1);
        }

        .form-text {
            font-size: 0.8rem;
            color: #666;
            margin-top: 0.25rem;
        }

        .btn-register {
            width: 100%;
            padding: 0.75rem;
            background: linear-gradient(135deg, #1e3a8a 0%, #0f766e 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            cursor: pointer;
            margin-top: 1rem;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(15, 118, 110, 0.4);
            color: white;
        }

        .register-footer {
            padding: 1.5rem 2rem;
            background: #f9fafb;
            text-align: center;
            border-top: 1px solid #e5e7eb;
        }

        .register-footer p {
            margin: 0;
            color: #666;
            font-size: 0.9rem;
        }

        .register-footer a {
            color: #1e3a8a;
            font-weight: 600;
            text-decoration: none;
        }

        .register-footer a:hover {
            color: #0f766e;
        }

        .alert {
            border: none;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #dc2626;
        }

        .password-strength {
            margin-top: 0.5rem;
            height: 4px;
            background: #e5e7eb;
            border-radius: 2px;
            overflow: hidden;
        }

        .password-strength-bar {
            height: 100%;
            transition: all 0.3s ease;
            width: 0%;
        }

        .password-strength-bar.weak {
            background: #dc2626;
            width: 33%;
        }

        .password-strength-bar.medium {
            background: #f59e0b;
            width: 66%;
        }

        .password-strength-bar.strong {
            background: #16a34a;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-card">
            <!-- Header -->
            <div class="register-header">
                <i class="fas fa-user-plus"></i>
                <h1>Daftar Akun</h1>
                <p>Buat akun baru di Arsip Navigasi</p>
            </div>

            <!-- Body -->
            <div class="register-body">
                <!-- Alert Messages -->
                <?php if (session()->has('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i> 
                        <?php if (is_array(session('error'))): ?>
                            <ul class="mb-0">
                                <?php foreach (session('error') as $err): ?>
                                    <li><?= $err ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <?= session('error') ?>
                        <?php endif; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Register Form -->
                <form action="<?= base_url('/auth/register') ?>" method="POST" id="registerForm">
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-user"></i> Nama Lengkap
                        </label>
                        <input type="text" class="form-control" name="nama" required placeholder="Masukkan nama lengkap" value="<?= old('nama') ?>">
                        <small class="form-text">Minimal 3 karakter</small>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-envelope"></i> Email
                        </label>
                        <input type="email" class="form-control" name="email" required placeholder="Masukkan email Anda" value="<?= old('email') ?>">
                        <small class="form-text">Gunakan email yang valid</small>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-lock"></i> Password
                        </label>
                        <input type="password" class="form-control" name="password" id="password" required placeholder="Buat password yang kuat" onkeyup="checkPassword()">
                        <div class="password-strength" id="passwordStrength">
                            <div class="password-strength-bar" id="passwordBar"></div>
                        </div>
                        <small class="form-text">Minimal 6 karakter, gunakan angka dan huruf</small>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-check"></i> Konfirmasi Password
                        </label>
                        <input type="password" class="form-control" name="password_confirm" required placeholder="Ulangi password Anda">
                    </div>

                    <button type="submit" class="btn-register">
                        <i class="fas fa-user-check"></i> Daftar
                    </button>
                </form>
            </div>

            <!-- Footer -->
            <div class="register-footer">
                <p>Sudah punya akun? <a href="<?= base_url('/auth/login') ?>">Login di sini</a></p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function checkPassword() {
            const password = document.getElementById('password').value;
            const bar = document.getElementById('passwordBar');
            
            let strength = 0;
            
            if (password.length >= 6) strength++;
            if (/[a-z]/.test(password)) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^a-zA-Z0-9]/.test(password)) strength++;
            
            bar.className = 'password-strength-bar';
            
            if (strength < 2) {
                bar.classList.add('weak');
            } else if (strength < 4) {
                bar.classList.add('medium');
            } else {
                bar.classList.add('strong');
            }
        }

        // Validate form
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.querySelector('input[name="password"]').value;
            const confirm = document.querySelector('input[name="password_confirm"]').value;
            
            if (password !== confirm) {
                e.preventDefault();
                alert('Password tidak cocok!');
                return false;
            }
        });
    </script>
</body>
</html>
