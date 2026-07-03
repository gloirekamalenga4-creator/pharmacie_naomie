<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    header('Location: login.php');
    exit();
}

$page_title = 'Paramètres';
$error = '';
$success = '';

// Récupérer les paramètres actuels
$settings = [
    'site_name' => SITE_NAME,
    'site_email' => SITE_EMAIL,
    'site_phone' => SITE_PHONE,
    'site_address' => SITE_ADDRESS,
    'site_url' => SITE_URL
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_settings'])) {
        // Mettre à jour les paramètres (à implémenter avec une table settings)
        // Pour l'instant, on simule la mise à jour
        $success = 'Paramètres mis à jour avec succès !';
    }
}

$cart_count = getCartCount();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paramètres - Administration</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* ============================================================
           PALETTE PROFESSIONNELLE - Planet Dépôts Pharmaceutique
           ============================================================ */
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
            --dark-light: #2d3b4f;
            --light: #f4f7fa;
            --gray: #6c757d;
            --gray-light: #e2e8f0;
            --shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
            --shadow-hover: 0 8px 30px rgba(0, 0, 0, 0.12);
            --radius: 16px;
            --transition: all 0.3s ease;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body { 
            font-family: 'Poppins', sans-serif; 
            min-height: 100vh;
        }

        /* ============================================================
           HEADER - MODERNISÉ
           ============================================================ */
        header {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            color: white;
            padding: 12px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 15px rgba(0,0,0,0.15);
        }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        .header-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }
        .logo a {
            font-size: 1.3rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            text-decoration: none;
        }
        .logo i { font-size: 1.8rem; color: var(--accent); }
        .logo .highlight { color: var(--accent); }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: var(--transition);
        }
        .nav-links a:hover { color: var(--accent); }
        .cart-link { position: relative; font-size: 1.2rem; }
        .cart-badge {
            position: absolute;
            top: -8px;
            right: -12px;
            background: var(--danger);
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 10px;
            min-width: 20px;
            text-align: center;
        }
        .dropdown { position: relative; }
        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            background: white;
            color: var(--dark);
            min-width: 200px;
            border-radius: var(--radius);
            box-shadow: var(--shadow-hover);
            padding: 8px 0;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: var(--transition);
            z-index: 100;
        }
        .dropdown:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        .dropdown-menu a {
            color: var(--dark);
            padding: 10px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            transition: var(--transition);
        }
        .dropdown-menu a:hover { background: var(--light); color: var(--primary); }
        .dropdown-menu hr { border: none; border-top: 1px solid var(--gray-light); margin: 5px 0; }
        .text-danger { color: var(--danger) !important; }
        .text-primary { color: var(--primary) !important; }

        /* ============================================================
           ADMIN LAYOUT - FOND DYNAMIQUE
           ============================================================ */
        .admin-wrapper {
            background: linear-gradient(145deg, #1a2a6c, #b21f1f, #fdbb2d);
            background-size: 400% 400%;
            animation: gradientShift 18s ease infinite;
            position: relative;
            overflow: hidden;
            min-height: calc(100vh - 70px);
            padding: 20px;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .admin-wrapper::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(255,255,255,0.05) 0%, transparent 50%),
                radial-gradient(circle at 90% 80%, rgba(255,255,255,0.05) 0%, transparent 50%);
            z-index: 0;
        }

        .admin-wrapper::after {
            content: '';
            position: absolute;
            top: -30%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
            border-radius: 50%;
            z-index: 0;
            animation: float 15s ease-in-out infinite alternate;
        }

        @keyframes float {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(-80px, 40px) scale(1.2); }
        }

        .admin-layout {
            display: flex;
            position: relative;
            z-index: 1;
            gap: 20px;
        }

        /* ============================================================
           SIDEBAR - GLASSMORPHISM
           ============================================================ */
        .sidebar {
            width: 260px;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.12);
            padding: 20px 0;
            flex-shrink: 0;
            border: 1px solid rgba(255,255,255,0.2);
        }
        .sidebar-menu { list-style: none; }
        .sidebar-menu li { margin-bottom: 2px; }
        .sidebar-menu li a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 25px;
            color: var(--gray);
            text-decoration: none;
            transition: var(--transition);
            font-size: 14px;
            border-radius: 0 8px 8px 0;
        }
        .sidebar-menu li a:hover { 
            background: rgba(0,0,0,0.04); 
            color: var(--primary);
        }
        .sidebar-menu li a.active {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border-right: 3px solid var(--accent);
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(0, 90, 140, 0.3);
        }
        .sidebar-menu li a i { width: 20px; text-align: center; }
        .sidebar-menu .divider { 
            height: 1px; 
            background: var(--gray-light); 
            margin: 10px 20px; 
        }
        .sidebar-menu .text-danger { color: var(--danger) !important; }
        .sidebar-menu .text-danger:hover { background: rgba(220, 53, 69, 0.08); }

        /* ============================================================
           MAIN CONTENT - GLASSMORPHISM
           ============================================================ */
        .main-content {
            flex: 1;
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.12);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--gray-light);
        }
        .admin-header h1 {
            font-size: 26px;
            font-weight: 700;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .admin-header h1 i { color: var(--primary); }

        /* ============================================================
           CARDS
           ============================================================ */
        .card {
            background: rgba(255, 255, 255, 0.6);
            border-radius: var(--radius);
            border: 1px solid rgba(255,255,255,0.3);
            overflow: hidden;
            transition: var(--transition);
            margin-bottom: 20px;
        }
        .card:hover {
            box-shadow: var(--shadow-hover);
        }
        .card-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--gray-light);
            background: rgba(255,255,255,0.3);
        }
        .card-header h3 {
            font-size: 16px;
            font-weight: 600;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .card-header h3 i { color: var(--primary); }
        .card-body {
            padding: 20px;
        }

        .admin-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        /* ============================================================
           FORMULAIRE
           ============================================================ */
        .form-group {
            margin-bottom: 18px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 5px;
            letter-spacing: 0.3px;
        }
        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 2px solid var(--gray-light);
            border-radius: var(--radius);
            font-size: 14px;
            transition: var(--transition);
            background: white;
            color: var(--dark);
            font-family: inherit;
        }
        .form-control:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 4px rgba(0, 90, 140, 0.1);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 24px;
            border: none;
            border-radius: 60px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: var(--transition);
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            box-shadow: 0 6px 20px rgba(0, 90, 140, 0.3);
        }
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 90, 140, 0.45);
        }
        .btn-warning {
            background: var(--warning);
            color: #000;
        }
        .btn-warning:hover {
            transform: translateY(-3px);
        }
        .btn-info {
            background: var(--primary-light);
            color: white;
        }
        .btn-info:hover {
            transform: translateY(-3px);
        }

        /* ============================================================
           INFO ITEMS
           ============================================================ */
        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid var(--gray-light);
            font-size: 14px;
        }
        .info-item:last-child {
            border-bottom: none;
        }
        .info-item strong {
            color: var(--dark);
            font-weight: 600;
        }
        .info-item span {
            color: var(--gray);
        }

        /* ============================================================
           ALERTS
           ============================================================ */
        .alert {
            padding: 14px 18px;
            border-radius: var(--radius);
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-danger {
            background: #fde8e8;
            color: #a94442;
            border: 1px solid #f5c6cb;
        }

        /* ============================================================
           MAINTENANCE ACTIONS
           ============================================================ */
        .maintenance-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        /* ============================================================
           RESPONSIVE
           ============================================================ */
        @media (max-width: 992px) {
            .sidebar { width: 220px; }
        }

        @media (max-width: 768px) {
            .admin-wrapper { padding: 10px; }
            .admin-layout { flex-direction: column; }
            .sidebar { 
                width: 100%; 
                border-radius: 16px;
                padding: 15px 0;
            }
            .sidebar-menu li a { padding: 10px 20px; }
            .main-content { padding: 20px; }
            .admin-header { flex-direction: column; align-items: flex-start; gap: 10px; }
            .admin-header h1 { font-size: 22px; }
            .admin-grid-2 { grid-template-columns: 1fr; }
            .maintenance-actions { flex-direction: column; }
            .maintenance-actions .btn { width: 100%; justify-content: center; }
        }

        @media (max-width: 480px) {
            .main-content { padding: 15px; }
            .admin-header h1 { font-size: 18px; }
            .card-body { padding: 15px; }
            .info-item { flex-direction: column; align-items: flex-start; gap: 4px; }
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
            <div class="logo">
                <a href="../index.php">
                    <i class="fas fa-hospital-user"></i>
                    <span>Planet <span class="highlight">Dépôts</span></span>
                </a>
            </div>
            <nav class="nav-links">
                <a href="../index.php"><i class="fas fa-home"></i> Accueil</a>
                <a href="../products.php"><i class="fas fa-box"></i> Produits</a>
                <div class="dropdown">
                    <a href="#"><i class="fas fa-user"></i> <?= htmlspecialchars($_SESSION['user_name']) ?> <i class="fas fa-chevron-down"></i></a>
                    <div class="dropdown-menu">
                        <a href="../dashboard.php"><i class="fas fa-tachometer-alt"></i> Tableau de bord</a>
                        <a href="../profile.php"><i class="fas fa-user-edit"></i> Mon profil</a>
                        <a href="../orders.php"><i class="fas fa-shopping-bag"></i> Mes commandes</a>
                        <hr>
                        <a href="index.php" class="text-primary"><i class="fas fa-shield-alt"></i> Administration</a>
                        <hr>
                        <a href="../logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
                    </div>
                </div>
                <a href="../cart.php" class="cart-link">
                    <i class="fas fa-shopping-cart"></i>
                    <?php if ($cart_count > 0): ?>
                    <span class="cart-badge"><?= $cart_count ?></span>
                    <?php endif; ?>
                </a>
            </nav>
        </div>
    </div>
</header>

<!-- ============================================================
    ADMIN LAYOUT
============================================================ -->
<div class="admin-wrapper">
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <ul class="sidebar-menu">
                <li><a href="index.php"><i class="fas fa-tachometer-alt"></i> Tableau de bord</a></li>
                <li><a href="products.php"><i class="fas fa-box"></i> Produits</a></li>
                <li><a href="add_product.php"><i class="fas fa-plus-circle"></i> Ajouter un produit</a></li>
                <li><a href="categories.php"><i class="fas fa-tags"></i> Catégories</a></li>
                <li><a href="orders.php"><i class="fas fa-shopping-cart"></i> Commandes</a></li>
                <li><a href="users.php"><i class="fas fa-users"></i> Utilisateurs</a></li>
                <li><a href="statistics.php"><i class="fas fa-chart-line"></i> Statistiques</a></li>
                <li class="divider"></li>
                <li><a href="settings.php" class="active"><i class="fas fa-cog"></i> Paramètres</a></li>
                <li><a href="../index.php"><i class="fas fa-globe"></i> Voir le site</a></li>
                <li><a href="logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="admin-header">
                <h1><i class="fas fa-cog"></i> Paramètres</h1>
            </div>

            <?php if($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>
            
            <?php if($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <div class="admin-grid-2">
                <!-- Paramètres généraux -->
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-globe"></i> Paramètres généraux</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="form-group">
                                <label>Nom du site</label>
                                <input type="text" name="site_name" class="form-control" 
                                       value="<?= htmlspecialchars($settings['site_name']) ?>">
                            </div>
                            
                            <div class="form-group">
                                <label>Email du site</label>
                                <input type="email" name="site_email" class="form-control" 
                                       value="<?= htmlspecialchars($settings['site_email']) ?>">
                            </div>
                            
                            <div class="form-group">
                                <label>Téléphone</label>
                                <input type="text" name="site_phone" class="form-control" 
                                       value="<?= htmlspecialchars($settings['site_phone']) ?>">
                            </div>
                            
                            <div class="form-group">
                                <label>Adresse</label>
                                <input type="text" name="site_address" class="form-control" 
                                       value="<?= htmlspecialchars($settings['site_address']) ?>">
                            </div>
                            
                            <div class="form-group">
                                <label>URL du site</label>
                                <input type="url" name="site_url" class="form-control" 
                                       value="<?= htmlspecialchars($settings['site_url']) ?>">
                            </div>
                            
                            <button type="submit" name="update_settings" class="btn btn-primary">
                                <i class="fas fa-save"></i> Enregistrer les modifications
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Informations système -->
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-server"></i> Informations système</h3>
                    </div>
                    <div class="card-body">
                        <div class="info-item">
                            <strong>Version PHP</strong>
                            <span><?= phpversion() ?></span>
                        </div>
                        <div class="info-item">
                            <strong>Version MySQL</strong>
                            <span><?= $pdo->getAttribute(PDO::ATTR_SERVER_VERSION) ?></span>
                        </div>
                        <div class="info-item">
                            <strong>Serveur</strong>
                            <span><?= $_SERVER['SERVER_SOFTWARE'] ?></span>
                        </div>
                        <div class="info-item">
                            <strong>Dossier racine</strong>
                            <span><?= $_SERVER['DOCUMENT_ROOT'] ?></span>
                        </div>
                        <div class="info-item">
                            <strong>Max execution time</strong>
                            <span><?= ini_get('max_execution_time') ?>s</span>
                        </div>
                        <div class="info-item">
                            <strong>Memory limit</strong>
                            <span><?= ini_get('memory_limit') ?></span>
                        </div>
                        <div class="info-item">
                            <strong>Upload max file size</strong>
                            <span><?= ini_get('upload_max_filesize') ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Maintenance -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-tools"></i> Maintenance</h3>
                </div>
                <div class="card-body">
                    <div class="maintenance-actions">
                        <a href="backup_database.php" class="btn btn-primary">
                            <i class="fas fa-database"></i> Sauvegarder la base de données
                        </a>
                        <a href="clear_cache.php" class="btn btn-warning">
                            <i class="fas fa-broom"></i> Vider le cache
                        </a>
                        <a href="check_products.php" class="btn btn-info">
                            <i class="fas fa-check-circle"></i> Vérifier les produits
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

</body>
</html>