<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Dreams Books</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, 'Poppins', sans-serif;
            background: linear-gradient(135deg, #F5E6B8 0%, #E8C96E 50%, #F5E6B8 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .register-card {
            background: #FFFFFF;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            width: 460px;
            padding: 42px 40px;
            border: 1px solid rgba(212, 165, 32, 0.15);
        }

        .register-header {
            text-align: center;
            margin-bottom: 34px;
        }

        .register-header h1 {
            font-size: 2rem;
            font-weight: 700;
            color: #B8860B;
        }

        .register-header p {
            color: #A0885C;
        }

        .alert-error {
            background: #FEF3E8;
            border-left: 4px solid #D4A520;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 24px;
            color: #B86B1F;
        }

        .alert-success {
            background: #E8F5E9;
            border-left: 4px solid #4CAF50;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 24px;
            color: #2E7D32;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-label {
            display: block;
            font-weight: 700;
            color: #8B6914;
            font-size: 0.75rem;
            text-transform: uppercase;
        }

        .form-control {
            width: 100%;
            border: 1.5px solid #E8DFC8;
            border-radius: 16px;
            padding: 12px 18px;
            background: #FFFDF9;
        }

        .form-control:focus {
            border-color: #D4A520;
            outline: none;
            box-shadow: 0 0 0 3px rgba(212, 165, 32, 0.2);
        }

        .btn-register {
            width: 100%;
            background: linear-gradient(135deg, #D4A520 0%, #B8860B 100%);
            border: none;
            padding: 13px 20px;
            border-radius: 40px;
            color: white;
            font-weight: 700;
        }

        .btn-register:hover {
            background: linear-gradient(135deg, #C49A1B 0%, #A67C00 100%);
        }

        .login-link {
            text-align: center;
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid #F0E8D8;
        }

        .login-link a {
            color: #C49A1B;
            font-weight: 700;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="register-card">
    <div class="register-header">
        <h1>📝 Daftar Akun</h1>
        <p>Buat akun Dreams Books</p>
    </div>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert-error">
            ⚠️ <?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert-success">
            ✅ <?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="../proses/register_proses.php">
        <div class="form-group">
            <label class="form-label">👤 Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" placeholder="Masukan nama lengkap" required>
        </div>

        <div class="form-group">
            <label class="form-label">📧 Email</label>
            <input type="email" name="email" class="form-control" placeholder="Masukan email" required>
        </div>

        <div class="form-group">
            <label class="form-label">🔒 Password</label>
            <input type="password" name="password" class="form-control" id="password" placeholder="Buat password (min 6 karakter)" required>
        </div>

        <div class="form-group">
            <label class="form-label">🔒 Konfirmasi Password</label>
            <input type="password" name="konfirmasi_password" class="form-control" id="confirm_password" placeholder="Ulangi password" required>
        </div>

        <div class="checkbox-wrapper" style="margin: 20px 0;">
            <label style="display: flex; align-items: center; gap: 10px;">
                <input type="checkbox" onclick="togglePass()"> 👁️ Lihat Password
            </label>
        </div>

        <div class="checkbox-wrapper" style="margin-bottom: 28px;">
            <label style="display: flex; align-items: center; gap: 10px;">
                <input type="checkbox" name="terms" required> ✅ Saya setuju syarat & ketentuan
            </label>
        </div>

        <button type="submit" class="btn-register">
            DAFTAR ➤
        </button>

        <div class="login-link">
            <p>Sudah punya akun? <a href="login.php">Login disini</a></p>
        </div>
    </form>
</div>

<script>
function togglePass() {
    var password = document.getElementById("password");
    var confirm = document.getElementById("confirm_password");
    if (password.type === "password") {
        password.type = "text";
        confirm.type = "text";
    } else {
        password.type = "password";
        confirm.type = "password";
    }
}
</script>

</body>
</html>