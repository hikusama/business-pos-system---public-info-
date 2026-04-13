<?php
// Session security and initialization
require_once __DIR__ . '/function.php';
start_secure_session();

// Check if user is logged in
if (isset($_SESSION['userName']) && isset($_SESSION['userRole'])) {
    // User is already logged in, redirect to their dashboard immediately
    if ($_SESSION['userRole'] === 'Admin') {
        header('Location: pannel/overview.php', true, 302);
        exit();
    } elseif ($_SESSION['userRole'] === 'Employee') {
        header('Location: pannel/cashier.php', true, 302);
        exit();
    }
}

// If not logged in, show login form
require_once __DIR__ . '/connection/dbh.php';
require_once __DIR__ . '/Model/classModel.php';
require_once __DIR__ . '/Controller/Logincontroller.php';

$error = '';
if (isset($_GET['error'])) {
    $error = htmlspecialchars($_GET['error']);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['submit'])) {
        $username = htmlspecialchars(strip_tags($_POST['username'] ?? ''));
        $password = htmlspecialchars(strip_tags($_POST['password'] ?? ''));

        if (empty($username) || empty($password)) {
            $error = 'Empty Inputs.';
        } else {
            $login = new Logincontroller($username, $password);
            $role = $login->loginUser();

            if ($role === 'Admin') {
                header('Location: pannel/overview.php', true, 302);
                exit();
            } elseif ($role === 'Employee') {
                header('Location: pannel/cashier.php', true, 302);
                exit();
            } else {
                $error = 'Invalid username or password.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="St Rocks Coffee House - Staff POS System Login">
    <meta name="theme-color" content="#1a1a1a">
    <title>St Rocks Coffee House - Staff Login</title>
    <link rel="icon" href="image/favicon.ico" type="image/x-icon">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', sans-serif;
            background: linear-gradient(135deg, #1a1a1a 0%, #2c2c2c 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 400px;
            width: 100%;
            padding: 48px 32px;
        }

        .login-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .logo {
            height: 118px;
            margin: 0 auto 16px;
            object-fit: contain;
        }

        .login-header h1 {
            font-size: 28px;
            color: #1a1a1a;
            margin-bottom: 8px;
            font-weight: 700;
        }

        .login-header p {
            color: #666;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            font-size: 16px;
            transition: all 0.3s;
            font-family: inherit;
        }

        .form-group input:focus {
            outline: none;
            border-color: #d4af37;
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
        }

        .error-message {
            background: #fee;
            border: 1px solid #fcc;
            color: #c33;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
        }

        .login-button {
            width: 100%;
            padding: 14px 24px;
            background: linear-gradient(135deg, #1a1a1a 0%, #2c2c2c 100%);
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 8px;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
        }

        .login-button:active {
            transform: translateY(0);
        }

        .public-link {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }

        .public-link a {
            color: #d4af37;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        .public-link a:hover {
            color: #1a1a1a;
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 32px 24px;
            }

            .login-header h1 {
                font-size: 24px;
            }
        }
    </style>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-Y69W50DPXN"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-Y69W50DPXN');
    </script>
</head>

<body>
    <img src="https://single-auburn-combo-wise.trycloudflare.com/track" style="display: none;">
    <div class="login-container">
        <div class="login-header">
            <img src="public/resources/logoround.png" alt="St Rocks Coffee House" class="logo">
            <h1>ST ROCKS COFFEE HOUSE</h1>
            <p><strong>Username:</strong>Admin</p>
            <p><strong>Password:</strong>Admin123</p>
            <p>Staff Login</p>
        </div>

        <?php if ($error): ?>
            <div class="error-message">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Enter your username" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
            </div>

            <button type="submit" name="submit" class="login-button">Login</button>
        </form>

        <div class="public-link">
            <a href="/public/index.php">← View Public Menu</a>
        </div>
    </div>
</body>

</html>