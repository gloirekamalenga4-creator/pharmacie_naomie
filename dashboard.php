<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$page_title = 'Tableau de bord';

if (!isLoggedIn()) {
    $_SESSION['redirect_after_login'] = 'dashboard.php';
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Statistiques
global $pdo;
$stmt = $pdo->prepare("SELECT COUNT(*) as total_orders, SUM(total_amount) as total_spent FROM orders WHERE user_id = ?");
$stmt->execute([$user_id]);
$stats = $stmt->fetch();

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$user_id]);
$recent_orders = $stmt->fetchAll();

$cart_count = getCartCount();
$wishlist_count = $pdo->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = ?");
$wishlist_count->execute([$user_id]);
$wishlist_count = $wishlist_count->fetchColumn();

include 'includes/header.php';
?>

<style>
/* ============================================================
   TABLEAU DE BORD - DESIGN MODERNE AVEC FOND DYNAMIQUE
   ============================================================ */
.dashboard-wrapper {
    background: linear-gradient(145deg, #1a2a6c, #b21f1f, #fdbb2d);
    background-size: 400% 400%;
    animation: gradientShift 18s ease infinite;
    position: relative;
    overflow: hidden;
    padding: 40px 0;
    min-height: 80vh;
}

@keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.dashboard-wrapper::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: 
        radial-gradient(circle at 10% 20%, rgba(255,255,255,0.05) 0%, transparent 50%),
        radial-gradient(circle at 90% 80%, rgba(255,255,255,0.05) 0%, transparent 50%);
    z-index: 0;
}

.dashboard-wrapper::after {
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

.dashboard-container {
    position: relative;
    z-index: 1;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.dashboard-page {
    background: rgba(255, 255, 255, 0.88);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border-radius: 24px;
    padding: 30px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    border: 1px solid rgba(255,255,255,0.2);
}

.dashboard-header {
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid var(--gray-light);
}

.dashboard-header h1 {
    font-size: 28px;
    color: var(--dark);
    font-weight: 700;
}

.dashboard-header h1 i {
    color: var(--accent);
    margin-right: 10px;
}

.dashboard-header p {
    color: var(--gray);
    font-size: 16px;
    margin-top: 4px;
}

.dashboard-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: rgba(255, 255, 255, 0.6);
    padding: 20px;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
    display: flex;
    align-items: center;
    gap: 15px;
    transition: var(--transition);
    border: 1px solid rgba(255,255,255,0.3);
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.08);
    border-color: var(--primary-light);
}

.stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    color: white;
}

.stat-icon.blue { background: linear-gradient(135deg, var(--primary), var(--primary-light)); }
.stat-icon.green { background: linear-gradient(135deg, var(--secondary), var(--secondary-light)); }
.stat-icon.orange { background: linear-gradient(135deg, var(--accent), var(--accent-light)); }
.stat-icon.red { background: linear-gradient(135deg, #ff6b6b, #ee5a24); }

.stat-info h3 {
    font-size: 24px;
    font-weight: 700;
    margin: 0;
    color: var(--dark);
}

.stat-info p {
    margin: 0;
    color: var(--gray);
    font-size: 14px;
}

.dashboard-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 30px;
}

.dashboard-card {
    background: rgba(255, 255, 255, 0.6);
    border-radius: 16px;
    padding: 25px;
    border: 1px solid rgba(255,255,255,0.3);
    transition: var(--transition);
}

.dashboard-card:hover {
    box-shadow: 0 8px 30px rgba(0,0,0,0.06);
}

.dashboard-card h3 {
    font-size: 18px;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.dashboard-card h3 i {
    color: var(--primary);
}

.table-responsive {
    overflow-x: auto;
}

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

.table tbody tr:hover {
    background: rgba(0,0,0,0.02);
}

.badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 12px;
    font-weight: 600;
}

.badge-pending { background: #ffc107; color: #000; }
.badge-processing { background: #17a2b8; color: #fff; }
.badge-confirmed { background: #17a2b8; color: #fff; }
.badge-shipped { background: #007bff; color: #fff; }
.badge-delivered { background: #28a745; color: #fff; }
.badge-cancelled { background: #dc3545; color: #fff; }
.badge-refunded { background: #6c757d; color: #fff; }

.btn-sm {
    padding: 6px 12px;
    font-size: 13px;
    border-radius: 60px;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    border: none;
    padding: 8px 18px;
    border-radius: 60px;
    font-weight: 600;
    transition: var(--transition);
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
    box-shadow: 0 4px 12px rgba(74, 144, 217, 0.2);
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(74, 144, 217, 0.3);
    color: white;
}

.btn-secondary {
    background: var(--gray);
    color: white;
    border: none;
    padding: 8px 18px;
    border-radius: 60px;
    font-weight: 600;
    transition: var(--transition);
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
}

.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-2px);
    color: white;
}

.text-muted {
    color: var(--gray);
}

.quick-actions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.quick-action {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px 18px;
    border-radius: 12px;
    background: rgba(255,255,255,0.5);
    color: var(--dark);
    text-decoration: none;
    transition: var(--transition);
    border: 1px solid rgba(255,255,255,0.3);
}

.quick-action:hover {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0, 90, 140, 0.25);
}

.quick-action i {
    font-size: 20px;
    color: var(--primary);
    transition: var(--transition);
}

.quick-action:hover i {
    color: white;
}

.quick-action span {
    font-weight: 500;
}

.quick-action .logout {
    color: var(--danger);
}

.quick-action:hover .logout {
    color: white;
}

/* Responsive */
@media (max-width: 992px) {
    .dashboard-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .dashboard-wrapper {
        padding: 30px 0;
    }
    .dashboard-page {
        padding: 20px 15px;
    }
    .dashboard-header h1 {
        font-size: 24px;
    }
    .dashboard-stats {
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }
    .stat-card {
        padding: 15px;
    }
    .stat-info h3 {
        font-size: 20px;
    }
    .quick-actions {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 480px) {
    .dashboard-page {
        padding: 15px 12px;
        border-radius: 16px;
    }
    .dashboard-stats {
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
    .stat-card {
        padding: 12px;
        flex-direction: column;
        text-align: center;
    }
    .stat-icon {
        width: 40px;
        height: 40px;
        font-size: 18px;
    }
    .stat-info h3 {
        font-size: 18px;
    }
    .dashboard-card {
        padding: 18px 14px;
    }
    .table thead th,
    .table tbody td {
        padding: 8px 10px;
        font-size: 12px;
    }
    .quick-action {
        padding: 12px 14px;
    }
}
</style>

<div class="dashboard-wrapper">
    <div class="dashboard-container">
        <div class="dashboard-page">
            <div class="dashboard-header">
                <h1><i class="fas fa-user-circle"></i> Bonjour, <?= htmlspecialchars($_SESSION['user_name']) ?> !</h1>
                <p>Bienvenue sur votre espace personnel</p>
            </div>

            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-icon blue"><i class="fas fa-shopping-bag"></i></div>
                    <div class="stat-info">
                        <h3><?= $stats['total_orders'] ?? 0 ?></h3>
                        <p>Commandes</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green"><i class="fas fa-money-bill-wave"></i></div>
                    <div class="stat-info">
                        <h3><?= formatPrice($stats['total_spent'] ?? 0) ?></h3>
                        <p>Dépensé</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange"><i class="fas fa-shopping-cart"></i></div>
                    <div class="stat-info">
                        <h3><?= $cart_count ?></h3>
                        <p>Panier</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon red"><i class="fas fa-heart"></i></div>
                    <div class="stat-info">
                        <h3><?= $wishlist_count ?></h3>
                        <p>Liste de souhaits</p>
                    </div>
                </div>
            </div>

            <div class="dashboard-grid">
                <!-- Dernières commandes -->
                <div class="dashboard-card">
                    <h3><i class="fas fa-clock"></i> Dernières commandes</h3>
                    <?php if(empty($recent_orders)): ?>
                    <p class="text-muted">Aucune commande pour le moment</p>
                    <a href="products.php" class="btn btn-primary">Commander maintenant</a>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>N° commande</th>
                                    <th>Date</th>
                                    <th>Montant</th>
                                    <th>Statut</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($recent_orders as $order): ?>
                                <tr>
                                    <td><?= $order['order_number'] ?></td>
                                    <td><?= formatDateShort($order['created_at']) ?></td>
                                    <td><?= formatPrice($order['total_amount']) ?></td>
                                    <td>
                                        <?php $badge = getStatusBadge($order['status']); ?>
                                        <span class="badge badge-<?= $badge['class'] ?>"><?= $badge['label'] ?></span>
                                    </td>
                                    <td>
                                        <a href="order_detail.php?id=<?= $order['id'] ?>" class="btn btn-primary btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <a href="orders.php" class="btn btn-secondary btn-sm">Voir toutes mes commandes</a>
                    <?php endif; ?>
                </div>

                <!-- Actions rapides -->
                <div class="dashboard-card">
                    <h3><i class="fas fa-bolt"></i> Actions rapides</h3>
                    <div class="quick-actions">
                        <a href="products.php" class="quick-action">
                            <i class="fas fa-shopping-bag"></i>
                            <span>Commander</span>
                        </a>
                        <a href="profile.php" class="quick-action">
                            <i class="fas fa-user-edit"></i>
                            <span>Mon profil</span>
                        </a>
                        <a href="wishlist.php" class="quick-action">
                            <i class="fas fa-heart"></i>
                            <span>Liste de souhaits</span>
                        </a>
                        <?php if(isAdmin()): ?>
                        <a href="admin/index.php" class="quick-action">
                            <i class="fas fa-shield-alt"></i>
                            <span>Administration</span>
                        </a>
                        <?php endif; ?>
                        <a href="logout.php" class="quick-action">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Déconnexion</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>