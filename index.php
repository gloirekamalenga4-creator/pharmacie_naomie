<?php
/**
 * Page d'accueil du site e-commerce pharmaceutique.
 * Version avec fond et design modernisés (palette douce et professionnelle)
 */

// Inclusion des fichiers de configuration et fonctions
require_once 'config/database.php';
require_once 'includes/functions.php';

try {
    if (!isset($pdo) || !$pdo instanceof PDO) {
        throw new Exception('Erreur de connexion à la base de données.');
    }

    $stmtCategories = $pdo->query("SELECT * FROM categories WHERE is_active = 1 ORDER BY name");
    $categories = $stmtCategories->fetchAll(PDO::FETCH_ASSOC);

    $stmtFeatured = $pdo->query("
        SELECT * FROM products 
        WHERE is_featured = 1 AND is_active = 1 
        ORDER BY created_at DESC 
        LIMIT 8
    ");
    $featured_products = $stmtFeatured->fetchAll(PDO::FETCH_ASSOC);

    $stmtNew = $pdo->query("
        SELECT * FROM products 
        WHERE is_active = 1 
        ORDER BY created_at DESC 
        LIMIT 8
    ");
    $new_products = $stmtNew->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    error_log('Erreur sur la page d\'accueil : ' . $e->getMessage());
    $error_message = 'Une erreur technique est survenue. Veuillez réessayer ultérieurement.';
}

include 'includes/header.php';
?>

<style>
/* ============================================================
   PALETTE MODERNISÉE - Version douce et professionnelle
   ============================================================ */
:root {
    --primary: #4a90d9;
    --primary-dark: #2c5f8a;
    --primary-light: #7ab7ef;
    --secondary: #2ecc71;
    --secondary-light: #82e0aa;
    --accent: #f39c12;
    --accent-light: #f7dc6f;
    --danger: #e74c3c;
    --success: #27ae60;
    --warning: #f1c40f;
    --dark: #2c3e50;
    --light: #f8f9fa;
    --gray: #7f8c8d;
    --gray-light: #ecf0f1;
    --shadow: 0 4px 20px rgba(0,0,0,0.06);
    --shadow-hover: 0 8px 40px rgba(0,0,0,0.12);
    --radius: 16px;
    --transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

/* ============================================================
   SECTION HERO - Nouveau fond avec dégradé et formes
   ============================================================ */
.hero {
    background: linear-gradient(145deg, #1a2a6c, #b21f1f, #fdbb2d);
    background-size: 400% 400%;
    animation: gradientShift 15s ease infinite;
    color: white;
    padding: 100px 0;
    text-align: center;
    position: relative;
    overflow: hidden;
    min-height: 500px;
    display: flex;
    align-items: center;
    justify-content: center;
}

@keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" opacity="0.1"><path d="M20,20 Q40,0 60,20 T100,20 V100 H0 Z" fill="white"/></svg>') repeat;
    background-size: 300px 300px;
    opacity: 0.2;
}

.hero::after {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    border-radius: 50%;
}

.hero-content {
    position: relative;
    z-index: 2;
    max-width: 800px;
    margin: 0 auto;
    padding: 0 20px;
}

.hero h1 {
    font-size: 3.8rem;
    font-weight: 800;
    margin-bottom: 20px;
    text-shadow: 0 4px 20px rgba(0,0,0,0.3);
    letter-spacing: -0.5px;
}

.hero p {
    font-size: 1.3rem;
    max-width: 600px;
    margin: 0 auto 35px;
    opacity: 0.95;
    line-height: 1.7;
    text-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.hero-buttons {
    display: flex;
    gap: 20px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-primary {
    background: white;
    color: var(--dark);
    padding: 16px 36px;
    border: none;
    border-radius: 60px;
    font-weight: 700;
    font-size: 1.1rem;
    transition: var(--transition);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
}

.btn-primary:hover {
    transform: translateY(-4px) scale(1.02);
    box-shadow: 0 12px 35px rgba(0,0,0,0.3);
    background: #f8f9fa;
    color: var(--primary);
}

.btn-outline-light {
    background: transparent;
    color: white;
    border: 2px solid rgba(255,255,255,0.8);
    padding: 14px 30px;
    border-radius: 60px;
    font-weight: 600;
    font-size: 1.1rem;
    transition: var(--transition);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    backdrop-filter: blur(4px);
}

.btn-outline-light:hover {
    background: white;
    color: var(--primary);
    border-color: white;
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(255,255,255,0.2);
}

/* ============================================================
   STATISTIQUES - Carte avec fond subtil
   ============================================================ */
.stats {
    padding: 60px 0;
    background: #ffffff;
    margin: -40px 20px 0;
    border-radius: 40px 40px 0 0;
    position: relative;
    z-index: 3;
    box-shadow: 0 -10px 40px rgba(0,0,0,0.05);
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 30px;
    text-align: center;
}

.stat-item {
    padding: 20px;
    border-radius: var(--radius);
    transition: var(--transition);
    background: var(--light);
    border: 1px solid var(--gray-light);
}

.stat-item:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-hover);
    background: white;
    border-color: var(--primary-light);
}

.stat-item i {
    font-size: 3rem;
    color: var(--primary);
    margin-bottom: 12px;
    display: inline-block;
    transition: var(--transition);
}

.stat-item:hover i {
    transform: scale(1.1) rotate(-5deg);
    color: var(--accent);
}

.stat-item h3 {
    font-size: 2.2rem;
    color: var(--dark);
    font-weight: 700;
    margin: 5px 0;
}

.stat-item p {
    color: var(--gray);
    font-weight: 500;
}

/* ============================================================
   CATÉGORIES - Design épuré avec ombres
   ============================================================ */
.categories-section {
    padding: 80px 0 60px;
    background: var(--light);
    position: relative;
}

.categories-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 6px;
    background: linear-gradient(90deg, var(--primary), var(--accent), var(--secondary));
}

.section-header {
    text-align: center;
    margin-bottom: 50px;
}

.section-header h2 {
    font-size: 2.4rem;
    color: var(--dark);
    font-weight: 700;
    position: relative;
    display: inline-block;
}

.section-header h2::after {
    content: '';
    position: absolute;
    bottom: -8px;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 4px;
    background: var(--accent);
    border-radius: 4px;
}

.section-header p {
    color: var(--gray);
    margin-top: 15px;
    font-size: 1.1rem;
}

.categories-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 25px;
}

.category-card {
    background: white;
    padding: 35px 20px 25px;
    border-radius: var(--radius);
    text-align: center;
    box-shadow: var(--shadow);
    transition: var(--transition);
    border: 1px solid transparent;
    text-decoration: none;
    color: inherit;
    display: block;
    position: relative;
    overflow: hidden;
}

.category-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary), var(--accent));
    opacity: 0;
    transition: var(--transition);
}

.category-card:hover::before {
    opacity: 1;
}

.category-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-hover);
    border-color: var(--primary-light);
}

.category-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(145deg, var(--primary-light), var(--primary));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 18px;
    color: white;
    font-size: 2rem;
    transition: var(--transition);
}

.category-card:hover .category-icon {
    transform: scale(1.1) rotate(-8deg);
    background: linear-gradient(145deg, var(--accent), var(--primary));
}

.category-card h3 {
    font-size: 1.1rem;
    margin-bottom: 5px;
    color: var(--dark);
    font-weight: 600;
}

.category-card p {
    font-size: 0.85rem;
    color: var(--gray);
    line-height: 1.4;
}

/* ============================================================
   PRODUITS - Cartes modernes avec hover 3D
   ============================================================ */
.products-section {
    padding: 80px 0 60px;
    background: white;
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
    gap: 30px;
}

.product-card {
    background: white;
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: var(--shadow);
    transition: var(--transition);
    border: 1px solid var(--gray-light);
    position: relative;
    perspective: 1000px;
}

.product-card:hover {
    transform: translateY(-10px) scale(1.01);
    box-shadow: var(--shadow-hover);
    border-color: var(--primary-light);
}

.product-badge {
    position: absolute;
    top: 15px;
    left: 15px;
    background: var(--accent);
    color: var(--dark);
    padding: 5px 16px;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 700;
    z-index: 2;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: 0 4px 12px rgba(243, 156, 18, 0.3);
}

.product-image {
    width: 100%;
    height: 240px;
    object-fit: cover;
    background: var(--gray-light);
    transition: var(--transition);
}

.product-card:hover .product-image {
    transform: scale(1.03);
}

.product-info {
    padding: 22px;
}

.product-info h3 {
    font-size: 1.05rem;
    margin-bottom: 6px;
    color: var(--dark);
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

.product-desc {
    font-size: 0.85rem;
    color: var(--gray);
    margin-bottom: 12px;
    line-height: 1.5;
}

.product-price {
    font-size: 1.4rem;
    font-weight: 700;
    color: var(--primary);
    margin-bottom: 15px;
}

.old-price {
    font-size: 1rem;
    color: var(--gray);
    text-decoration: line-through;
    font-weight: 400;
    margin-left: 10px;
}

.product-actions {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.btn-success {
    background: var(--secondary);
    color: white;
    border: none;
    border-radius: 60px;
    padding: 10px 20px;
    font-weight: 600;
    transition: var(--transition);
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 0.9rem;
}

.btn-success:hover {
    background: #219a52;
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(46, 204, 113, 0.35);
    color: white;
}

.text-center {
    text-align: center;
}
.text-muted {
    color: var(--gray);
}

/* ============================================================
   RESPONSIVE ADAPTÉ
   ============================================================ */
@media (max-width: 992px) {
    .hero h1 { font-size: 2.8rem; }
    .hero { padding: 80px 0; }
}

@media (max-width: 768px) {
    .hero h1 { font-size: 2rem; }
    .hero p { font-size: 1rem; }
    .stats-grid { grid-template-columns: 1fr 1fr; }
    .categories-grid { grid-template-columns: 1fr 1fr; }
    .products-grid { grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); }
    .stats { margin: -20px 10px 0; border-radius: 30px 30px 0 0; }
}

@media (max-width: 480px) {
    .hero { padding: 60px 0; min-height: 400px; }
    .hero h1 { font-size: 1.6rem; }
    .stats-grid { grid-template-columns: 1fr 1fr; gap: 15px; }
    .categories-grid { grid-template-columns: 1fr 1fr; gap: 15px; }
    .products-grid { grid-template-columns: 1fr 1fr; gap: 15px; }
    .product-image { height: 160px; }
    .product-info { padding: 15px; }
    .btn { padding: 8px 14px; font-size: 0.8rem; }
}
</style>

<!-- Section Héro avec animation de fond -->
<section class="hero">
    <div class="hero-content">
        <h1>Votre Santé Est Notre Priorité</h1>
        <p>Découvrez notre gamme complète de médicaments et produits de parapharmacie en ligne</p>
        <div class="hero-buttons">
            <a href="products.php" class="btn btn-primary btn-lg">
                <i class="fas fa-shopping-bag"></i> Commander maintenant
            </a>
            <a href="#categories" class="btn btn-outline-light btn-lg">
                <i class="fas fa-search"></i> Explorer
            </a>
        </div>
    </div>
</section>

<!-- Statistiques avec cartes hover -->
<section class="stats">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fas fa-medal"></i>
                <h3>5+</h3>
                <p>Années d'expérience</p>
            </div>
            <div class="stat-item">
                <i class="fas fa-boxes"></i>
                <h3>1000+</h3>
                <p>Produits disponibles</p>
            </div>
            <div class="stat-item">
                <i class="fas fa-users"></i>
                <h3>2000+</h3>
                <p>Clients satisfaits</p>
            </div>
            <div class="stat-item">
                <i class="fas fa-truck"></i>
                <h3>24h</h3>
                <p>Livraison rapide</p>
            </div>
        </div>
    </div>
</section>

<!-- Catégories avec design amélioré -->
<section id="categories" class="categories-section">
    <div class="container">
        <div class="section-header">
            <h2>Nos Catégories</h2>
            <p>Découvrez tous nos produits par catégorie</p>
        </div>
        <div class="categories-grid">
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $category): ?>
                    <a href="products.php?category=<?= (int)$category['id'] ?>" class="category-card">
                        <div class="category-icon">
                            <i class="fas <?= htmlspecialchars($category['icon'] ?? 'fa-tag', ENT_QUOTES, 'UTF-8') ?>"></i>
                        </div>
                        <h3><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <p><?= htmlspecialchars(substr($category['description'] ?? '', 0, 60), ENT_QUOTES, 'UTF-8') ?>...</p>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center">Aucune catégorie disponible pour le moment.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Produits en vedette avec cartes 3D -->
<section class="products-section">
    <div class="container">
        <div class="section-header">
            <h2>Produits en Vedette</h2>
            <p>Les produits les plus populaires de notre pharmacie</p>
        </div>
        <div class="products-grid">
            <?php if (!empty($featured_products)): ?>
                <?php foreach ($featured_products as $product): ?>
                    <div class="product-card">
                        <div class="product-badge">En vedette</div>
                        <img src="uploads/products/<?= htmlspecialchars($product['image_url'] ?: 'placeholder.jpg', ENT_QUOTES, 'UTF-8') ?>" 
                             alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>" 
                             class="product-image"
                             loading="lazy">
                        <div class="product-info">
                            <h3><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p class="product-desc">
                                <?= htmlspecialchars(substr($product['short_description'] ?? $product['description'] ?? '', 0, 60), ENT_QUOTES, 'UTF-8') ?>...
                            </p>
                            <div class="product-price">
                                <?= formatPrice($product['price']) ?>
                                <?php if (!empty($product['compare_price']) && $product['compare_price'] > $product['price']): ?>
                                    <span class="old-price"><?= formatPrice($product['compare_price']) ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="product-actions">
                                <a href="product_detail.php?id=<?= (int)$product['id'] ?>" class="btn btn-primary btn-sm">Voir</a>
                                <button onclick="addToCart(<?= (int)$product['id'] ?>)" class="btn btn-success btn-sm">
                                    <i class="fas fa-cart-plus"></i> Ajouter
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center">Aucun produit en vedette pour le moment.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php
include 'includes/footer.php';
?>