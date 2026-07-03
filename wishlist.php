<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$page_title = 'Ma liste de souhaits';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$wishlist = getWishlist($_SESSION['user_id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove'])) {
    removeFromWishlist($_SESSION['user_id'], $_POST['product_id']);
    $_SESSION['success'] = 'Produit retiré de votre liste';
    header('Location: wishlist.php');
    exit();
}

include 'includes/header.php';
?>

<style>
/* ============================================================
   PAGE WISHLIST - DESIGN MODERNE AVEC FOND DYNAMIQUE
   ============================================================ */
.wishlist-wrapper {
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

.wishlist-wrapper::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: 
        radial-gradient(circle at 10% 20%, rgba(255,255,255,0.05) 0%, transparent 50%),
        radial-gradient(circle at 90% 80%, rgba(255,255,255,0.05) 0%, transparent 50%);
    z-index: 0;
}

.wishlist-wrapper::after {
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

.wishlist-container {
    position: relative;
    z-index: 1;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.wishlist-page h1 {
    font-size: 32px;
    font-weight: 700;
    color: white;
    margin-bottom: 30px;
    text-shadow: 0 4px 20px rgba(0,0,0,0.3);
    display: flex;
    align-items: center;
    gap: 12px;
}

.wishlist-page h1 i {
    color: #ff6b6b;
}

.wishlist-content {
    background: rgba(255, 255, 255, 0.88);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border-radius: 24px;
    padding: 30px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    border: 1px solid rgba(255,255,255,0.2);
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 25px;
}

.product-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
    transition: var(--transition);
    border: 1px solid var(--gray-light);
    position: relative;
}

.product-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 40px rgba(0,0,0,0.10);
    border-color: var(--primary-light);
}

.product-wishlist-remove {
    position: absolute;
    top: 12px;
    right: 12px;
    z-index: 2;
}

.btn-remove {
    background: rgba(255, 255, 255, 0.9);
    border: none;
    border-radius: 50%;
    width: 34px;
    height: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: var(--transition);
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    color: var(--danger);
    font-size: 14px;
}

.btn-remove:hover {
    background: var(--danger);
    color: white;
    transform: scale(1.1);
}

.product-card .product-image {
    width: 100%;
    height: 200px;
    object-fit: cover;
    background: var(--gray-light);
    transition: var(--transition);
}

.product-card:hover .product-image {
    transform: scale(1.02);
}

.product-info {
    padding: 18px 20px 20px;
}

.product-info h3 {
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 6px;
    color: var(--dark);
}

.product-price {
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--primary);
    margin-bottom: 12px;
}

.product-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    border: none;
    border-radius: 60px;
    padding: 8px 18px;
    font-weight: 600;
    font-size: 0.85rem;
    transition: var(--transition);
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
    box-shadow: 0 4px 12px rgba(74, 144, 217, 0.25);
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(74, 144, 217, 0.35);
    color: white;
}

.btn-success {
    background: var(--secondary);
    color: white;
    border: none;
    border-radius: 60px;
    padding: 8px 16px;
    font-weight: 600;
    font-size: 0.85rem;
    transition: var(--transition);
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    box-shadow: 0 4px 12px rgba(46, 204, 113, 0.25);
}

.btn-success:hover {
    background: #219a52;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(46, 204, 113, 0.35);
    color: white;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-state i {
    font-size: 64px;
    color: #ff6b6b;
    margin-bottom: 20px;
}

.empty-state h3 {
    font-size: 24px;
    color: var(--dark);
    margin-bottom: 10px;
}

.empty-state p {
    color: var(--gray);
    margin-bottom: 25px;
}

.btn-lg {
    padding: 14px 32px;
    font-size: 1.1rem;
}

/* Responsive */
@media (max-width: 768px) {
    .wishlist-wrapper {
        padding: 30px 0;
    }
    .wishlist-page h1 {
        font-size: 24px;
    }
    .wishlist-content {
        padding: 20px 15px;
    }
    .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 15px;
    }
    .product-card .product-image {
        height: 160px;
    }
}

@media (max-width: 480px) {
    .wishlist-page h1 {
        font-size: 20px;
    }
    .wishlist-content {
        padding: 15px 12px;
        border-radius: 16px;
    }
    .products-grid {
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    .product-card .product-image {
        height: 130px;
    }
    .product-info {
        padding: 12px 14px 14px;
    }
    .product-price {
        font-size: 1rem;
    }
    .btn-primary, .btn-success {
        font-size: 0.75rem;
        padding: 6px 12px;
    }
    .product-actions {
        gap: 6px;
    }
}
</style>

<div class="wishlist-wrapper">
    <div class="wishlist-container">
        <div class="wishlist-page">
            <h1><i class="fas fa-heart"></i> Ma liste de souhaits</h1>

            <div class="wishlist-content">
                <?php if(empty($wishlist)): ?>
                <div class="empty-state">
                    <i class="fas fa-heart"></i>
                    <h3>Votre liste de souhaits est vide</h3>
                    <p>Ajoutez vos produits préférés pour les retrouver facilement</p>
                    <a href="products.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-shopping-bag"></i> Découvrir les produits
                    </a>
                </div>
                <?php else: ?>
                <div class="products-grid">
                    <?php foreach($wishlist as $item): ?>
                    <div class="product-card">
                        <div class="product-wishlist-remove">
                            <form method="POST">
                                <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                                <button type="submit" name="remove" class="btn-remove" title="Retirer de la liste">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                        </div>
                        
                        <a href="product_detail.php?id=<?= $item['product_id'] ?>">
                            <img src="uploads/products/<?= $item['image_url'] ?: 'placeholder.jpg' ?>" 
                                 alt="<?= htmlspecialchars($item['name']) ?>"
                                 class="product-image"
                                 loading="lazy">
                        </a>
                        
                        <div class="product-info">
                            <h3><?= htmlspecialchars($item['name']) ?></h3>
                            <div class="product-price"><?= formatPrice($item['price']) ?></div>
                            <div class="product-actions">
                                <a href="product_detail.php?id=<?= $item['product_id'] ?>" class="btn btn-primary">
                                    <i class="fas fa-eye"></i> Voir
                                </a>
                                <button onclick="addToCart(<?= $item['product_id'] ?>)" class="btn btn-success">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                            </div>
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