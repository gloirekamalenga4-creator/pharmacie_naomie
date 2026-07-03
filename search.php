<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$page_title = 'Résultats de recherche';
$query = isset($_GET['q']) ? sanitize($_GET['q']) : '';
$products = [];

if (!empty($query)) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE (p.name LIKE ? OR p.description LIKE ?) 
        AND p.is_active = 1 
        ORDER BY p.created_at DESC
    ");
    $search_term = "%$query%";
    $stmt->execute([$search_term, $search_term]);
    $products = $stmt->fetchAll();
}

include 'includes/header.php';
?>

<style>
/* ============================================================
   PAGE RECHERCHE - DESIGN MODERNE AVEC FOND DYNAMIQUE
   ============================================================ */
.search-wrapper {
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

.search-wrapper::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: 
        radial-gradient(circle at 10% 20%, rgba(255,255,255,0.05) 0%, transparent 50%),
        radial-gradient(circle at 90% 80%, rgba(255,255,255,0.05) 0%, transparent 50%);
    z-index: 0;
}

.search-wrapper::after {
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

.search-container {
    position: relative;
    z-index: 1;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.search-page h1 {
    font-size: 32px;
    font-weight: 700;
    color: white;
    margin-bottom: 30px;
    text-shadow: 0 4px 20px rgba(0,0,0,0.3);
    display: flex;
    align-items: center;
    gap: 12px;
}

.search-page h1 i {
    color: var(--accent);
}

.search-form {
    display: flex;
    gap: 12px;
    max-width: 700px;
    margin-bottom: 30px;
    background: rgba(255, 255, 255, 0.92);
    backdrop-filter: blur(10px);
    border-radius: 60px;
    padding: 4px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.15);
    border: 1px solid rgba(255,255,255,0.2);
}

.search-form input {
    flex: 1;
    padding: 16px 24px;
    border: none;
    border-radius: 60px 0 0 60px;
    font-size: 16px;
    background: transparent;
    color: var(--dark);
    font-family: inherit;
}

.search-form input:focus {
    outline: none;
}

.search-form input::placeholder {
    color: var(--gray);
}

.search-form button {
    padding: 16px 36px;
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    border: none;
    border-radius: 60px;
    cursor: pointer;
    transition: var(--transition);
    font-weight: 600;
    font-size: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 4px 15px rgba(74, 144, 217, 0.3);
}

.search-form button:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(74, 144, 217, 0.45);
}

.search-results-container {
    background: rgba(255, 255, 255, 0.88);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border-radius: 24px;
    padding: 30px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    border: 1px solid rgba(255,255,255,0.2);
}

.search-results-count {
    color: var(--gray);
    margin-bottom: 25px;
    font-size: 15px;
    padding: 8px 16px;
    background: var(--light);
    border-radius: 50px;
    display: inline-block;
}

.search-results-count strong {
    color: var(--dark);
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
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
    margin-bottom: 4px;
    color: var(--dark);
}

.product-info h3 a {
    color: var(--dark);
    text-decoration: none;
    transition: var(--transition);
}

.product-info h3 a:hover {
    color: var(--primary);
}

.product-category {
    font-size: 0.8rem;
    color: var(--gray);
    margin-bottom: 8px;
}

.product-category i {
    color: var(--primary-light);
    margin-right: 4px;
}

.product-price {
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--primary);
    margin-bottom: 12px;
}

.btn-sm {
    padding: 8px 18px;
    font-size: 0.85rem;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    border: none;
    border-radius: 60px;
    padding: 10px 20px;
    font-weight: 600;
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

/* Empty state */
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
    margin-bottom: 25px;
}

/* Responsive */
@media (max-width: 768px) {
    .search-wrapper {
        padding: 30px 0;
    }
    .search-page h1 {
        font-size: 24px;
    }
    .search-form {
        flex-direction: column;
        border-radius: 16px;
        padding: 8px;
        background: rgba(255, 255, 255, 0.95);
    }
    .search-form input {
        border-radius: 12px;
        padding: 14px 18px;
    }
    .search-form button {
        border-radius: 12px;
        justify-content: center;
        padding: 14px;
    }
    .search-results-container {
        padding: 20px 15px;
    }
    .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        gap: 15px;
    }
    .product-card .product-image {
        height: 160px;
    }
}

@media (max-width: 480px) {
    .search-page h1 {
        font-size: 20px;
    }
    .search-results-container {
        padding: 15px 12px;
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
    .btn-sm {
        font-size: 0.75rem;
        padding: 6px 14px;
    }
}
</style>

<div class="search-wrapper">
    <div class="search-container">
        <div class="search-page">
            <h1><i class="fas fa-search"></i> Recherche</h1>
            
            <form method="GET" class="search-form">
                <input type="text" name="q" placeholder="Rechercher un médicament, un produit..." 
                       value="<?= htmlspecialchars($query) ?>" required>
                <button type="submit">
                    <i class="fas fa-search"></i> Rechercher
                </button>
            </form>

            <div class="search-results-container">
                <?php if (!empty($query)): ?>
                <p class="search-results-count">
                    <i class="fas fa-cube"></i> <?= count($products) ?> résultat(s) pour "<strong><?= htmlspecialchars($query) ?></strong>"
                </p>

                <?php if(empty($products)): ?>
                <div class="empty-state">
                    <i class="fas fa-box-open"></i>
                    <h3>Aucun résultat trouvé</h3>
                    <p>Essayez avec d'autres mots-clés ou parcourez nos catégories</p>
                    <a href="products.php" class="btn btn-primary">
                        <i class="fas fa-box"></i> Voir tous les produits
                    </a>
                </div>
                <?php else: ?>
                <div class="products-grid">
                    <?php foreach($products as $product): ?>
                    <div class="product-card">
                        <a href="product_detail.php?id=<?= $product['id'] ?>">
                            <img src="uploads/products/<?= $product['image_url'] ?: 'placeholder.jpg' ?>" 
                                 alt="<?= htmlspecialchars($product['name']) ?>"
                                 class="product-image"
                                 loading="lazy">
                        </a>
                        <div class="product-info">
                            <h3>
                                <a href="product_detail.php?id=<?= $product['id'] ?>">
                                    <?= htmlspecialchars($product['name']) ?>
                                </a>
                            </h3>
                            <p class="product-category">
                                <i class="fas fa-tag"></i> <?= htmlspecialchars($product['category_name'] ?? 'Non catégorisé') ?>
                            </p>
                            <div class="product-price"><?= formatPrice($product['price']) ?></div>
                            <a href="product_detail.php?id=<?= $product['id'] ?>" class="btn btn-primary btn-sm">
                                <i class="fas fa-eye"></i> Voir détails
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-search"></i>
                    <h3>Que cherchez-vous ?</h3>
                    <p>Saisissez un mot-clé pour trouver des produits</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>