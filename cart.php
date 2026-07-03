<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$page_title = 'Mon panier';
$cart_items = getCartItems();
$total = getCartTotal();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update'])) {
        foreach ($_POST['quantity'] as $product_id => $quantity) {
            if ($quantity <= 0) {
                removeFromCart($product_id);
            } else {
                updateCartQuantity($product_id, $quantity);
            }
        }
        $_SESSION['success'] = 'Panier mis à jour';
        header('Location: cart.php');
        exit();
    }
    
    if (isset($_POST['remove'])) {
        removeFromCart($_POST['product_id']);
        $_SESSION['success'] = 'Produit retiré du panier';
        header('Location: cart.php');
        exit();
    }
}

include 'includes/header.php';
?>

<style>
/* ============================================================
   PAGE PANIER - DESIGN MODERNE AVEC FOND DYNAMIQUE
   ============================================================ */
.cart-wrapper {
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

.cart-wrapper::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: 
        radial-gradient(circle at 10% 20%, rgba(255,255,255,0.05) 0%, transparent 50%),
        radial-gradient(circle at 90% 80%, rgba(255,255,255,0.05) 0%, transparent 50%);
    z-index: 0;
}

.cart-wrapper::after {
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

.cart-container {
    position: relative;
    z-index: 1;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.cart-page h1 {
    font-size: 32px;
    font-weight: 700;
    color: white;
    margin-bottom: 30px;
    text-shadow: 0 4px 20px rgba(0,0,0,0.3);
    display: flex;
    align-items: center;
    gap: 12px;
}

.cart-page h1 i {
    color: var(--accent);
}

.cart-content {
    background: rgba(255, 255, 255, 0.88);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border-radius: 24px;
    padding: 30px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    border: 1px solid rgba(255,255,255,0.2);
}

/* Panier vide */
.empty-cart {
    text-align: center;
    padding: 60px 20px;
}

.empty-cart i {
    font-size: 72px;
    color: var(--gray-light);
    margin-bottom: 20px;
}

.empty-cart h2 {
    font-size: 24px;
    color: var(--dark);
    margin-bottom: 10px;
}

.empty-cart p {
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

.cart-grid {
    display: grid;
    grid-template-columns: 1fr 340px;
    gap: 30px;
}

/* Liste des articles */
.cart-items {
    background: rgba(255, 255, 255, 0.6);
    border-radius: 16px;
    border: 1px solid rgba(255,255,255,0.3);
    overflow: hidden;
}

.cart-item {
    display: grid;
    grid-template-columns: 90px 1fr auto auto auto;
    gap: 15px;
    align-items: center;
    padding: 18px 20px;
    border-bottom: 1px solid rgba(0,0,0,0.05);
    transition: var(--transition);
}

.cart-item:hover {
    background: rgba(255,255,255,0.3);
}

.cart-item:last-child {
    border-bottom: none;
}

.cart-item-image img {
    width: 70px;
    height: 70px;
    object-fit: cover;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.06);
}

.cart-item-info h3 {
    font-size: 15px;
    font-weight: 600;
    color: var(--dark);
    margin-bottom: 4px;
}

.cart-item-price {
    color: var(--gray);
    font-size: 14px;
}

.cart-item-quantity input {
    width: 60px;
    padding: 8px;
    text-align: center;
    border: 2px solid var(--gray-light);
    border-radius: 10px;
    font-size: 14px;
    font-weight: 500;
    transition: var(--transition);
    background: white;
}

.cart-item-quantity input:focus {
    border-color: var(--primary);
    outline: none;
    box-shadow: 0 0 0 3px rgba(74, 144, 217, 0.12);
}

.cart-item-total {
    font-weight: 700;
    color: var(--primary);
    font-size: 16px;
    min-width: 80px;
    text-align: right;
}

.cart-item-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}

.btn-danger {
    background: var(--danger);
    color: white;
    border: none;
    border-radius: 50%;
    width: 34px;
    height: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    transition: var(--transition);
    cursor: pointer;
}

.btn-danger:hover {
    background: #c82333;
    transform: scale(1.1);
}

/* Résumé */
.cart-summary {
    background: rgba(255, 255, 255, 0.6);
    border-radius: 16px;
    padding: 25px;
    border: 1px solid rgba(255,255,255,0.3);
    position: sticky;
    top: 100px;
    align-self: start;
}

.cart-summary h3 {
    font-size: 18px;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.cart-summary h3 i {
    color: var(--primary);
}

.summary-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid rgba(0,0,0,0.06);
    font-size: 14px;
    color: var(--dark);
}

.summary-row:last-of-type {
    border-bottom: none;
}

.summary-row.total {
    font-size: 20px;
    font-weight: 700;
    border-top: 2px solid rgba(0,0,0,0.06);
    padding-top: 16px;
    margin-top: 6px;
}

.summary-row.total span:last-child {
    color: var(--primary);
}

.cart-actions {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-top: 20px;
}

.cart-actions .btn {
    width: 100%;
    justify-content: center;
    padding: 12px;
    font-size: 15px;
    border-radius: 60px;
}

.btn-secondary {
    background: var(--gray);
    color: white;
    border: none;
    font-weight: 600;
    transition: var(--transition);
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
}

.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-2px);
    color: white;
}

.btn-success {
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
    border: none;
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
@media (max-width: 992px) {
    .cart-grid {
        grid-template-columns: 1fr;
        gap: 25px;
    }
    .cart-summary {
        position: static;
    }
}

@media (max-width: 768px) {
    .cart-wrapper {
        padding: 30px 0;
    }
    .cart-page h1 {
        font-size: 24px;
    }
    .cart-content {
        padding: 20px 15px;
    }
    .cart-item {
        grid-template-columns: 70px 1fr;
        grid-template-rows: auto auto auto;
        gap: 10px;
        padding: 16px;
    }
    .cart-item-image {
        grid-row: span 3;
    }
    .cart-item-actions {
        grid-column: 2;
        justify-self: start;
    }
    .cart-item-quantity input {
        width: 50px;
        padding: 6px;
    }
}

@media (max-width: 480px) {
    .cart-wrapper {
        padding: 20px 0;
    }
    .cart-page h1 {
        font-size: 20px;
    }
    .cart-content {
        padding: 15px 12px;
        border-radius: 16px;
    }
    .cart-item {
        grid-template-columns: 1fr;
        text-align: center;
        gap: 8px;
        padding: 14px;
    }
    .cart-item-image {
        grid-row: 1;
        justify-self: center;
    }
    .cart-item-actions {
        grid-column: 1;
        justify-self: center;
    }
    .cart-item-total {
        text-align: center;
    }
    .cart-summary {
        padding: 18px 14px;
    }
    .summary-row.total {
        font-size: 18px;
    }
    .cart-actions .btn {
        padding: 10px;
        font-size: 14px;
    }
}
</style>

<div class="cart-wrapper">
    <div class="cart-container">
        <div class="cart-page">
            <h1><i class="fas fa-shopping-cart"></i> Mon panier</h1>

            <div class="cart-content">
                <?php if(empty($cart_items)): ?>
                <div class="empty-cart">
                    <i class="fas fa-shopping-basket"></i>
                    <h2>Votre panier est vide</h2>
                    <p>Découvrez nos produits et commencez vos achats</p>
                    <a href="products.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-shopping-bag"></i> Continuer mes achats
                    </a>
                </div>
                <?php else: ?>
                <form method="POST" class="cart-form">
                    <div class="cart-grid">
                        <!-- Liste des articles -->
                        <div class="cart-items">
                            <?php foreach($cart_items as $item): ?>
                            <div class="cart-item">
                                <div class="cart-item-image">
                                    <img src="uploads/products/<?= $item['image_url'] ?: 'placeholder.jpg' ?>" 
                                         alt="<?= htmlspecialchars($item['name']) ?>">
                                </div>
                                
                                <div class="cart-item-info">
                                    <h3><?= htmlspecialchars($item['name']) ?></h3>
                                    <p class="cart-item-price"><?= formatPrice($item['price']) ?></p>
                                </div>
                                
                                <div class="cart-item-quantity">
                                    <input type="number" name="quantity[<?= $item['product_id'] ?>]" 
                                           value="<?= $item['quantity'] ?>" min="0" max="99">
                                </div>
                                
                                <div class="cart-item-total">
                                    <?= formatPrice($item['price'] * $item['quantity']) ?>
                                </div>
                                
                                <div class="cart-item-actions">
                                    <button type="submit" name="remove" value="1" class="btn btn-danger" title="Retirer">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Résumé -->
                        <div class="cart-summary">
                            <h3><i class="fas fa-receipt"></i> Résumé de la commande</h3>
                            
                            <div class="summary-row">
                                <span>Sous-total</span>
                                <span><?= formatPrice(getCartSubtotal()) ?></span>
                            </div>
                            
                            <div class="summary-row">
                                <span>Livraison</span>
                                <span><?= formatPrice(calculateShipping(getCartSubtotal())) ?></span>
                            </div>
                            
                            <div class="summary-row total">
                                <span>Total</span>
                                <span><?= formatPrice($total + calculateShipping(getCartSubtotal())) ?></span>
                            </div>
                            
                            <div class="cart-actions">
                                <button type="submit" name="update" class="btn btn-secondary">
                                    <i class="fas fa-sync-alt"></i> Mettre à jour
                                </button>
                                <a href="checkout.php" class="btn btn-success">
                                    <i class="fas fa-check"></i> Passer à la caisse
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>