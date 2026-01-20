<?php
// File untuk generate password hash
// Akses: http://localhost:8080/generate-hash.php

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Password Hash Generator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1e3a8a 0%, #0f766e 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .card {
            max-width: 500px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-lock"></i> Password Hash Generator</h5>
        </div>
        <div class="card-body">
            <?php
            $hash = '';
            if ($_POST && isset($_POST['password'])) {
                $password = $_POST['password'];
                $hash = password_hash($password, PASSWORD_DEFAULT);
                ?>
                <div class="alert alert-success">
                    <p><strong>Password:</strong> <code><?= htmlspecialchars($password) ?></code></p>
                    <p><strong>Hash:</strong></p>
                    <textarea class="form-control" rows="3" readonly><?= $hash ?></textarea>
                    <small class="d-block mt-2">Copy hash ini ke database users table di kolom password</small>
                </div>
                <?php
            }
            ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Masukkan Password:</label>
                    <input type="text" class="form-control" name="password" placeholder="password" value="password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-cog"></i> Generate Hash
                </button>
            </form>

            <hr>

            <h6>📝 Default Demo Account Hash:</h6>
            <p><small><strong>Password:</strong> password</small></p>
            <p><small><strong>Hash:</strong></small><br>
            <code style="font-size: 0.75rem; word-break: break-all;">
            $2y$10$slYQmyNdGzin7olVG0KTLOYi2thbWiYECYlSHwjpsUcMa4sxWqtxy
            </code></p>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>
