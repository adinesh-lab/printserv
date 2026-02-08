<?php
/**
 * Header Include - Navigation & HTML Structure
 * Jaiwin Offset - Digital Print Services
 */

// Determine current page for active nav highlighting
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Jaiwin Offset - Premium Digital & Offset Printing Services in Tiruppur, Tamil Nadu. High-quality bill books, voucher books, invoices, visiting cards, and more.">
    <meta name="keywords" content="printing, offset printing, digital printing, printing services, Tiruppur, bill books, vouchers, invoices">
    <meta name="author" content="Jaiwin Offset">
    
    <title><?php echo isset($page_title) ? $page_title . ' | Jaiwin Offset' : 'Jaiwin Offset - Digital & Offset Printing'; ?></title>
    
    <link rel="stylesheet" href="./assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <a href="./">
                    <span class="logo-icon">◆</span>
                    <span class="logo-text">Jaiwin Offset</span>
                </a>
            </div>

            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="./" class="nav-link <?php echo (strpos($current_page, 'index.php') !== false || $current_page === 'index.php') ? 'active' : ''; ?>">
                        Home
                    </a>
                </li>
                <li class="nav-item">
                    <a href="./about.php" class="nav-link <?php echo strpos($current_page, 'about.php') !== false ? 'active' : ''; ?>">
                        About Us
                    </a>
                </li>
                <li class="nav-item">
                    <a href="./contact.php" class="nav-link <?php echo strpos($current_page, 'contact.php') !== false ? 'active' : ''; ?>">
                        Contact
                    </a>
                </li>
            </ul>

            <div class="hamburger">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </div>
    </nav>

    <main class="main-content">
