<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$page_title = 'Nos produits';

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 12;
$offset = ($page - 1) * $limit;

// Filtres
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : null;
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Récupérer les produits
$products = getProducts($category_id, $limit, $offset);

// Compter le total pour la pagination
global $pdo;
if ($category_id) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE category_id = ? AND is_active = 1");
    $stmt->execute([$category_id]);
    $total = $stmt->fetchColumn();
} else {
    $stmt = $pdo->query("SELECT COUNT(*) FROM products WHERE is_active = 1");
    $total = $stmt->fetchColumn();
}

$total_pages = ceil($total / $limit);

// Récupérer les catégories pour le filtre
$categories = getCategories();

include 'includes/header.php';
?>

<style>
/* ============================================================
   PAGE PRODUITS - DESIGN MODERNE AVEC FOND DYNAMIQUE
   ============================================================ */
.products-wrapper {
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

.products-wrapper::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: 
        radial-gradient(circle at 10% 20%, rgba(255,255,255,0.05) 0%, transparent 50%),
        radial-gradient(circle at 90% 80%, rgba(255,255,255,0.05) 0%, transparent 50%);
    z-index: 0;
}

.products-wrapper::after {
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

.products-container {
    position: relative;
    z-index: 1;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.products-page {
    display: grid;
    grid-template-columns: 260px 1fr;
    gap: 30px;
}

/* Sidebar filtres */
.products-sidebar {
    position: sticky;
    top: 100px;
    align-self: start;
}

.filter-box {
    background: rgba(255, 255, 255, 0.92);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 28px 24px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    border: 1px solid rgba(255,255,255,0.2);
}

.filter-box h3 {
    font-size: 20px;
    margin-bottom: 25px;
    color: var(--dark);
    display: flex;
    align-items: center;
    gap: 10px;
}

.filter-box h3 i {
    color: var(--primary);
}

.filter-group {
    margin-bottom: 25px;
}

.filter-group h4 {
    font-size: 13px;
    color: var(--gray);
    margin-bottom: 12px;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    font-weight: 600;
}

.filter-group ul {
    list-style: none;
    padding: 0;
}

.filter-group ul li {
    margin-bottom: 4px;
}

.filter-group ul li a {
    display: block;
    padding: 10px 14px;
    border-radius: 10px;
    color: var(--dark);
    transition: var(--transition);
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
}

.filter-group ul li a:hover {
    background: var(--light);
    color: var(--primary);
    padding-left: 18px;
}

.filter-group ul li a.active {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    box-shadow: 0 4px 15px rgba(74, 144, 217, 0.3);
}

/* Contenu produits */
.products-content {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border-radius: 24px;
    padding: 30px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.1);
    border: 1px solid rgba(255,255,255,0.2);
}

.products-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    flex-wrap: wrap;
    gap: 15px;
}

.products-header h2 {
    font-size: 26px;
    color: var(--dark);
    font-weight: 700;
}

.products-header h2 i {
    color: var(--primary);
    margin-right: 10px;
}

.products-header p {
    color: var(--gray);
    font-size: 15px;
    background: var(--light);
    padding: 6px 16px;
    border-radius: 50px;
    font-weight: 500;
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

.product-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    padding: 4px 14px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 700;
    z-index: 2;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.product-badge:not(.out-of-stock) {
    background: var(--accent);
    color: var(--dark);
}

.product-badge.out-of-stock {
    background: var(--danger);
    color: white;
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
    padding: 20px;
}

.product-info h3 {
    font-size: 1rem;
    margin-bottom: 4px;
    font-weight: 600;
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
    margin-bottom: 8px;
}

.old-price {
    font-size: 0.9rem;
    color: var(--gray);
    text-decoration: line-through;
    font-weight: 400;
    margin-left: 10px;
}

.prescription-badge {
    font-size: 0.75rem;
    color: var(--warning);
    margin-bottom: 12px;
}

.prescription-badge i {
    margin-right: 4px;
}

.product-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 4px;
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
}

.btn-secondary {
    background: var(--gray);
    color: white;
    border: none;
    border-radius: 60px;
    padding: 8px 18px;
    font-weight: 600;
    font-size: 0.85rem;
    cursor: not-allowed;
    opacity: 0.6;
}

.btn-outline {
    background: transparent;
    border: 2px solid var(--gray-light);
    border-radius: 60px;
    padding: 8px 16px;
    font-weight: 500;
    font-size: 0.85rem;
    color: var(--dark);
    transition: var(--transition);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn-outline:hover {
    border-color: var(--primary);
    color: var(--primary);
    background: var(--light);
}

/* Pagination */
.pagination {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin-top: 35px;
}

.page-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 44px;
    height: 44px;
    padding: 0 16px;
    border-radius: 12px;
    background: white;
    color: var(--dark);
    text-decoration: none;
    transition: var(--transition);
    border: 1px solid var(--gray-light);
    font-weight: 500;
}

.page-link:hover {
    background: var(--primary);
    color: white;
    border-color: var(--primary);
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(74, 144, 217, 0.25);
}

.page-link.active {
    background: var(--primary);
    color: white;
    border-color: var(--primary);
    box-shadow: 0 4px 15px rgba(74, 144, 217, 0.3);
}

/* Empty state */
.empty-state {
    text-align: center;
    padding: 80px 20px;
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
}

/* Responsive */
@media (max-width: 992px) {
    .products-page {
        grid-template-columns: 1fr;
    }
    .products-sidebar {
        position: static;
        margin-bottom: 20px;
    }
    .products-content {
        padding: 20px;
    }
}

@media (max-width: 768px) {
    .products-header {
        flex-direction: column;
        align-items: flex-start;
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
    .products-wrapper {
        padding: 20px 0;
    }
    .products-content {
        padding: 15px;
        border-radius: 16px;
    }
    .products-grid {
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    .product-info {
        padding: 12px;
    }
    .product-card .product-image {
        height: 130px;
    }
    .product-price {
        font-size: 1rem;
    }
    .btn-primary, .btn-outline {
        font-size: 0.75rem;
        padding: 6px 12px;
    }
}
</style>

<div class="products-wrapper">
    <div class="products-container">
        <div class="products-page">
            <!-- Sidebar Filtres -->
            <aside class="products-sidebar">
                <div class="filter-box">
                    <h3><i class="fas fa-filter"></i> Filtrer</h3>
                    
                    <div class="filter-group">
                        <h4>Catégories</h4>
                        <ul>
                            <li>
                                <a href="products.php" class="<?= !$category_id ? 'active' : '' ?>">
                                    <i class="fas fa-th-list"></i> Tous les produits
                                </a>
                            </li>
                            <?php foreach($categories as $cat): ?>
                            <li>
                                <a href="?category=<?= $cat['id'] ?>" class="<?= $category_id == $cat['id'] ? 'active' : '' ?>">
                                    <i class="fas fa-tag"></i> <?= htmlspecialchars($cat['name']) ?>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </aside>

            <!-- Liste des produits -->
            <div class="products-content">
                <div class="products-header">
                    <h2><i class="fas fa-boxes"></i> Nos produits</h2>
                    <p><i class="fas fa-cube"></i> <?= $total ?> produit(s)</p>
                </div>

                <?php if (empty($products)): ?>
                <div class="empty-state">
                    <i class="fas fa-box-open"></i>
                    <h3>Aucun produit trouvé</h3>
                    <p>Essayez de modifier vos filtres ou revenez plus tard.</p>
                </div>
                <?php else: ?>
                <div class="products-grid">
                    <?php foreach($products as $product): ?>
                    <div class="product-card">
                        <?php if($product['is_featured']): ?>
                        <span class="product-badge">En vedette</span>
                        <?php endif; ?>
                        
                        <?php if($product['stock'] <= 0): ?>
                        <span class="product-badge out-of-stock">Rupture</span>
                        <?php endif; ?>
                        
                        <a href="product_detail.php?id=<?= $product['id'] ?>">
                            <img src="uploads/products/<?= $product['image_url'] ?: 'placeholder.jpg' ?>" 
                                 alt="<?= htmlspecialchars($product['name']) ?>"
                                 class="product-image">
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
                            <div class="product-price">
                                <?= formatPrice($product['price']) ?>
                                <?php if($product['compare_price']): ?>
                                <span class="old-price"><?= formatPrice($product['compare_price']) ?></span>
                                <?php endif; ?>
                            </div>
                            
                            <?php if($product['prescription_required']): ?>
                            <p class="prescription-badge">
                                <i class="fas fa-prescription-bottle"></i> Ordonnance requise
                            </p>
                            <?php endif; ?>
                            
                            <div class="product-actions">
                                <?php if($product['stock'] > 0): ?>
                                <button onclick="addToCart(<?= $product['id'] ?>)" class="btn btn-primary">
                                    <i class="fas fa-cart-plus"></i> Ajouter
                                </button>
                                <?php else: ?>
                                <button class="btn-secondary" disabled>Rupture</button>
                                <?php endif; ?>
                                
                                <a href="product_detail.php?id=<?= $product['id'] ?>" class="btn-outline">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if($total_pages > 1): ?>
                <div class="pagination">
                    <?php if($page > 1): ?>
                    <a href="?page=<?= $page-1 ?>&category=<?= $category_id ?>" class="page-link">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                    <?php endif; ?>
                    
                    <?php for($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?page=<?= $i ?>&category=<?= $category_id ?>" 
                       class="page-link <?= $i == $page ? 'active' : '' ?>">
                        <?= $i ?>
                    </a>
                    <?php endfor; ?>
                    
                    <?php if($page < $total_pages): ?>
                    <a href="?page=<?= $page+1 ?>&category=<?= $category_id ?>" class="page-link">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>