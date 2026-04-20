<?php
session_start();

if(isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) {
    header("Location: katalog.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login User | Dreams Books</title>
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

        .login-card {
            background: #FFFFFF;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            width: 460px;
            padding: 42px 40px;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            border: 1px solid rgba(212, 165, 32, 0.15);
        }

        .login-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 30px 55px -12px rgba(0, 0, 0, 0.3);
        }

        .login-header {
            text-align: center;
            margin-bottom: 34px;
        }

        .login-header h1 {
            font-size: 2rem;
            font-weight: 700;
            color: #B8860B;
            margin-bottom: 10px;
            letter-spacing: -0.5px;
        }

        .login-header p {
            color: #A0885C;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .alert-error {
            background: #FEF3E8;
            border-left: 4px solid #D4A520;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-size: 0.8rem;
            color: #B86B1F;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .alert-success {
            background: #E8F5E9;
            border-left: 4px solid #4CAF50;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-size: 0.8rem;
            color: #2E7D32;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-label {
            display: block;
            font-weight: 700;
            color: #8B6914;
            font-size: 0.75rem;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .form-control {
            width: 100%;
            border: 1.5px solid #E8DFC8;
            border-radius: 16px;
            padding: 12px 18px;
            font-size: 0.9rem;
            font-family: inherit;
            background: #FFFDF9;
            transition: all 0.2s ease;
            color: #4A3A1C;
        }

        .form-control:focus {
            border-color: #D4A520;
            outline: none;
            box-shadow: 0 0 0 3px rgba(212, 165, 32, 0.2);
            background: #FFFFFF;
        }

        .form-control::placeholder {
            color: #C8BCA0;
            font-weight: 400;
            font-size: 0.85rem;
        }

        .checkbox-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 18px 0 28px;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            font-size: 0.8rem;
            color: #6B5A3A;
            font-weight: 500;
        }

        .checkbox-label input {
            width: 17px;
            height: 17px;
            cursor: pointer;
            accent-color: #D4A520;
        }

        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, #D4A520 0%, #B8860B 100%);
            border: none;
            padding: 13px 20px;
            border-radius: 40px;
            font-weight: 700;
            font-size: 0.95rem;
            color: white;
            cursor: pointer;
            transition: all 0.25s ease;
            font-family: inherit;
            letter-spacing: 0.8px;
            box-shadow: 0 4px 12px rgba(184, 134, 11, 0.35);
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #C49A1B 0%, #A67C00 100%);
            transform: translateY(-2px);
        }

        .register-link {
            text-align: center;
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid #F0E8D8;
        }

        .register-link p {
            font-size: 0.8rem;
            color: #AFA07A;
        }

        .register-link a {
            color: #C49A1B;
            font-weight: 700;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .login-footer {
            text-align: center;
            margin-top: 35px;
            padding-top: 20px;
            border-top: 1px solid #F0E8D8;
            font-size: 0.7rem;
            color: #AFA07A;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-card {
            animation: fadeInUp 0.4s ease-out;
        }

        @media (max-width: 520px) {
            .login-card {
                width: 92%;
                padding: 32px 24px;
            }
            .login-header h1 {
                font-size: 1.7rem;
            }
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-header">
        <h1>🔐 Login User</h1>
        <p>Masukan sebagai user Dreams Books</p>
    </div>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert-error">
            <span>⚠️</span> <?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert-success">
            <span>✅</span> <?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="../proses/login_proses.php">
        <div class="form-group">
            <label class="form-label">📧 Email</label>
            <input type="email" name="email" class="form-control" placeholder="Masukan Email" required>
        </div>

        <div class="form-group">
            <label class="form-label">🔒 Password</label>
            <input type="password" name="password" class="form-control" id="password" placeholder="Masukan Password" required>
        </div>

        <div class="checkbox-wrapper" style="justify-content: flex-start; gap: 15px; margin-top: -5px; margin-bottom: 0;">
            <label class="checkbox-label">
                <input type="checkbox" onclick="togglePass()"> 👁️ Lihat Password
            </label>
        </div>

        <div class="checkbox-wrapper">
            <label class="checkbox-label">
                <input type="checkbox" name="remember"> ✅ Ingat saya
            </label>
        </div>

        <button type="submit" class="btn-login">
            LOGIN ➤
        </button>

        <div class="register-link">
            <p>Belum punya akun? <a href="register.php">Daftar disini</a></p>
        </div>

        <div class="login-footer">
            © 2026 Dreams Books. Protected by 🛡️
        </div>
    </form>
</div>

<script>
function togglePass() {
    var x = document.getElementById("password");
    x.type = x.type === "password" ? "text" : "password";
}
</script>

</body>
</html>