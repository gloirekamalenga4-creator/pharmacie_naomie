<?php
// ============================================================
// Endpoint AJAX d'ajout au panier (version améliorée)
// Utilisation : POST /add_to_cart.php (JSON)
// ============================================================

require_once '../config/database.php';
require_once '../includes/functions.php';

// Forcer les en-têtes JSON et CORS (si besoin)
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

// Vérifier la méthode HTTP
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée (POST requis)']);
    exit;
}

// Lire les données JSON envoyées
$input = json_decode(file_get_contents('php://input'), true);
if ($input === null) {
    echo json_encode(['success' => false, 'message' => 'Données JSON invalides']);
    exit;
}

$product_id = isset($input['product_id']) ? (int)$input['product_id'] : 0;
$quantity = isset($input['quantity']) ? max(1, (int)$input['quantity']) : 1;

// Valider le produit
if ($product_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID produit invalide']);
    exit;
}

$product = getProductById($product_id);
if (!$product) {
    echo json_encode(['success' => false, 'message' => 'Produit non trouvé']);
    exit;
}

if ($product['stock'] < $quantity) {
    echo json_encode(['success' => false, 'message' => 'Stock insuffisant (disponible : ' . $product['stock'] . ')']);
    exit;
}

// Ajouter au panier (si la fonction gère la session)
$result = addToCart($product_id, $quantity);
if ($result) {
    $cart_count = getCartCount();
    echo json_encode([
        'success' => true,
        'message' => 'Produit ajouté au panier',
        'cart_count' => $cart_count,
        'product_name' => $product['name'],
        'quantity' => $quantity
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Erreur interne lors de l\'ajout']);
}