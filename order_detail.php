<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$page_title = 'Détail de la commande';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$order = getOrderById($order_id);

if (!$order || $order['user_id'] != $_SESSION['user_id']) {
    header('Location: orders.php');
    exit();
}

$items = getOrderItems($order_id);

include 'includes/header.php';
?>

<style>
/* ============================================================
   PAGE DÉTAIL COMMANDE - DESIGN MODERNE AVEC FOND DYNAMIQUE
   ============================================================ */
.order-wrapper {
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

.order-wrapper::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: 
        radial-gradient(circle at 10% 20%, rgba(255,255,255,0.05) 0%, transparent 50%),
        radial-gradient(circle at 90% 80%, rgba(255,255,255,0.05) 0%, transparent 50%);
    z-index: 0;
}

.order-wrapper::after {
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

.order-container {
    position: relative;
    z-index: 1;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.order-detail-page h1 {
    font-size: 28px;
    font-weight: 700;
    color: white;
    text-shadow: 0 4px 20px rgba(0,0,0,0.3);
    display: flex;
    align-items: center;
    gap: 12px;
}

.order-detail-page h1 i {
    color: var(--accent);
}

.order-detail-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    flex-wrap: wrap;
    gap: 15px;
}

.btn-secondary {
    background: rgba(255, 255, 255, 0.15);
    color: white;
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 60px;
    padding: 10px 24px;
    font-weight: 600;
    transition: var(--transition);
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    backdrop-filter: blur(4px);
}

.btn-secondary:hover {
    background: rgba(255, 255, 255, 0.25);
    transform: translateY(-2px);
    color: white;
}

.order-detail-content {
    background: rgba(255, 255, 255, 0.88);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border-radius: 24px;
    padding: 30px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    border: 1px solid rgba(255,255,255,0.2);
}

.order-detail-grid {
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: 30px;
}

/* Informations commande */
.order-info {
    background: rgba(255, 255, 255, 0.6);
    border-radius: 16px;
    padding: 24px;
    border: 1px solid var(--gray-light);
}

.order-info .info-title {
    font-size: 16px;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.order-info .info-title i {
    color: var(--primary);
}

.info-group {
    margin-bottom: 16px;
    padding-bottom: 14px;
    border-bottom: 1px solid var(--gray-light);
}

.info-group:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.info-group label {
    display: block;
    font-size: 11px;
    text-transform: uppercase;
    color: var(--gray);
    letter-spacing: 0.8px;
    font-weight: 600;
    margin-bottom: 4px;
}

.info-group span {
    font-size: 15px;
    color: var(--dark);
    font-weight: 500;
    display: block;
}

.info-group .badge {
    display: inline-block;
    padding: 4px 16px;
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

.info-group .address {
    white-space: pre-line;
    line-height: 1.6;
}

/* Articles commandés */
.order-items-detail {
    background: rgba(255, 255, 255, 0.6);
    border-radius: 16px;
    padding: 24px;
    border: 1px solid var(--gray-light);
}

.order-items-detail h3 {
    font-size: 16px;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.order-items-detail h3 i {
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
    background: var(--light);
    padding: 12px 15px;
    text-align: left;
    font-weight: 600;
    color: var(--dark);
    border-bottom: 2px solid var(--gray-light);
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.table tbody td {
    padding: 12px 15px;
    border-bottom: 1px solid var(--gray-light);
    color: var(--dark);
}

.table tbody tr:last-child td {
    border-bottom: none;
}

.table tbody tr:hover {
    background: rgba(0,0,0,0.02);
}

.table tfoot td {
    padding: 14px 15px;
    font-size: 16px;
    border-top: 2px solid var(--gray-light);
}

.table tfoot td strong {
    color: var(--primary);
}

.text-right {
    text-align: right;
}

/* Responsive */
@media (max-width: 992px) {
    .order-detail-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
}

@media (max-width: 768px) {
    .order-wrapper {
        padding: 30px 0;
    }
    .order-detail-page h1 {
        font-size: 22px;
    }
    .order-detail-content {
        padding: 20px 15px;
    }
    .order-detail-header {
        flex-direction: column;
        align-items: flex-start;
    }
    .order-info, .order-items-detail {
        padding: 18px 16px;
    }
    .table thead th,
    .table tbody td,
    .table tfoot td {
        padding: 10px 12px;
        font-size: 13px;
    }
}

@media (max-width: 480px) {
    .order-wrapper {
        padding: 20px 0;
    }
    .order-detail-page h1 {
        font-size: 18px;
    }
    .order-detail-content {
        padding: 15px 12px;
        border-radius: 16px;
    }
    .order-info, .order-items-detail {
        padding: 14px 12px;
    }
    .table thead th,
    .table tbody td,
    .table tfoot td {
        padding: 8px 10px;
        font-size: 12px;
    }
    .table thead th {
        font-size: 11px;
    }
    .btn-secondary {
        padding: 8px 18px;
        font-size: 14px;
    }
}
</style>

<div class="order-wrapper">
    <div class="order-container">
        <div class="order-detail-page">
            <div class="order-detail-header">
                <h1><i class="fas fa-receipt"></i> Commande #<?= $order['order_number'] ?></h1>
                <a href="orders.php" class="btn-secondary">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>

            <div class="order-detail-content">
                <div class="order-detail-grid">
                    <!-- Informations -->
                    <div class="order-info">
                        <div class="info-title">
                            <i class="fas fa-info-circle"></i> Informations
                        </div>

                        <div class="info-group">
                            <label>Date de commande</label>
                            <span><i class="fas fa-calendar-alt" style="color:var(--gray);margin-right:6px;"></i> <?= formatDate($order['created_at']) ?></span>
                        </div>

                        <div class="info-group">
                            <label>Statut</label>
                            <?php $badge = getStatusBadge($order['status']); ?>
                            <span class="badge badge-<?= $badge['class'] ?>">
                                <i class="fas fa-circle" style="font-size:8px;margin-right:4px;"></i> <?= $badge['label'] ?>
                            </span>
                        </div>

                        <div class="info-group">
                            <label>Mode de paiement</label>
                            <span><i class="fas fa-credit-card" style="color:var(--gray);margin-right:6px;"></i> <?= ucfirst($order['payment_method']) ?></span>
                        </div>

                        <div class="info-group">
                            <label>Adresse de livraison</label>
                            <span class="address"><i class="fas fa-map-marker-alt" style="color:var(--gray);margin-right:6px;"></i> <?= nl2br(htmlspecialchars($order['shipping_address'])) ?></span>
                        </div>

                        <?php if($order['notes']): ?>
                        <div class="info-group">
                            <label>Notes</label>
                            <span><i class="fas fa-sticky-note" style="color:var(--gray);margin-right:6px;"></i> <?= nl2br(htmlspecialchars($order['notes'])) ?></span>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Articles -->
                    <div class="order-items-detail">
                        <h3><i class="fas fa-boxes"></i> Articles commandés</h3>

                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Produit</th>
                                        <th style="text-align:center;">Quantité</th>
                                        <th style="text-align:right;">Prix unitaire</th>
                                        <th style="text-align:right;">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($items as $item): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($item['product_name']) ?></td>
                                        <td style="text-align:center;"><?= $item['quantity'] ?></td>
                                        <td style="text-align:right;"><?= formatPrice($item['price']) ?></td>
                                        <td style="text-align:right;font-weight:500;"><?= formatPrice($item['price'] * $item['quantity']) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" class="text-right"><strong>Total</strong></td>
                                        <td style="text-align:right;"><strong><?= formatPrice($order['total_amount']) ?></strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>