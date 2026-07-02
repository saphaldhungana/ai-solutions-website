<?php
/**
 * File: includes/functions.php
 * Purpose: Shared helper functions for AI-Solutions
 */

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function formatDate(string $date, string $format = 'd M Y'): string {
    return date($format, strtotime($date));
}

function renderStars(int $rating): string {
    $html = '<div class="stars" aria-label="' . $rating . ' out of 5 stars">';
    for ($i = 1; $i <= 5; $i++) {
        $html .= $i <= $rating
            ? '<i class="fa-solid fa-star"></i>'
            : '<i class="fa-regular fa-star"></i>';
    }
    $html .= '</div>';
    return $html;
}

function getInitials(string $name): string {
    $parts = preg_split('/\s+/', trim($name));
    $initials = '';
    foreach ($parts as $part) {
        if ($part !== '') {
            $initials .= strtoupper($part[0]);
        }
    }
    return substr($initials, 0, 2);
}

function truncate(string $text, int $length = 160): string {
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    return rtrim(mb_substr($text, 0, $length)) . '…';
}

function jsonFieldDecode(?string $json, array $default = []): array {
    if (!$json) {
        return $default;
    }
    $decoded = json_decode($json, true);
    return is_array($decoded) ? $decoded : $default;
}

function activeNav(string $current, string $page): string {
    return $current === $page ? 'active' : '';
}

/**
 * Handle professional file uploads with security checks
 * @return string|null The path to the uploaded file relative to root, or null on failure
 */
function handleFileUpload(array $file, string $targetDir = 'uploads/gallery/'): ?string {
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $fileInfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $fileInfo->file($file['tmp_name']);

    if (!in_array($mimeType, $allowedTypes)) {
        return null;
    }

    if ($file['size'] > 5 * 1024 * 1024) { // 5MB limit
        return null;
    }

    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = bin2hex(random_bytes(8)) . '.' . $extension;
    $targetPath = $targetDir . $filename;

    // Ensure directory exists (absolute path for move_uploaded_file)
    $projectRoot = dirname(__DIR__);
    $absoluteDir = $projectRoot . '/' . $targetDir;
    if (!is_dir($absoluteDir)) {
        mkdir($absoluteDir, 0755, true);
    }

    if (move_uploaded_file($file['tmp_name'], $absoluteDir . $filename)) {
        return '/' . $targetDir . $filename;
    }

    return null;
}
