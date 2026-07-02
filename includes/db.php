<?php
/**
 * File: includes/db.php
 * Purpose: Secure PDO Database Connection + auto-migrate admin_users schema
 * Author: AI-Solutions Dev Team | Year: 2025
 */

$host    = 'localhost';
$db      = 'ai_solutions_db';
$user    = 'root';
$pass    = '';
$charset = 'utf8mb4';

$dsn     = "mysql:host={$host};dbname={$db};charset={$charset}";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    error_log("Database Connection Error: " . $e->getMessage());
    die('
        <div style="font-family:sans-serif;padding:60px 40px;text-align:center;
                    background:#F5F7FA;border:1px solid #E2E8F0;border-radius:12px;
                    max-width:560px;margin:100px auto;box-shadow:0 4px 20px rgba(0,0,0,0.08)">
            <div style="font-size:3rem;margin-bottom:16px">⚠️</div>
            <h2 style="color:#0A0F2C;font-family:sans-serif;margin-bottom:10px">Database Unavailable</h2>
            <p style="color:#4A5568;margin:0">We are experiencing technical difficulties. Please try again shortly.</p>
        </div>
    ');
}

// ── Auto-migrate: ensure admin_users has email + created_at columns ──────────
// Uses INFORMATION_SCHEMA so it only runs ALTER when the column is truly missing.
// This is fast (no table scan) and completely safe to run on every request.
try {
    // Check email column
    $chk = $pdo->prepare(
        "SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'admin_users' AND COLUMN_NAME = 'email'"
    );
    $chk->execute();
    if ((int)$chk->fetchColumn() === 0) {
        $pdo->exec("ALTER TABLE `admin_users`
                    ADD COLUMN `email` VARCHAR(150) NOT NULL DEFAULT '' AFTER `username`");
        // Set default admin email now that the column exists
        $pdo->exec("UPDATE `admin_users` SET `email` = 'admin@ai-solutions.co.uk'
                    WHERE `username` = 'admin' AND `email` = ''");
    }

    // Check created_at column
    $chk2 = $pdo->prepare(
        "SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'admin_users' AND COLUMN_NAME = 'created_at'"
    );
    $chk2->execute();
    if ((int)$chk2->fetchColumn() === 0) {
        $pdo->exec("ALTER TABLE `admin_users`
                    ADD COLUMN `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER `password_hash`");
    }

    // Ensure UNIQUE index exists on email (skip if duplicates present)
    $idxChk = $pdo->prepare(
        "SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'admin_users' AND INDEX_NAME = 'uq_admin_email'"
    );
    $idxChk->execute();
    if ((int)$idxChk->fetchColumn() === 0) {
        // Only add if no duplicate email values exist
        $dupChk = $pdo->query(
            "SELECT COUNT(*) FROM (
                SELECT email FROM admin_users GROUP BY email HAVING COUNT(*) > 1
             ) t"
        );
        if ((int)$dupChk->fetchColumn() === 0) {
            $pdo->exec("ALTER TABLE `admin_users`
                        ADD UNIQUE KEY `uq_admin_email` (`email`)");
        }
    }

    // Ensure default admin has email set
    $pdo->exec(
        "UPDATE `admin_users` SET `email` = 'admin@ai-solutions.co.uk'
         WHERE `username` = 'admin' AND (`email` = '' OR `email` IS NULL)"
    );

    // Auto-create admin_otp_tokens table if it doesn't exist
    $pdo->exec("CREATE TABLE IF NOT EXISTS `admin_otp_tokens` (
        `id`         INT(11)      NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `admin_id`   INT(11)      NOT NULL,
        `otp_hash`   VARCHAR(255) NOT NULL,
        `expires_at` DATETIME     NOT NULL,
        `used`       TINYINT(1)   NOT NULL DEFAULT 0,
        `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX `idx_admin_id` (`admin_id`),
        INDEX `idx_expires`  (`expires_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

} catch (\PDOException $migrate) {
    // Non-fatal: log and continue — don't break the page over a migration issue
    error_log("DB auto-migrate warning: " . $migrate->getMessage());
}

// ── Full schema migration and seed data ─────────────────────────────────────
require_once __DIR__ . '/migrate.php';
try {
    runDatabaseMigration($pdo);
} catch (\PDOException $schemaErr) {
    error_log("Schema migration warning: " . $schemaErr->getMessage());
}
