<?php
// Secure session initialization
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../Connection/dbh.php';
require_once '../Model/classModel.php';
require_once '../Controller/Logincontroller.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['submit'])) {
        $username = htmlspecialchars(strip_tags($_POST['username'] ?? ''));
        $password = htmlspecialchars(strip_tags($_POST['password'] ?? ''));

        if (empty($username) || empty($password)) {
            $error = 'Please provide both username and password.';
        } else {
            $login = new Logincontroller($username, $password);
            $role = $login->loginUser();

            if ($role === "Admin") {
                header("Location: /pannel/overview.php");
                exit();
            } else if ($role === "Employee") {
                header("Location: /pannel/cashier.php");
                exit();
            } else {
                $error = 'Invalid username or password.';
            }
        }
    }
}

// Check if already logged in
if (isset($_SESSION['userID']) && isset($_SESSION['userRole'])) {
    if ($_SESSION['userRole'] === 'Admin') {
        header("Location: /pannel/overview.php");
    } else if ($_SESSION['userRole'] === 'Employee') {
        header("Location: /pannel/cashier.php");
    }
    exit();
}

if (isset($_GET['error'])) {
    $error = htmlspecialchars($_GET['error']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Chef Jose POS System - Employee Login">
    <meta name="robots" content="noindex, nofollow">
    <title>Chef Jose - Employee Login</title>
    <link rel="stylesheet" href="resources/fontawesome-free-5.15.4-web/css/all.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', sans-serif;
            background: linear-gradient(135deg, #0f0f0f 0%, #1a1a1a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 420px;
        }

        .login-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-header {
            background: linear-gradient(135deg, #2c2c2c 0%, #1a1a1a 100%);
            padding: 40px 30px;
            text-align: center;
            color: white;
        }

        .login-logo {
            width: 70px;
            height: 70px;
            margin: 0 auto 20px;
            background: white;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
        }

        .login-header h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .login-header p {
            font-size: 14px;
            opacity: 0.8;
            font-weight: 400;
        }

        .login-content {
            padding: 40px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #333;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #fafafa;
        }

        .form-group input:focus {
            outline: none;
            border-color: #2c2c2c;
            background: white;
            box-shadow: 0 0 0 4px rgba(44, 44, 44, 0.1);
        }

        .form-group input::placeholder {
            color: #999;
        }

        .error-message {
            background: #fee;
            border: 1px solid #fcc;
            color: #c33;
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 24px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .error-message i {
            flex-shrink: 0;
        }

        .form-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            font-size: 14px;
        }

        .form-footer a {
            color: #2c2c2c;
            text-decoration: none;
            font-weight: 500;
            transition: opacity 0.2s;
        }

        .form-footer a:hover {
            opacity: 0.7;
        }

        .login-button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #2c2c2c 0%, #1a1a1a 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(44, 44, 44, 0.3);
        }

        .login-button:active {
            transform: translateY(0);
        }

        .login-footer {
            text-align: center;
            padding: 30px;
            background: #fafafa;
            border-top: 1px solid #e0e0e0;
        }

        .login-footer p {
            color: #666;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .login-footer a {
            color: #2c2c2c;
            text-decoration: none;
            font-weight: 600;
            transition: opacity 0.2s;
        }

        .login-footer a:hover {
            opacity: 0.7;
        }

        @media (max-width: 480px) {
            .login-container {
                border-radius: 0;
            }

            .login-header {
                padding: 30px 20px;
            }

            .login-header h1 {
                font-size: 24px;
            }

            .login-content {
                padding: 30px 20px;
            }

            .login-footer {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-container">
            <div class="login-header">
                <div class="login-logo">
                    <img src="image/logo.png" alt="Chef Jose" style="width: 100%; height: 100%; object-fit: contain;">
                </div>
                <h1>Chef Jose POS</h1>
                <p>Employee Portal</p>
            </div>

            <div class="login-content">
                <?php if (!empty($error)): ?>
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="login.php" novalidate>
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" placeholder="Enter your username" required autofocus>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    </div>

                    <div class="form-footer">
                        <label style="display: flex; align-items: center; gap: 8px; font-weight: 400; cursor: pointer;">
                            <input type="checkbox" name="remember" style="width: auto; border: none; cursor: pointer;">
                            Remember me
                        </label>
                        <a href="forgot-password.php">Forgot password?</a>
                    </div>

                    <button type="submit" name="submit" class="login-button">Sign In</button>
                </form>
            </div>

            <div class="login-footer">
                <p>Need help? Contact your administrator</p>
                <a href="index.php">← Back to Home</a>
            </div>
        </div>
    </div>
</body>
</html>
