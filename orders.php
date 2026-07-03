<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$page_title = 'Mes commandes';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$orders = getOrders($_SESSION['user_id']);

include 'includes/header.php';
?>

<style>
/* ============================================================
   PAGE MES COMMANDES - DESIGN MODERNE AVEC FOND DYNAMIQUE
   ============================================================ */
.orders-wrapper {
    background: linear-gradient(145deg, #1a2a6c, #b21f1f, #fdbb2d);
    background-size: 400% 400%;
    animation: gradientShift 18s ease infinite;
    position: relative;
    overflow: hidden;
    padding: 40px 0;
    min-height: 70vh;
}

@keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.orders-wrapper::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: 
        radial-gradient(circle at 10% 20%, rgba(255,255,255,0.05) 0%, transparent 50%),
        radial-gradient(circle at 90% 80%, rgba(255,255,255,0.05) 0%, transparent 50%);
    z-index: 0;
}

.orders-wrapper::after {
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

.orders-container {
    position: relative;
    z-index: 1;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.orders-page h1 {
    font-size: 32px;
    font-weight: 700;
    color: white;
    margin-bottom: 30px;
    text-shadow: 0 4px 20px rgba(0,0,0,0.3);
    display: flex;
    align-items: center;
    gap: 12px;
}

.orders-page h1 i {
    color: var(--accent);
}

.orders-content {
    background: rgba(255, 255, 255, 0.88);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border-radius: 24px;
    padding: 30px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    border: 1px solid rgba(255,255,255,0.2);
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-state i {
    font-size: 64px;
    color: var(--gray-light);
    margin-bottom: 20px;
}

.empty-state h3 {
    font-size: 24px;
    color: var(--dark);
    margin-bottom: 10px;
}

.empty-state p {
    color: var(--gray);
    margin-bottom: 30px;
}

.btn-lg {
    padding: 14px 32px;
    font-size: 1.1rem;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    border: none;
    border-radius: 60px;
    padding: 12px 28px;
    font-weight: 600;
    transition: var(--transition);
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    box-shadow: 0 6px 20px rgba(74, 144, 217, 0.3);
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(74, 144, 217, 0.45);
    color: white;
}

.orders-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.order-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
    transition: var(--transition);
    border: 1px solid var(--gray-light);
}

.order-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 40px rgba(0,0,0,0.10);
    border-color: var(--primary-light);
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 22px;
    background: var(--light);
    border-bottom: 1px solid var(--gray-light);
    flex-wrap: wrap;
    gap: 10px;
}

.order-header-left {
    display: flex;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}

.order-number {
    font-weight: 700;
    color: var(--dark);
    font-size: 16px;
}

.order-number i {
    color: var(--primary);
    margin-right: 6px;
}

.order-date {
    color: var(--gray);
    font-size: 13px;
}

.order-date i {
    margin-right: 4px;
}

.badge {
    display: inline-block;
    padding: 5px 16px;
    border-radius: 50px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.badge-pending { background: #ffc107; color: #000; }
.badge-processing { background: #17a2b8; color: #fff; }
.badge-confirmed { background: #17a2b8; color: #fff; }
.badge-shipped { background: #007bff; color: #fff; }
.badge-delivered { background: #28a745; color: #fff; }
.badge-cancelled { background: #dc3545; color: #fff; }
.badge-refunded { background: #6c757d; color: #fff; }

.order-body {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 22px;
    flex-wrap: wrap;
    gap: 12px;
}

.order-body-left {
    display: flex;
    align-items: center;
    gap: 25px;
    flex-wrap: wrap;
}

.order-total {
    font-size: 16px;
}

.order-total span {
    color: var(--gray);
}

.order-total strong {
    color: var(--primary);
    font-size: 18px;
}

.order-payment {
    color: var(--gray);
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.order-payment i {
    color: var(--primary-light);
}

.order-items-count {
    color: var(--gray);
    font-size: 14px;
}

.order-items-count i {
    color: var(--primary-light);
    margin-right: 4px;
}

.order-footer {
    padding: 14px 22px;
    border-top: 1px solid var(--gray-light);
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    background: var(--light);
}

.btn-sm {
    padding: 6px 16px;
    font-size: 0.8rem;
    border-radius: 60px;
}

.btn-success {
    background: var(--success);
    color: white;
    border: none;
    padding: 6px 16px;
    border-radius: 60px;
    font-size: 0.8rem;
    font-weight: 600;
    transition: var(--transition);
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
}

.btn-success:hover {
    background: #218838;
    transform: translateY(-2px);
    color: white;
}

/* Responsive */
@media (max-width: 768px) {
    .orders-wrapper {
        padding: 30px 0;
    }
    .orders-page h1 {
        font-size: 24px;
    }
    .orders-content {
        padding: 20px 15px;
    }
    .order-header {
        flex-direction: column;
        align-items: flex-start;
    }
    .order-body {
        flex-direction: column;
        align-items: flex-start;
    }
    .order-body-left {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }
    .order-footer {
        flex-direction: column;
    }
    .order-footer .btn-sm {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .orders-page h1 {
        font-size: 20px;
    }
    .orders-content {
        padding: 15px 12px;
        border-radius: 16px;
    }
    .order-header {
        padding: 12px 16px;
    }
    .order-body {
        padding: 12px 16px;
    }
    .order-footer {
        padding: 12px 16px;
    }
    .order-number {
        font-size: 14px;
    }
    .order-total strong {
        font-size: 16px;
    }
}
</style>

<div class="orders-wrapper">
    <div class="orders-container">
        <div class="orders-page">
            <h1><i class="fas fa-shopping-bag"></i> Mes commandes</h1>

            <div class="orders-content">
                <?php if(empty($orders)): ?>
                <div class="empty-state">
                    <i class="fas fa-shopping-bag"></i>
                    <h3>Vous n'avez pas encore passé de commande</h3>
                    <p>Découvrez nos produits et faites votre première commande</p>
                    <a href="products.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-shopping-cart"></i> Commencer maintenant
                    </a>
                </div>
                <?php else: ?>
                <div class="orders-list">
                    <?php foreach($orders as $order): ?>
                    <div class="order-card">
                        <div class="order-header">
                            <div class="order-header-left">
                                <span class="order-number">
                                    <i class="fas fa-receipt"></i> N° <?= $order['order_number'] ?>
                                </span>
                                <span class="order-date">
                                    <i class="fas fa-calendar-alt"></i> <?= formatDate($order['created_at']) ?>
                                </span>
                            </div>
                            <?php $badge = getStatusBadge($order['status']); ?>
                            <span class="badge badge-<?= $badge['class'] ?>">
                                <i class="fas fa-circle"></i> <?= $badge['label'] ?>
                            </span>
                        </div>
                        
                        <div class="order-body">
                            <div class="order-body-left">
                                <div class="order-total">
                                    <span>Total :</span>
                                    <strong><?= formatPrice($order['total_amount']) ?></strong>
                                </div>
                                <div class="order-payment">
                                    <i class="fas fa-credit-card"></i>
                                    <?= ucfirst($order['payment_method']) ?>
                                </div>
                                <div class="order-items-count">
                                    <i class="fas fa-cube"></i>
                                    <?= $order['items_count'] ?? '0' ?> article(s)
                                </div>
                            </div>
                        </div>
                        
                        <div class="order-footer">
                            <a href="order_detail.php?id=<?= $order['id'] ?>" class="btn btn-primary btn-sm">
                                <i class="fas fa-eye"></i> Détails
                            </a>
                            <?php if($order['status'] === 'delivered'): ?>
                            <a href="product.php?review=<?= $order['id'] ?>" class="btn btn-success btn-sm">
                                <i class="fas fa-star"></i> Donner un avis
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>