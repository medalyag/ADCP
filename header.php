<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADCP | ONG</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/about.css">
    <link rel="stylesheet" href="assets/css/actions.css">
    <link rel="stylesheet" href="assets/css/news.css">
    <link rel="stylesheet" href="assets/css/contact.css">
    <link rel="stylesheet" href="assets/css/components.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container nav-container">
            <a href="index.php" class="logo">
                <img src="photo.jpg" alt="" style="height: 50px; width: 50px;">
                <span><span class="logo-highlight">Association Pour Le Developpement Et La Consolidation De La Paix </span></span>
            </a>
            
            <button class="menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </button>
            
            <ul class="nav-menu" id="navMenu">
                <li><a href="index.php" class="nav-link <?=  $tilte == 'accueil' ? 'active' : '' ?>">Accueil</a></li>
                <li><a href="about.php" class="nav-link <?=  $tilte == 'a propos' ? 'active' : '' ?>">Qui sommes-nous ?</a></li>
                <li><a href="actions.php" class="nav-link <?=  $tilte == 'actions' ? 'active' : '' ?>">Nos Actions</a></li>
                <li><a href="news.php" class="nav-link <?=  $tilte == 'actualite' ? 'active' : '' ?>">Actualités</a></li>
                <li><a href="contact.php" class="nav-link <?=  $tilte == 'contact' ? 'active' : '' ?>">Contact</a></li>
            </ul>
        </div>
    </nav>
