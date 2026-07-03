<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = getProductById($id);

if (!$product) {
    header('Location: products.php');
    exit();
}

$page_title = $product['name'];
$related_products = getRelatedProducts($id, $product['category_id']);
$reviews = getProductReviews($id);
$rating = getProductRating($id);

include 'includes/header.php';
?>

<style>
/* ============================================================
   PAGE DÉTAIL PRODUIT - DESIGN MODERNE AVEC FOND DYNAMIQUE
   ============================================================ */
.product-wrapper {
    background: linear-gradient(145deg, #1a2a6c, #b21f1f, #fdbb2d);
    background-size: 400% 400%;
    animation: gradientShift 18s ease infinite;
    position: relative;
    overflow: hidden;
    padding: 30px 0 60px;
    min-height: 80vh;
}

@keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.product-wrapper::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: 
        radial-gradient(circle at 10% 20%, rgba(255,255,255,0.05) 0%, transparent 50%),
        radial-gradient(circle at 90% 80%, rgba(255,255,255,0.05) 0%, transparent 50%);
    z-index: 0;
}

.product-wrapper::after {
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

.product-container {
    position: relative;
    z-index: 1;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.product-detail {
    background: rgba(255, 255, 255, 0.88);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border-radius: 24px;
    padding: 35px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    border: 1px solid rgba(255,255,255,0.2);
}

.breadcrumb {
    margin-bottom: 30px;
    font-size: 14px;
    color: var(--gray);
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.breadcrumb a {
    color: var(--primary);
    text-decoration: none;
    font-weight: 500;
    transition: var(--transition);
}

.breadcrumb a:hover {
    color: var(--primary-dark);
    text-decoration: underline;
}

.breadcrumb span {
    color: var(--gray);
}

.breadcrumb .current {
    color: var(--dark);
    font-weight: 600;
}

.product-detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 50px;
    margin-bottom: 50px;
}

/* Image section */
.product-image-section {
    position: relative;
}

.product-main-image {
    background: white;
    border-radius: 16px;
    padding: 25px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.06);
    text-align: center;
    border: 1px solid var(--gray-light);
    transition: var(--transition);
    overflow: hidden;
}

.product-main-image:hover {
    box-shadow: 0 12px 40px rgba(0,0,0,0.10);
}

.product-main-image img {
    max-width: 100%;
    max-height: 450px;
    object-fit: contain;
    transition: var(--transition);
}

.product-main-image:hover img {
    transform: scale(1.02);
}

/* Info section */
.product-info-section h1 {
    font-size: 30px;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 8px;
    line-height: 1.2;
}

.product-brand {
    color: var(--gray);
    font-size: 14px;
    margin-bottom: 15px;
}

.product-brand i {
    color: var(--primary-light);
    margin-right: 4px;
}

.product-rating {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 15px;
}

.stars {
    color: #ddd;
    font-size: 18px;
}

.stars .active {
    color: var(--warning);
}

.product-rating span {
    color: var(--gray);
    font-size: 14px;
}

.product-price-large {
    font-size: 34px;
    font-weight: 700;
    color: var(--primary);
    margin: 20px 0;
}

.product-price-large .old-price {
    font-size: 20px;
    color: var(--gray);
    text-decoration: line-through;
    font-weight: 400;
    margin-left: 12px;
}

.prescription-alert {
    background: rgba(255, 193, 7, 0.15);
    padding: 14px 20px;
    border-radius: 12px;
    color: #856404;
    margin: 15px 0;
    border: 1px solid rgba(255, 193, 7, 0.2);
    display: flex;
    align-items: center;
    gap: 10px;
}

.prescription-alert i {
    font-size: 18px;
}

.product-stock-status {
    margin: 15px 0;
}

.stock-success { color: var(--success); }
.stock-warning { color: var(--warning); }
.stock-danger { color: var(--danger); }

.product-description {
    margin: 25px 0;
}

.product-description h4 {
    font-size: 16px;
    font-weight: 600;
    color: var(--dark);
    margin-bottom: 8px;
}

.product-description p {
    color: var(--gray);
    line-height: 1.8;
    font-size: 15px;
}

.add-to-cart-form {
    margin: 25px 0;
}

.quantity-selector {
    display: flex;
    align-items: center;
    gap: 18px;
    flex-wrap: wrap;
    margin-bottom: 18px;
}

.quantity-selector label {
    font-weight: 600;
    color: var(--dark);
    font-size: 15px;
}

.quantity-control {
    display: flex;
    align-items: center;
    border: 2px solid var(--gray-light);
    border-radius: 12px;
    overflow: hidden;
    background: white;
}

.quantity-control button {
    width: 44px;
    height: 44px;
    border: none;
    background: var(--light);
    cursor: pointer;
    font-size: 20px;
    font-weight: 600;
    transition: var(--transition);
    color: var(--dark);
}

.quantity-control button:hover {
    background: var(--primary);
    color: white;
}

.quantity-control input {
    width: 60px;
    height: 44px;
    border: none;
    text-align: center;
    font-size: 16px;
    font-weight: 600;
    background: white;
    color: var(--dark);
}

.quantity-control input:focus {
    outline: none;
}

.stock-info {
    color: var(--gray);
    font-size: 14px;
    font-weight: 500;
}

.btn-lg {
    padding: 14px 44px;
    font-size: 16px;
    border-radius: 60px;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    border: none;
    font-weight: 600;
    transition: var(--transition);
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 6px 20px rgba(74, 144, 217, 0.3);
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(74, 144, 217, 0.45);
    color: white;
}

.out-of-stock-alert {
    background: rgba(220, 53, 69, 0.1);
    padding: 15px 20px;
    border-radius: 12px;
    color: #721c24;
    margin: 15px 0;
    border: 1px solid rgba(220, 53, 69, 0.2);
    display: flex;
    align-items: center;
    gap: 10px;
}

.out-of-stock-alert i {
    font-size: 20px;
}

.product-extra-actions {
    display: flex;
    gap: 12px;
    margin-top: 25px;
    flex-wrap: wrap;
}

.btn-outline {
    background: transparent;
    border: 2px solid var(--gray-light);
    color: var(--dark);
    padding: 10px 22px;
    border-radius: 60px;
    font-weight: 500;
    transition: var(--transition);
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
}

.btn-outline:hover {
    background: var(--light);
    border-color: var(--primary);
    color: var(--primary);
}

/* Reviews section */
.reviews-section {
    margin-top: 40px;
    padding-top: 40px;
    border-top: 2px solid var(--gray-light);
}

.reviews-section h3 {
    font-size: 24px;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.reviews-section h3 i {
    color: var(--primary);
}

.review-item {
    background: white;
    padding: 20px 24px;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
    margin-bottom: 16px;
    border: 1px solid var(--gray-light);
    transition: var(--transition);
}

.review-item:hover {
    box-shadow: 0 8px 30px rgba(0,0,0,0.06);
}

.review-header {
    display: flex;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 8px;
}

.review-header strong {
    color: var(--dark);
    font-size: 16px;
}

.review-stars {
    color: #ddd;
    font-size: 14px;
}

.review-stars .active {
    color: var(--warning);
}

.review-date {
    color: var(--gray);
    font-size: 13px;
}

.review-item h4 {
    font-size: 16px;
    color: var(--dark);
    margin-bottom: 6px;
}

.review-item p {
    color: var(--gray);
    font-size: 14px;
    line-height: 1.6;
}

.no-reviews {
    color: var(--gray);
    padding: 20px 0;
    font-size: 15px;
}

.add-review {
    margin-top: 35px;
    background: white;
    padding: 28px 30px;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
    border: 1px solid var(--gray-light);
}

.add-review h4 {
    font-size: 18px;
    font-weight: 600;
    color: var(--dark);
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.add-review h4 i {
    color: var(--primary);
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: var(--dark);
    margin-bottom: 6px;
}

.rating-input {
    display: flex;
    flex-direction: row-reverse;
    gap: 6px;
    justify-content: flex-end;
}

.rating-input input {
    display: none;
}

.rating-input label {
    font-size: 30px;
    color: #ddd;
    cursor: pointer;
    transition: var(--transition);
}

.rating-input input:checked ~ label,
.rating-input label:hover,
.rating-input label:hover ~ label {
    color: var(--warning);
}

.form-control {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid var(--gray-light);
    border-radius: 12px;
    font-size: 15px;
    transition: var(--transition);
    font-family: inherit;
    background: white;
    color: var(--dark);
}

.form-control:focus {
    border-color: var(--primary);
    outline: none;
    box-shadow: 0 0 0 4px rgba(74, 144, 217, 0.12);
}

textarea.form-control {
    resize: vertical;
    min-height: 100px;
}

/* Related products */
.related-products {
    margin-top: 40px;
    padding-top: 40px;
    border-top: 2px solid var(--gray-light);
}

.related-products h3 {
    font-size: 24px;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.related-products h3 i {
    color: var(--primary);
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 25px;
}

.product-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
    transition: var(--transition);
    border: 1px solid var(--gray-light);
}

.product-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 40px rgba(0,0,0,0.10);
    border-color: var(--primary-light);
}

.product-card .product-image {
    width: 100%;
    height: 180px;
    object-fit: cover;
    background: var(--gray-light);
    transition: var(--transition);
}

.product-card:hover .product-image {
    transform: scale(1.02);
}

.product-card .product-info {
    padding: 16px 18px 18px;
}

.product-card .product-info h4 {
    font-size: 0.95rem;
    font-weight: 600;
    margin-bottom: 4px;
    color: var(--dark);
}

.product-card .product-price {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--primary);
    margin-bottom: 10px;
}

.btn-sm {
    padding: 6px 16px;
    font-size: 0.8rem;
    border-radius: 60px;
}

/* Responsive */
@media (max-width: 992px) {
    .product-detail-grid {
        gap: 30px;
    }
    .product-main-image img {
        max-height: 350px;
    }
}

@media (max-width: 768px) {
    .product-wrapper {
        padding: 20px 0 40px;
    }
    .product-detail {
        padding: 20px 15px;
    }
    .product-detail-grid {
        grid-template-columns: 1fr;
        gap: 25px;
    }
    .product-info-section h1 {
        font-size: 24px;
    }
    .product-price-large {
        font-size: 28px;
    }
    .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        gap: 15px;
    }
    .product-card .product-image {
        height: 150px;
    }
}

@media (max-width: 480px) {
    .product-detail {
        padding: 15px 12px;
        border-radius: 16px;
    }
    .product-info-section h1 {
        font-size: 20px;
    }
    .product-price-large {
        font-size: 24px;
    }
    .quantity-control button {
        width: 36px;
        height: 36px;
        font-size: 16px;
    }
    .quantity-control input {
        width: 50px;
        height: 36px;
    }
    .btn-lg {
        padding: 12px 28px;
        font-size: 14px;
        width: 100%;
        justify-content: center;
    }
    .product-extra-actions {
        flex-direction: column;
    }
    .product-extra-actions .btn-outline {
        width: 100%;
        justify-content: center;
    }
    .products-grid {
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    .product-card .product-image {
        height: 130px;
    }
    .product-card .product-info {
        padding: 12px 14px 14px;
    }
    .product-card .product-info h4 {
        font-size: 0.85rem;
    }
    .product-card .product-price {
        font-size: 1rem;
    }
}
</style>

<div class="product-wrapper">
    <div class="product-container">
        <div class="product-detail">
            <!-- Fil d'Ariane -->
            <nav class="breadcrumb">
                <a href="index.php"><i class="fas fa-home"></i> Accueil</a>
                <span>›</span>
                <a href="products.php">Produits</a>
                <span>›</span>
                <span class="current"><?= htmlspecialchars($product['name']) ?></span>
            </nav>

            <div class="product-detail-grid">
                <!-- Image -->
                <div class="product-image-section">
                    <div class="product-main-image">
                        <img src="uploads/products/<?= $product['image_url'] ?: 'placeholder.jpg' ?>" 
                             alt="<?= htmlspecialchars($product['name']) ?>"
                             id="mainImage"
                             loading="lazy">
                    </div>
                </div>

                <!-- Informations -->
                <div class="product-info-section">
                    <h1><?= htmlspecialchars($product['name']) ?></h1>
                    
                    <?php if($product['brand']): ?>
                    <p class="product-brand">
                        <i class="fas fa-tag"></i> Marque : <?= htmlspecialchars($product['brand']) ?>
                    </p>
                    <?php endif; ?>

                    <!-- Avis -->
                    <div class="product-rating">
                        <div class="stars">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star <?= $i <= round($rating['average'] ?? 0) ? 'active' : '' ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <span>(<?= $rating['total'] ?? 0 ?> avis)</span>
                    </div>

                    <div class="product-price-large">
                        <?= formatPrice($product['price']) ?>
                        <?php if($product['compare_price']): ?>
                        <span class="old-price"><?= formatPrice($product['compare_price']) ?></span>
                        <?php endif; ?>
                    </div>

                    <?php if($product['prescription_required']): ?>
                    <div class="prescription-alert">
                        <i class="fas fa-prescription-bottle"></i>
                        Ce produit nécessite une ordonnance médicale.
                    </div>
                    <?php endif; ?>

                    <div class="product-stock-status">
                        <?php $status = getStockStatus($product['stock'], $product['min_stock']); ?>
                        <span class="stock-<?= $status['class'] ?>">
                            <i class="fas fa-circle"></i> <?= $status['label'] ?>
                        </span>
                    </div>

                    <div class="product-description">
                        <h4>Description</h4>
                        <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
                    </div>

                    <?php if($product['stock'] > 0): ?>
                    <form action="add_to_cart.php" method="POST" class="add-to-cart-form">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <div class="quantity-selector">
                            <label for="quantity">Quantité</label>
                            <div class="quantity-control">
                                <button type="button" onclick="changeQuantity(-1)" aria-label="Diminuer">−</button>
                                <input type="number" name="quantity" value="1" min="1" max="<?= $product['stock'] ?>" id="quantity">
                                <button type="button" onclick="changeQuantity(1)" aria-label="Augmenter">+</button>
                            </div>
                            <span class="stock-info">Stock : <?= $product['stock'] ?> unités</span>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-cart-plus"></i> Ajouter au panier
                        </button>
                    </form>
                    <?php else: ?>
                    <div class="out-of-stock-alert">
                        <i class="fas fa-times-circle"></i>
                        Produit actuellement en rupture de stock
                    </div>
                    <?php endif; ?>

                    <!-- Actions supplémentaires -->
                    <div class="product-extra-actions">
                        <?php if(isLoggedIn()): ?>
                        <button onclick="addToWishlist(<?= $product['id'] ?>)" class="btn btn-outline">
                            <i class="fas fa-heart"></i> Ajouter à ma liste
                        </button>
                        <?php endif; ?>
                        <a href="contact.php?product=<?= $product['id'] ?>" class="btn btn-outline">
                            <i class="fas fa-question-circle"></i> Poser une question
                        </a>
                    </div>
                </div>
            </div>

            <!-- Avis clients -->
            <div class="reviews-section">
                <h3><i class="fas fa-comments"></i> Avis clients</h3>
                
                <?php if(empty($reviews)): ?>
                <p class="no-reviews">Aucun avis pour ce produit pour le moment.</p>
                <?php else: ?>
                <?php foreach($reviews as $review): ?>
                <div class="review-item">
                    <div class="review-header">
                        <strong><?= htmlspecialchars($review['full_name']) ?></strong>
                        <div class="review-stars">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star <?= $i <= $review['rating'] ? 'active' : '' ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <span class="review-date"><?= timeAgo($review['created_at']) ?></span>
                    </div>
                    <?php if($review['title']): ?>
                    <h4><?= htmlspecialchars($review['title']) ?></h4>
                    <?php endif; ?>
                    <p><?= htmlspecialchars($review['comment']) ?></p>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>

                <?php if(isLoggedIn()): ?>
                <div class="add-review">
                    <h4><i class="fas fa-pen"></i> Donnez votre avis</h4>
                    <form method="POST" action="add_review.php">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <div class="form-group">
                            <label>Note</label>
                            <div class="rating-input">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                <input type="radio" name="rating" value="<?= $i ?>" id="star<?= $i ?>" required>
                                <label for="star<?= $i ?>"><i class="fas fa-star"></i></label>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Titre</label>
                            <input type="text" name="title" class="form-control" placeholder="Titre de votre avis">
                        </div>
                        <div class="form-group">
                            <label>Commentaire</label>
                            <textarea name="comment" class="form-control" rows="4" placeholder="Votre avis sur ce produit..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Publier mon avis
                        </button>
                    </form>
                </div>
                <?php endif; ?>
            </div>

            <!-- Produits similaires -->
            <?php if(!empty($related_products)): ?>
            <div class="related-products">
                <h3><i class="fas fa-sync-alt"></i> Produits similaires</h3>
                <div class="products-grid">
                    <?php foreach($related_products as $related): ?>
                    <div class="product-card">
                        <a href="product_detail.php?id=<?= $related['id'] ?>">
                            <img src="uploads/products/<?= $related['image_url'] ?: 'placeholder.jpg' ?>" 
                                 alt="<?= htmlspecialchars($related['name']) ?>"
                                 class="product-image"
                                 loading="lazy">
                        </a>
                        <div class="product-info">
                            <h4><?= htmlspecialchars($related['name']) ?></h4>
                            <div class="product-price"><?= formatPrice($related['price']) ?></div>
                            <a href="product_detail.php?id=<?= $related['id'] ?>" class="btn btn-primary btn-sm">
                                <i class="fas fa-eye"></i> Voir
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function changeQuantity(delta) {
    const input = document.getElementById('quantity');
    let value = parseInt(input.value) || 1;
    value += delta;
    const min = 1;
    const max = <?= $product['stock'] ?>;
    if (value < min) value = min;
    if (value > max) value = max;
    input.value = value;
}

function addToWishlist(productId) {
    fetch('ajax/add_to_wishlist.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ product_id: productId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('✅ Ajouté à votre liste de souhaits', 'success');
        } else {
            showNotification('⚠️ ' + (data.message || 'Erreur'), 'error');
        }
    })
    .catch(() => showNotification('❌ Erreur de connexion', 'error'));
}
</script>

<?php include 'includes/footer.php'; ?>