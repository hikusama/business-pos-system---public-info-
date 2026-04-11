-- Migration: Create password_reset_tokens table for secure password reset functionality
-- Date: 2024-11-01
-- Purpose: Store temporary password reset tokens with expiry for security

CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `reset_id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `userID` INT NOT NULL,
  `token_hash` VARCHAR(255) NOT NULL UNIQUE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `expires_at` TIMESTAMP NOT NULL,
  `used` TINYINT(1) DEFAULT 0,
  `used_at` TIMESTAMP NULL DEFAULT NULL,
  FOREIGN KEY (`userID`) REFERENCES `user` (`userID`) ON DELETE CASCADE,
  INDEX `idx_user_id` (`userID`),
  INDEX `idx_expires_at` (`expires_at`),
  INDEX `idx_used` (`used`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Create a procedure to clean up expired reset tokens periodically
DELIMITER $$
CREATE PROCEDURE IF NOT EXISTS `cleanup_expired_reset_tokens`()
BEGIN
  DELETE FROM `password_reset_tokens` 
  WHERE `expires_at` < NOW() AND `used` = 0;
END$$
DELIMITER ;
