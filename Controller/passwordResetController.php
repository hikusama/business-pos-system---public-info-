<?php

require_once __DIR__ . '/../connection/dbh.php';

class PasswordResetController extends Connection {
    
    const RESET_TOKEN_EXPIRY = 1800; // 30 minutes in seconds
    const RATE_LIMIT_WINDOW = 3600; // 1 hour
    const MAX_ATTEMPTS = 3; // Max 3 reset requests per hour
    
    /**
     * Request password reset by email
     * @param string $email User email address
     * @return array Result array
     */
    public function requestPasswordReset($email) {
        try {
            $pdo = $this->connect();
            
            // Validate email format
            $email = filter_var(trim($email), FILTER_VALIDATE_EMAIL);
            if (!$email) {
                return ['success' => false, 'message' => 'Invalid email address'];
            }
            
            // Check if user exists (security: don't reveal if email exists)
            $stmt = $pdo->prepare("SELECT userID FROM user WHERE email = :email LIMIT 1");
            $stmt->bindValue(':email', $email, PDO::PARAM_STR);
            $stmt->execute();
            $user = $stmt->fetch();
            
            // Rate limiting check
            $rateStmt = $pdo->prepare("
                SELECT COUNT(*) as attempts FROM password_reset_tokens 
                WHERE userID = :user_id AND created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR) AND used = 0
            ");
            
            if ($user) {
                $rateStmt->bindValue(':user_id', $user['userID'], PDO::PARAM_INT);
                $rateStmt->execute();
                $rateResult = $rateStmt->fetch();
                
                if ((int)$rateResult['attempts'] >= self::MAX_ATTEMPTS) {
                    // Too many reset requests
                    return ['success' => false, 'message' => 'Too many reset requests. Please try again later.'];
                }
            }
            
            // Generate secure token
            $token = bin2hex(random_bytes(32));
            $tokenHash = hash('sha256', $token);
            
            if ($user) {
                $userID = $user['userID'];
                
                // Store hashed token in database
                $expiry = date('Y-m-d H:i:s', time() + self::RESET_TOKEN_EXPIRY);
                
                $insertStmt = $pdo->prepare("
                    INSERT INTO password_reset_tokens (userID, token_hash, expires_at, used)
                    VALUES (:user_id, :token_hash, :expires_at, 0)
                ");
                
                $insertStmt->bindValue(':user_id', $userID, PDO::PARAM_INT);
                $insertStmt->bindValue(':token_hash', $tokenHash, PDO::PARAM_STR);
                $insertStmt->bindValue(':expires_at', $expiry, PDO::PARAM_STR);
                $insertStmt->execute();
                
                // Return token to be sent via email (in real scenario)
                return [
                    'success' => true,
                    'message' => 'Password reset link sent to your email',
                    'token' => $token, // In production, don't return token, only send via email
                    'user_id' => $userID
                ];
            }
            
            // Always return success message even if email not found (security)
            return ['success' => true, 'message' => 'If this email exists, a password reset link will be sent'];
            
        } catch (PDOException $e) {
            error_log("Password reset error: " . $e->getMessage());
            return ['success' => false, 'message' => 'An error occurred. Please try again later.'];
        }
    }
    
    /**
     * Validate reset token
     * @param int $userID
     * @param string $token
     * @return array
     */
    public function validateToken($userID, $token) {
        try {
            $pdo = $this->connect();
            
            $userID = (int)$userID;
            $tokenHash = hash('sha256', $token);
            
            $stmt = $pdo->prepare("
                SELECT reset_id, userID FROM password_reset_tokens 
                WHERE userID = :user_id AND token_hash = :token_hash 
                AND expires_at > NOW() AND used = 0 
                LIMIT 1
            ");
            
            $stmt->bindValue(':user_id', $userID, PDO::PARAM_INT);
            $stmt->bindValue(':token_hash', $tokenHash, PDO::PARAM_STR);
            $stmt->execute();
            
            $resetRecord = $stmt->fetch();
            
            if (!$resetRecord) {
                return ['success' => false, 'message' => 'Invalid or expired reset token'];
            }
            
            return ['success' => true, 'reset_id' => $resetRecord['reset_id']];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Error validating token'];
        }
    }
    
    /**
     * Reset password
     * @param int $userID
     * @param string $token
     * @param string $newPassword
     * @param string $confirmPassword
     * @return array
     */
    public function resetPassword($userID, $token, $newPassword, $confirmPassword) {
        try {
            $pdo = $this->connect();
            
            // Validate passwords
            if ($newPassword !== $confirmPassword) {
                return ['success' => false, 'message' => 'Passwords do not match'];
            }
            
            if (strlen($newPassword) < 8) {
                return ['success' => false, 'message' => 'Password must be at least 8 characters long'];
            }
            
            // Validate token
            $tokenValidation = $this->validateToken($userID, $token);
            if (!$tokenValidation['success']) {
                return $tokenValidation;
            }
            
            $resetID = $tokenValidation['reset_id'];
            
            // Hash new password
            $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 10]);
            
            // Update password and mark token as used
            $pdo->beginTransaction();
            
            try {
                $updateStmt = $pdo->prepare("UPDATE user SET password = :password WHERE userID = :user_id");
                $updateStmt->bindValue(':password', $hashedPassword, PDO::PARAM_STR);
                $updateStmt->bindValue(':user_id', (int)$userID, PDO::PARAM_INT);
                $updateStmt->execute();
                
                $tokenStmt = $pdo->prepare("
                    UPDATE password_reset_tokens 
                    SET used = 1, used_at = NOW() 
                    WHERE reset_id = :reset_id
                ");
                $tokenStmt->bindValue(':reset_id', $resetID, PDO::PARAM_INT);
                $tokenStmt->execute();
                
                $pdo->commit();
                
                return ['success' => true, 'message' => 'Password reset successfully. Please login with your new password.'];
                
            } catch (PDOException $e) {
                $pdo->rollBack();
                throw $e;
            }
            
        } catch (PDOException $e) {
            error_log("Password reset error: " . $e->getMessage());
            return ['success' => false, 'message' => 'An error occurred during password reset'];
        }
    }
}
