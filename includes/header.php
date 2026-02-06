<?php
$pageTitle = $pageTitle ?? 'Adgraph Media Private Limited';
$pageDescription = $pageDescription ?? 'Adgraph Media Private Limited is a full-service advertising agency delivering measurable growth across digital, outdoor, print, radio, and TV.';
$activePage = $activePage ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($pageDescription); ?>" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
    <nav class="navbar">
        <a class="logo" href="index.php">Adgraph Media</a>
        <button class="nav-toggle" aria-label="Toggle navigation">
            <span></span><span></span><span></span>
        </button>
        <ul class="nav-links">
            <li><a href="index.php" class="<?php echo $activePage === 'home' ? 'active' : ''; ?>">Home</a></li>
            <li><a href="about.php" class="<?php echo $activePage === 'about' ? 'active' : ''; ?>">About</a></li>
            <li><a href="services.php" class="<?php echo $activePage === 'services' ? 'active' : ''; ?>">Services</a></li>
            <li><a href="industries.php" class="<?php echo $activePage === 'industries' ? 'active' : ''; ?>">Industries</a></li>
            <li><a href="case-studies.php" class="<?php echo $activePage === 'case-studies' ? 'active' : ''; ?>">Case Studies</a></li>
            <li><a href="pricing.php" class="<?php echo $activePage === 'pricing' ? 'active' : ''; ?>">Pricing</a></li>
            <li><a href="contact.php" class="btn btn-small">Get Proposal</a></li>
        </ul>
    </nav>
</header>
<main>
