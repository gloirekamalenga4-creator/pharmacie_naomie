<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$page_title = 'Confirmation de commande';

if (!isset($_SESSION['order_number'])) {
    header('Location: index.php');
    exit();
}

$order_number = $_SESSION['order_number'];
unset($_SESSION['order_number']);

// Récupérer les détails de la commande
global $pdo;
$stmt = $pdo->prepare("SELECT * FROM orders WHERE order_number = ? AND user_id = ?");
$stmt->execute([$order_number, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: index.php');
    exit();
}

$order_items = getOrderItems($order['id']);

include 'includes/header.php';
?>

<style>
/* ============================================================
   PAGE DE CONFIRMATION - DESIGN MODERNE AVEC FOND DYNAMIQUE
   ============================================================ */
.confirmation-wrapper {
    background: linear-gradient(145deg, #1a2a6c, #b21f1f, #fdbb2d);
    background-size: 400% 400%;
    animation: gradientShift 18s ease infinite;
    position: relative;
    overflow: hidden;
    padding: 60px 20px;
    min-height: 80vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

@keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.confirmation-wrapper::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: 
        radial-gradient(circle at 10% 20%, rgba(255,255,255,0.05) 0%, transparent 50%),
        radial-gradient(circle at 90% 80%, rgba(255,255,255,0.05) 0%, transparent 50%);
    z-index: 0;
}

.confirmation-wrapper::after {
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

.confirmation-container {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 620px;
}

.confirmation-card {
    background: rgba(255, 255, 255, 0.92);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-radius: 28px;
    padding: 50px 45px 45px;
    box-shadow: 0 30px 80px rgba(0,0,0,0.25), 0 0 0 1px rgba(255,255,255,0.1);
    text-align: center;
    transition: transform 0.4s ease, box-shadow 0.4s ease;
}

.confirmation-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 40px 100px rgba(0,0,0,0.3);
}

.confirmation-icon {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background: linear-gradient(135deg, #28a745, #20c997);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px;
    box-shadow: 0 8px 30px rgba(40, 167, 69, 0.3);
    animation: popIn 0.7s cubic-bezier(0.68, -0.55, 0.265, 1.55);
}

@keyframes popIn {
    0% { transform: scale(0); }
    100% { transform: scale(1); }
}

.confirmation-icon i {
    font-size: 50px;
    color: white;
}

.confirmation-card h1 {
    font-size: 30px;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 8px;
    letter-spacing: -0.3px;
}

.confirmation-subtitle {
    color: var(--gray);
    font-size: 16px;
    margin-bottom: 30px;
}

.order-details {
    background: rgba(0,0,0,0.02);
    border-radius: 16px;
    padding: 20px 24px;
    text-align: left;
    margin-bottom: 25px;
    border: 1px solid var(--gray-light);
}

.order-details div {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid var(--gray-light);
    font-size: 15px;
}

.order-details div:last-child {
    border-bottom: none;
}

.order-details strong {
    color: var(--dark);
    font-weight: 600;
}

.order-details span {
    color: var(--gray);
    font-weight: 500;
}

.order-details .order-number span {
    color: var(--primary);
    font-weight: 700;
    font-size: 16px;
}

.order-details .order-total span {
    color: var(--primary);
    font-weight: 700;
    font-size: 18px;
}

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
.badge-processing { background: #17a2b8; color: #fff; }
.badge-confirmed { background: #17a2b8; color: #fff; }
.badge-shipped { background: #007bff; color: #fff; }
.badge-delivered { background: #28a745; color: #fff; }
.badge-cancelled { background: #dc3545; color: #fff; }
.badge-refunded { background: #6c757d; color: #fff; }

.order-items {
    text-align: left;
    margin-bottom: 30px;
}

.order-items h3 {
    font-size: 16px;
    font-weight: 600;
    color: var(--dark);
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.order-items h3 i {
    color: var(--primary);
}

.order-item {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    border-bottom: 1px solid var(--gray-light);
    font-size: 14px;
    color: var(--dark);
}

.order-item:last-child {
    border-bottom: none;
}

.confirmation-actions {
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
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

.btn-success {
    background: linear-gradient(135deg, #28a745, #20c997);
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
    box-shadow: 0 6px 20px rgba(40, 167, 69, 0.3);
}

.btn-success:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(40, 167, 69, 0.45);
    color: white;
}

/* Responsive */
@media (max-width: 768px) {
    .confirmation-wrapper {
        padding: 40px 15px;
    }
    .confirmation-card {
        padding: 35px 25px 30px;
    }
    .confirmation-icon {
        width: 80px;
        height: 80px;
    }
    .confirmation-icon i {
        font-size: 38px;
    }
    .confirmation-card h1 {
        font-size: 24px;
    }
    .order-details {
        padding: 16px 18px;
    }
    .order-details div {
        font-size: 14px;
        padding: 8px 0;
    }
    .confirmation-actions {
        flex-direction: column;
        align-items: stretch;
    }
    .confirmation-actions .btn {
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .confirmation-card {
        padding: 25px 16px 20px;
        border-radius: 20px;
    }
    .confirmation-icon {
        width: 70px;
        height: 70px;
    }
    .confirmation-icon i {
        font-size: 32px;
    }
    .confirmation-card h1 {
        font-size: 20px;
    }
    .confirmation-subtitle {
        font-size: 14px;
    }
    .order-details {
        padding: 12px 14px;
    }
    .order-details div {
        font-size: 13px;
        flex-wrap: wrap;
        gap: 4px;
    }
    .order-items h3 {
        font-size: 14px;
    }
    .order-item {
        font-size: 13px;
    }
}
</style>

<div class="confirmation-wrapper">
    <div class="confirmation-container">
        <div class="confirmation-card">
            <div class="confirmation-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            
            <h1>Commande confirmée !</h1>
            <p class="confirmation-subtitle">
                Merci pour votre commande. Nous vous remercions de votre confiance.
            </p>
            
            <div class="order-details">
                <div class="order-number">
                    <strong>N° de commande :</strong>
                    <span><?= $order_number ?></span>
                </div>
                <div class="order-date">
                    <strong>Date :</strong>
                    <span><?= formatDate($order['created_at']) ?></span>
                </div>
                <div class="order-total">
                    <strong>Total :</strong>
                    <span><?= formatPrice($order['total_amount']) ?></span>
                </div>
                <div class="order-status">
                    <strong>Statut :</strong>
                    <span class="badge badge-<?= $order['status'] ?>"><?= $order['status'] ?></span>
                </div>
            </div>
            
            <div class="order-items">
                <h3><i class="fas fa-boxes"></i> Articles commandés</h3>
                <?php foreach($order_items as $item): ?>
                <div class="order-item">
                    <span><?= htmlspecialchars($item['product_name']) ?> × <?= $item['quantity'] ?></span>
                    <span><?= formatPrice($item['price'] * $item['quantity']) ?></span>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="confirmation-actions">
                <a href="orders.php" class="btn btn-primary">
                    <i class="fas fa-shopping-bag"></i> Suivre ma commande
                </a>
                <a href="products.php" class="btn btn-success">
                    <i class="fas fa-shopping-cart"></i> Continuer mes achats
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>