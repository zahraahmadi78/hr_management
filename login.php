<?php
session_start();

// Check if user is already logged in
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: dashboard.php');
    exit();
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Check if email matches the required email
    if ($email === 'zahra.ahmadi221378@gmail.com' && $password === 'admin123') {
        $_SESSION['logged_in'] = true;
        $_SESSION['user_email'] = $email;
        header('Location: dashboard.php');
        exit();
    } else {
        $error_message = 'Invalid email or password. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - HR Management System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dark-mode.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 40px;
            width: 100%;
            max-width: 400px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header h1 {
            color: #333;
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .login-header p {
            color: #666;
            font-size: 14px;
            margin: 0;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: 500;
            color: #333;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-control {
            border: 2px solid #e1e5e9;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: #fff;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
            background: #fff;
        }

        .input-group-text {
            background: #f8f9fa;
            border: 2px solid #e1e5e9;
            border-right: none;
            border-radius: 12px 0 0 12px;
            color: #6c757d;
        }

        .input-group .form-control {
            border-left: none;
            border-radius: 0 12px 12px 0;
        }

        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            font-size: 16px;
            color: white;
            width: 100%;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
            color: white;
        }

        .alert {
            border-radius: 12px;
            border: none;
            font-size: 14px;
        }

        .alert-danger {
            background: #fee;
            color: #c53030;
        }

        .login-footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e1e5e9;
        }

        .login-footer p {
            color: #666;
            font-size: 12px;
            margin: 0;
        }

        /* Dark mode styles */
        [data-theme="dark"] .login-container {
            background: rgba(30, 41, 59, 0.95);
            border-color: rgba(51, 65, 85, 0.2);
        }

        [data-theme="dark"] .login-header h1 {
            color: #f1f5f9;
        }

        [data-theme="dark"] .login-header p {
            color: #cbd5e1;
        }

        [data-theme="dark"] .form-label {
            color: #f1f5f9;
        }

        [data-theme="dark"] .form-control {
            background: #334155;
            border-color: #475569;
            color: #f1f5f9;
        }

        [data-theme="dark"] .form-control:focus {
            background: #334155;
            border-color: #667eea;
            color: #f1f5f9;
        }

        [data-theme="dark"] .input-group-text {
            background: #475569;
            border-color: #475569;
            color: #cbd5e1;
        }

        [data-theme="dark"] .login-footer {
            border-top-color: #475569;
        }

        [data-theme="dark"] .login-footer p {
            color: #cbd5e1;
        }

        /* Theme toggle for login page */
        .theme-toggle-container {
            position: absolute;
            top: 20px;
            right: 20px;
        }

        .theme-toggle {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 12px;
            transition: all 0.3s ease;
        }

        [data-theme="dark"] .theme-toggle {
            background: rgba(30, 41, 59, 0.9);
            border-color: rgba(51, 65, 85, 0.2);
            color: #f1f5f9;
        }
    </style>
</head>
<body>
    <!-- Theme Toggle Buttons -->
    <div class="theme-toggle-container">
        <button class="btn btn-light btn-sm theme-toggle" id="lightBtn">
            <i class="fa-solid fa-sun"></i> Light
        </button>
        <button class="btn btn-dark btn-sm theme-toggle" id="darkBtn">
            <i class="fa-solid fa-moon"></i> Dark
        </button>
    </div>

    <div class="login-container">
        <div class="login-header">
            <h1><i class="fa-solid fa-users me-2"></i>HR Management</h1>
            <p>Sign in to access your dashboard</p>
        </div>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger" role="alert">
                <i class="fa-solid fa-exclamation-triangle me-2"></i>
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fa-solid fa-envelope"></i>
                    </span>
                    <input type="email" class="form-control" id="email" name="email" 
                           placeholder="Enter your email" required 
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password" class="form-control" id="password" name="password" 
                           placeholder="Enter your password" required>
                </div>
            </div>

            <button type="submit" class="btn btn-login">
                <i class="fa-solid fa-sign-in-alt me-2"></i>
                Sign In
            </button>
        </form>

        <div class="login-footer">
            <p>Demo Credentials: zahra.ahmadi221378@gmail.com / admin123</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/theme-manager.js"></script>
</body>
</html> 