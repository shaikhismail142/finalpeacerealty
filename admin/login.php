<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login – Peace Realty</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Admin Yellow Theme -->
    <link rel="stylesheet" href="assets/css/admin-style.css">

    <style>
        /* LOGIN PAGE ONLY */
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff8dc;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            padding: 2.5rem;
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.15);
            border-top: 6px solid #ffd700;
        }

        .login-logo {
            text-align: center;
            font-size: 1.8rem;
            font-weight: 800;
            color: #ffd700;
            margin-bottom: 0.3rem;
        }

        .login-subtitle {
            text-align: center;
            color: #6c757d;
            font-size: 0.95rem;
            margin-bottom: 2rem;
        }

        .form-control {
            height: 46px;
            border-radius: 10px;
        }

        .btn-login {
            background: #ffd700;
            color: #000;
            border: none;
            font-weight: 600;
            padding: 0.7rem;
            border-radius: 10px;
            width: 100%;
        }

        .btn-login:hover {
            background: #e6c200;
        }

        .login-footer {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.85rem;
            color: #6c757d;
        }
    </style>
</head>

<body>

<div class="login-wrapper">
    <div class="login-card">

        <div class="login-logo">Peace Realty</div>
        <div class="login-subtitle">Admin Panel Login</div>
<?php if (isset($_GET['error'])): ?>
<div class="alert alert-danger text-center mb-3">
Invalid email or password
</div>
<?php endif; ?>
        <!-- LOGIN FORM -->
        <form method="POST" action="login-process.php">

            <div class="mb-3">
                <label class="form-label fw-semibold">Email Address</label>
                <input type="email" name="email" class="form-control"
                       placeholder="admin@peacerealty.com" required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control"
                       placeholder="Enter your password" required>
            </div>

            <button type="submit" class="btn-login">
                Login
            </button>

        </form>

        <div class="login-footer">
            © <?php echo date('Y'); ?> Peace Realty<br>
            Developed by <strong>axein.in</strong>
        </div>

    </div>
</div>

</body>
</html>