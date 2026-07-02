<?php
/** 
 * File: includes/header.php 
 * Purpose: Reusable page header, navigation, and user authentication state
 * Author: AI-Solutions Dev Team 
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Security headers
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: SAMEORIGIN");
?>
<!DOCTYPE html>
<html lang="en-GB">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="AI-Solutions - Innovating the future of digital employee experience in Sunderland, UK. AI-powered workflow automation and rapid prototyping.">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' | AI-Solutions' : 'AI-Solutions | Innovating the Future of Work'; ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Syne:wght@400..800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/AI Solutions/css/style.css">
</head>
<body>

    <!-- MAIN NAVBAR -->
    <header class="navbar">
        <div class="container nav-container">
            <a href="index.php" class="logo">
                <img src="/AI Solutions/images/logo.svg" alt="" class="logo-svg" width="38" height="38">
                <span class="logo-text"><span class="logo-ai">AI</span>-Solutions</span>
            </a>
            
            <nav class="nav-links">
                <div class="main-menu">
                    <a href="index.php" class="nav-link <?php echo ($currentPage == 'home') ? 'active' : ''; ?>">Home</a>
                    <a href="solutions.php" class="nav-link <?php echo ($currentPage == 'solutions') ? 'active' : ''; ?>">Software Solutions</a>
                    <a href="past-solutions.php" class="nav-link <?php echo ($currentPage == 'past-solutions') ? 'active' : ''; ?>">Past Solutions</a>
                    <a href="feedback.php" class="nav-link <?php echo ($currentPage == 'feedback') ? 'active' : ''; ?>">Customer Feedback</a>
                    <a href="articles.php" class="nav-link <?php echo ($currentPage == 'articles') ? 'active' : ''; ?>">Articles</a>
                    <a href="events.php" class="nav-link <?php echo ($currentPage == 'events') ? 'active' : ''; ?>">Events & Gallery</a>
                    <a href="contact.php" class="nav-link <?php echo ($currentPage == 'contact') ? 'active' : ''; ?>">Contact Us</a>
                </div>
            </nav>
            
            <div class="nav-toggle" id="navToggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </header>

    <main>
