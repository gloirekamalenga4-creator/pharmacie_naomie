<?php
$cart_count = getCartCount();
$categories = getCategories();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= SITE_NAME ?> - Votre pharmacie en ligne de confiance">
    <meta name="keywords" content="pharmacie, médicaments, parapharmacie, santé, ordonnance">
    <title><?= isset($page_title) ? $page_title . ' - ' : '' ?><?= SITE_NAME ?></title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- CSS Personnalisé (avec palette professionnelle) -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">

    <!-- ============================================================
         STYLES SPÉCIFIQUES AU HEADER (PALETTE PRO)
         ============================================================ -->
    <style>
        /* Variables de la palette professionnelle */
        :root {
            --primary: #005a8c;
            --primary-dark: #003d66;
            --primary-light: #2e8bcc;
            --secondary: #00a86b;
            --secondary-light: #4cdb9c;
            --accent: #f5a623;
            --accent-light: #fce4b4;
            --danger: #dc3545;
            --success: #28a745;
            --warning: #ffc107;
            --dark: #1a2a3a;
            --light: #f4f7fa;
            --gray: #6c757d;
            --gray-light: #e2e8f0;
            --shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
            --radius: 10px;
            --transition: all 0.3s ease;
        }

        /* Header avec dégradé personnalisé */
        header {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            color: white;
            padding: 12px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
        }

        .logo a {
            color: white;
            text-decoration: none;
        }
        .logo a:hover {
            opacity: 0.9;
        }
        .logo i {
            color: var(--accent);
        }
        .logo .highlight {
            color: var(--accent);
        }

        .search-bar form {
            background: white;
            border-radius: 50px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .search-bar button {
            background: var(--primary-dark);
            color: white;
            transition: var(--transition);
        }
        .search-bar button:hover {
            background: var(--primary);
        }

        .nav-links a {
            color: white;
            transition: var(--transition);
        }
        .nav-links a:hover {
            color: var(--accent);
        }

        .btn-register {
            background: rgba(255,255,255,0.15);
            border-radius: 50px;
            padding: 6px 16px;
        }
        .btn-register:hover {
            background: rgba(255,255,255,0.25);
            color: white;
        }

        .cart-badge {
            background: var(--danger);
            color: white;
        }

        .dropdown-menu {
            background: white;
            color: var(--dark);
            box-shadow: var(--shadow-hover);
        }
        .dropdown-menu a {
            color: var(--dark);
            transition: var(--transition);
        }
        .dropdown-menu a:hover {
            background: var(--light);
            color: var(--primary);
        }
        .dropdown-menu .text-danger {
            color: var(--danger) !important;
        }
        .dropdown-menu .text-primary {
            color: var(--primary) !important;
        }

        .mobile-toggle {
            color: white;
        }

        .mobile-menu {
            background: var(--primary-dark);
        }
        .mobile-menu ul li a {
            color: white;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .mobile-menu ul li a:hover {
            color: var(--accent);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            .mobile-toggle {
                display: block;
            }
            .search-bar {
                order: 3;
                max-width: 100%;
                flex-basis: 100%;
            }
        }
        @media (min-width: 769px) {
            .mobile-toggle {
                display: none;
            }
        }
    </style>
</head>
<body>

<!-- ============================================================
    HEADER
============================================================ -->
<header>
    <div class="container">
        <div class="header-wrapper">
            <!-- Logo -->
            <div class="logo">
                <a href="index.php">
                    <i class="fas fa-hospital-user"></i>
                    <span>Pharmacie <span class="highlight">Naomie</span></span>
                </a>
            </div>

            <!-- Barre de recherche -->
            <div class="search-bar">
                <form action="search.php" method="GET">
                    <input type="text" name="q" placeholder="Rechercher un médicament, un produit..." 
                           value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">
                    <button type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>

            <!-- Navigation -->
            <nav class="nav-links">
                <a href="index.php">
                    <i class="fas fa-home"></i>
                    <span>Accueil</span>
                </a>
                <a href="products.php">
                    <i class="fas fa-box"></i>
                    <span>Produits</span>
                </a>
                
                <?php if (isLoggedIn()): ?>
                <div class="dropdown">
                    <a href="#" class="dropdown-toggle">
                        <i class="fas fa-user"></i>
                        <span><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                        <i class="fas fa-chevron-down"></i>
                    </a>
                    <div class="dropdown-menu">
                        <a href="dashboard.php">
                            <i class="fas fa-tachometer-alt"></i> Tableau de bord
                        </a>
                        <a href="profile.php">
                            <i class="fas fa-user-edit"></i> Mon profil
                        </a>
                        <a href="orders.php">
                            <i class="fas fa-shopping-bag"></i> Mes commandes
                        </a>
                        <a href="wishlist.php">
                            <i class="fas fa-heart"></i> Liste de souhaits
                        </a>
                        <?php if (isAdmin()): ?>
                        <hr>
                        <a href="admin/index.php" class="text-primary">
                            <i class="fas fa-shield-alt"></i> Administration
                        </a>
                        <?php endif; ?>
                        <hr>
                        <a href="logout.php" class="text-danger">
                            <i class="fas fa-sign-out-alt"></i> Déconnexion
                        </a>
                    </div>
                </div>
                <?php else: ?>
                <a href="login.php">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Connexion</span>
                </a>
                <a href="register.php" class="btn-register">
                    <i class="fas fa-user-plus"></i>
                    <span>Inscription</span>
                </a>
                <?php endif; ?>
                
                <a href="cart.php" class="cart-link">
                    <i class="fas fa-shopping-cart"></i>
                    <?php if ($cart_count > 0): ?>
                    <span class="cart-badge"><?= $cart_count ?></span>
                    <?php endif; ?>
                </a>
            </nav>

            <!-- Bouton mobile -->
            <button class="mobile-toggle" aria-label="Menu">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>
</header>

<!-- ============================================================
    MOBILE MENU
============================================================ -->
<div class="mobile-menu">
    <div class="container">
        <ul>
            <li><a href="index.php"><i class="fas fa-home"></i> Accueil</a></li>
            <li><a href="products.php"><i class="fas fa-box"></i> Produits</a></li>
            <?php if (isLoggedIn()): ?>
            <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="profile.php"><i class="fas fa-user-edit"></i> Mon profil</a></li>
            <li><a href="orders.php"><i class="fas fa-shopping-bag"></i> Mes commandes</a></li>
            <li><a href="wishlist.php"><i class="fas fa-heart"></i> Liste de souhaits</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
            <?php else: ?>
            <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Connexion</a></li>
            <li><a href="register.php"><i class="fas fa-user-plus"></i> Inscription</a></li>
            <?php endif; ?>
        </ul>
    </div>
</div>

<main>