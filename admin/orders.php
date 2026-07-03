<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    header('Location: login.php');
    exit();
}

$page_title = 'Gestion des commandes';
global $pdo;

// Filtres
$status = isset($_GET['status']) ? $_GET['status'] : '';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Requête
$sql = "SELECT o.*, u.full_name, u.email FROM orders o LEFT JOIN users u ON o.user_id = u.id";
$conditions = [];
$params = [];

if ($status) {
    $conditions[] = "o.status = ?";
    $params[] = $status;
}

if ($search) {
    $conditions[] = "(o.order_number LIKE ? OR u.full_name LIKE ? OR u.email LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($conditions) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY o.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

$cart_count = getCartCount();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des commandes - Administration</title>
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
        .btn-sm {
            padding: 6px 14px;
            font-size: 12px;
        }

        /* ============================================================
           CARD
           ============================================================ */
        .card {
            background: rgba(255, 255, 255, 0.6);
            border-radius: var(--radius);
            border: 1px solid rgba(255,255,255,0.3);
            overflow: hidden;
            transition: var(--transition);
        }
        .card:hover {
            box-shadow: var(--shadow-hover);
        }
        .card-body {
            padding: 20px;
        }
        .mb-4 { margin-bottom: 20px; }

        /* ============================================================
           SEARCH FORM
           ============================================================ */
        .search-form {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
        }
        .search-form .form-control {
            padding: 10px 16px;
            border: 2px solid var(--gray-light);
            border-radius: var(--radius);
            font-size: 14px;
            transition: var(--transition);
            background: white;
            color: var(--dark);
            font-family: inherit;
            min-width: 150px;
        }
        .search-form .form-control:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 4px rgba(0, 90, 140, 0.1);
        }
        .search-form select.form-control {
            width: auto;
            min-width: 160px;
        }
        .search-form input[type="text"].form-control {
            flex: 1;
            min-width: 200px;
        }

        /* ============================================================
           TABLE
           ============================================================ */
        .table-responsive { overflow-x: auto; }
        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        .table thead th {
            background: rgba(0,0,0,0.02);
            padding: 12px 15px;
            text-align: left;
            font-weight: 600;
            color: var(--dark);
            border-bottom: 2px solid var(--gray-light);
        }
        .table tbody td {
            padding: 12px 15px;
            border-bottom: 1px solid var(--gray-light);
            color: var(--dark);
        }
        .table tbody tr:hover { background: rgba(0,0,0,0.02); }
        .table tbody tr:last-child td { border-bottom: none; }
        .table .text-center { text-align: center; }
        .table small { color: var(--gray); font-size: 12px; }

        /* ============================================================
           BADGES
           ============================================================ */
        .badge {
            display: inline-block;
            padding: 4px 14px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .badge-pending { background: #ffc107; color: #000; }
        .badge-confirmed { background: #17a2b8; color: #fff; }
        .badge-shipped { background: #007bff; color: #fff; }
        .badge-delivered { background: #28a745; color: #fff; }
        .badge-cancelled { background: #dc3545; color: #fff; }
        .badge-refunded { background: #6c757d; color: #fff; }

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
            .search-form { flex-direction: column; align-items: stretch; }
            .search-form select.form-control { width: 100%; }
            .search-form input[type="text"].form-control { flex: none; width: 100%; }
        }

        @media (max-width: 480px) {
            .main-content { padding: 15px; }
            .admin-header h1 { font-size: 18px; }
            .card-body { padding: 15px; }
            .table thead th, .table tbody td { padding: 8px 10px; font-size: 12px; }
            .table small { font-size: 10px; }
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
                <li><a href="orders.php" class="active"><i class="fas fa-shopping-cart"></i> Commandes</a></li>
                <li><a href="users.php"><i class="fas fa-users"></i> Utilisateurs</a></li>
                <li><a href="statistics.php"><i class="fas fa-chart-line"></i> Statistiques</a></li>
                <li class="divider"></li>
                <li><a href="settings.php"><i class="fas fa-cog"></i> Paramètres</a></li>
                <li><a href="../index.php"><i class="fas fa-globe"></i> Voir le site</a></li>
                <li><a href="logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="admin-header">
                <h1><i class="fas fa-shopping-cart"></i> Gestion des commandes</h1>
            </div>

            <!-- Filtres -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" class="search-form">
                        <select name="status" class="form-control">
                            <option value="">Tous les statuts</option>
                            <option value="pending" <?= $status == 'pending' ? 'selected' : '' ?>>En attente</option>
                            <option value="confirmed" <?= $status == 'confirmed' ? 'selected' : '' ?>>Confirmée</option>
                            <option value="shipped" <?= $status == 'shipped' ? 'selected' : '' ?>>Expédiée</option>
                            <option value="delivered" <?= $status == 'delivered' ? 'selected' : '' ?>>Livrée</option>
                            <option value="cancelled" <?= $status == 'cancelled' ? 'selected' : '' ?>>Annulée</option>
                        </select>
                        
                        <input type="text" name="search" class="form-control" 
                               placeholder="Rechercher par n° commande, client, email..." 
                               value="<?= htmlspecialchars($search) ?>">
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Filtrer
                        </button>
                    </form>
                </div>
            </div>

            <!-- Liste des commandes -->
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>N° commande</th>
                                    <th>Client</th>
                                    <th>Montant</th>
                                    <th>Statut</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($orders)): ?>
                                <tr>
                                    <td colspan="6" class="text-center">
                                        <i class="fas fa-inbox" style="color: var(--gray); font-size: 24px; display: block; margin-bottom: 8px;"></i>
                                        Aucune commande trouvée
                                    </td>
                                </tr>
                                <?php else: ?>
                                <?php foreach($orders as $order): ?>
                                <tr>
                                    <td><strong><?= $order['order_number'] ?></strong></td>
                                    <td>
                                        <?= htmlspecialchars($order['full_name'] ?? 'N/A') ?><br>
                                        <small><?= htmlspecialchars($order['email'] ?? '') ?></small>
                                    </td>
                                    <td><?= formatPrice($order['total_amount']) ?></td>
                                    <td>
                                        <?php $badge = getStatusBadge($order['status']); ?>
                                        <span class="badge badge-<?= $badge['class'] ?>"><?= $badge['label'] ?></span>
                                    </td>
                                    <td><?= formatDate($order['created_at']) ?></td>
                                    <td>
                                        <a href="order_detail.php?id=<?= $order['id'] ?>" class="btn btn-primary btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

</body>
</html>