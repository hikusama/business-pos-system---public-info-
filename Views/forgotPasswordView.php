<?php
// Forgot Password Page
require_once '../function.php';
require_once '../Controller/passwordResetController.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['request_reset'])) {
        $email = htmlspecialchars(strip_tags($_POST['email']));
        
        if (empty($email)) {
            $message = 'Please enter your email address';
            $messageType = 'error';
        } else {
            $resetController = new PasswordResetController();
            $result = $resetController->requestPasswordReset($email);
            
            if ($result['success']) {
                $message = $result['message'];
                $messageType = 'success';
                
                // In production, send email with token
                // For now, we show the token for testing (REMOVE IN PRODUCTION)
                if (isset($result['token'])) {
                    $message .= '<br><br><small style="color: #666;">Test Token: ' . htmlspecialchars($result['token']) . '</small>';
                }
            } else {
                $message = $result['message'];
                $messageType = 'error';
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
    <meta name="description" content="Reset your Chef Jose password">
    <meta name="robots" content="noindex, nofollow">
    
    <title>Forgot Password - Chef Jose</title>
    <link rel="stylesheet" href="../resources/login.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../resources/fontawesome-free-5.15.4-web/css/all.css?v=<?php echo time(); ?>">
    <style>
        .forgot-password-container {
            max-width: 400px;
            margin: 100px auto;
            padding: 40px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .forgot-password-container h1 {
            text-align: center;
            margin-bottom: 10px;
            color: #333;
        }
        .forgot-password-container p {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        .form-group input:focus {
            outline: none;
            border-color: #8B4513;
            box-shadow: 0 0 5px rgba(139, 69, 19, 0.3);
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #8B4513;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #6b3410;
        }
        .message {
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
            text-align: center;
        }
        .message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .back-to-login {
            text-align: center;
            margin-top: 20px;
        }
        .back-to-login a {
            color: #8B4513;
            text-decoration: none;
            font-size: 14px;
        }
        .back-to-login a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="forgot-password-container">
        <h1>Reset Password</h1>
        <p>Enter your email address and we'll send you a password reset link</p>
        
        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <input 
                    type="email" 
                    name="email" 
                    placeholder="your@email.com" 
                    required
                    autocomplete="off"
                >
            </div>
            <button type="submit" name="request_reset">Send Reset Link</button>
        </form>
        
        <div class="back-to-login">
            <p>Remember your password? <a href="../index.php">Back to Login</a></p>
        </div>
    </div>
</body>
</html>
