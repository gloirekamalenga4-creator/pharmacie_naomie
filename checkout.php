<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$page_title = 'Validation de commande';

if (!isLoggedIn()) {
    $_SESSION['redirect_after_login'] = 'checkout.php';
    $_SESSION['error'] = 'Veuillez vous connecter pour passer commande';
    header('Location: login.php');
    exit();
}

$cart_items = getCartItems();
$total = getCartTotal();

if (empty($cart_items)) {
    header('Location: cart.php');
    exit();
}

$user = getUserById($_SESSION['user_id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shipping_address = sanitize($_POST['shipping_address']);
    $payment_method = sanitize($_POST['payment_method']);
    $mobile_number = sanitize($_POST['mobile_number'] ?? '');
    $notes = sanitize($_POST['notes'] ?? '');
    
    if (empty($shipping_address)) {
        $_SESSION['error'] = 'Veuillez renseigner votre adresse de livraison';
    } elseif ($payment_method === 'mobile_money' && empty($mobile_number)) {
        $_SESSION['error'] = 'Veuillez renseigner votre numéro de téléphone Mobile Money';
    } else {
        $order_number = createOrder(
            $_SESSION['user_id'],
            $total + calculateShipping(getCartSubtotal()),
            $shipping_address,
            $payment_method
        );
        
        if ($order_number) {
            // Optionnel : enregistrer le numéro mobile dans une table ou note de commande
            // Pour l'exemple, on stocke dans la session ou on l'ajoute aux notes
            if ($payment_method === 'mobile_money') {
                // Ajouter le numéro aux notes de la commande
                $notes = "Mobile Money: $mobile_number\n" . $notes;
                // Mettre à jour les notes de la commande (si votre fonction createOrder supporte les notes)
                // Sinon, vous pouvez stocker dans une table séparée ou session
                // Pour simplifier, on le stocke dans session pour l'affichage
                $_SESSION['mobile_number'] = $mobile_number;
            }
            
            // Mettre à jour les notes de la commande
            global $pdo;
            $stmt = $pdo->prepare("UPDATE orders SET notes = ? WHERE order_number = ?");
            $stmt->execute([$notes, $order_number]);
            
            $_SESSION['order_number'] = $order_number;
            header('Location: order_confirmation.php');
            exit();
        } else {
            $_SESSION['error'] = 'Une erreur est survenue lors de la validation de votre commande';
        }
    }
}

include 'includes/header.php';
?>

<style>
/* ============================================================
   PAGE CHECKOUT - DESIGN MODERNE AVEC FOND DYNAMIQUE
   ============================================================ */
.checkout-wrapper {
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

.checkout-wrapper::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: 
        radial-gradient(circle at 10% 20%, rgba(255,255,255,0.05) 0%, transparent 50%),
        radial-gradient(circle at 90% 80%, rgba(255,255,255,0.05) 0%, transparent 50%);
    z-index: 0;
}

.checkout-wrapper::after {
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

.checkout-container {
    position: relative;
    z-index: 1;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.checkout-page h1 {
    font-size: 32px;
    font-weight: 700;
    color: white;
    margin-bottom: 30px;
    text-shadow: 0 4px 20px rgba(0,0,0,0.3);
    display: flex;
    align-items: center;
    gap: 12px;
}

.checkout-page h1 i {
    color: var(--accent);
}

.checkout-content {
    background: rgba(255, 255, 255, 0.88);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border-radius: 24px;
    padding: 30px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    border: 1px solid rgba(255,255,255,0.2);
}

.checkout-grid {
    display: grid;
    grid-template-columns: 1fr 380px;
    gap: 30px;
}

/* Formulaire */
.checkout-form {
    background: rgba(255, 255, 255, 0.6);
    border-radius: 16px;
    padding: 28px;
    border: 1px solid rgba(255,255,255,0.3);
}

.checkout-form h3 {
    font-size: 20px;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.checkout-form h3 i {
    color: var(--primary);
}

.form-group {
    margin-bottom: 22px;
}

.form-group label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: var(--dark);
    margin-bottom: 5px;
}

.form-control {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid var(--gray-light);
    border-radius: 12px;
    font-size: 15px;
    transition: var(--transition);
    background: white;
    color: var(--dark);
    font-family: inherit;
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

/* Méthodes de paiement */
.payment-methods {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.payment-option {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 16px;
    border: 2px solid var(--gray-light);
    border-radius: 12px;
    cursor: pointer;
    transition: var(--transition);
    background: white;
}

.payment-option:hover {
    border-color: var(--primary-light);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.04);
}

.payment-option input[type="radio"] {
    display: none;
}

.payment-option:has(input:checked) {
    border-color: var(--primary);
    background: rgba(74, 144, 217, 0.04);
    box-shadow: 0 0 0 3px rgba(74, 144, 217, 0.08);
}

.payment-option i {
    font-size: 22px;
    color: var(--primary);
    width: 28px;
    text-align: center;
}

.payment-option span {
    font-size: 14px;
    font-weight: 500;
    color: var(--dark);
}

/* Champ numéro Mobile Money (caché par défaut) */
#mobile_number_group {
    display: none;
    margin-top: 10px;
    padding: 15px;
    background: rgba(0,0,0,0.02);
    border-radius: 12px;
    border: 1px dashed var(--gray-light);
}

#mobile_number_group label i {
    color: var(--primary);
}

/* Alertes */
.alert {
    padding: 14px 18px;
    border-radius: 12px;
    margin-bottom: 20px;
    font-size: 14px;
    font-weight: 500;
}

.alert-danger {
    background: #fde8e8;
    color: #a94442;
    border: 1px solid #f5c6cb;
}

/* Boutons */
.form-actions {
    display: flex;
    gap: 15px;
    margin-top: 25px;
    flex-wrap: wrap;
}

.btn-success {
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
    border: none;
    border-radius: 60px;
    padding: 12px 32px;
    font-weight: 600;
    font-size: 15px;
    transition: var(--transition);
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 6px 20px rgba(40, 167, 69, 0.3);
}

.btn-success:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(40, 167, 69, 0.45);
    color: white;
}

.btn-secondary {
    background: var(--gray);
    color: white;
    border: none;
    border-radius: 60px;
    padding: 12px 28px;
    font-weight: 600;
    font-size: 15px;
    transition: var(--transition);
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
}

.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-3px);
    color: white;
}

/* Récapitulatif */
.checkout-summary {
    background: rgba(255, 255, 255, 0.6);
    border-radius: 16px;
    padding: 25px;
    border: 1px solid rgba(255,255,255,0.3);
    position: sticky;
    top: 100px;
    align-self: start;
}

.checkout-summary h3 {
    font-size: 18px;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.checkout-summary h3 i {
    color: var(--primary);
}

.summary-item {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    font-size: 14px;
    color: var(--dark);
    border-bottom: 1px solid rgba(0,0,0,0.06);
}

.summary-item:last-child {
    border-bottom: none;
}

.summary-divider {
    border-top: 2px solid rgba(0,0,0,0.06);
    margin: 16px 0;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    font-size: 14px;
    color: var(--dark);
}

.summary-row.total {
    font-size: 20px;
    font-weight: 700;
    border-top: 2px solid rgba(0,0,0,0.06);
    padding-top: 16px;
    margin-top: 12px;
}

.summary-row.total span:last-child {
    color: var(--primary);
}

/* Responsive */
@media (max-width: 992px) {
    .checkout-grid {
        grid-template-columns: 1fr;
        gap: 25px;
    }
    .checkout-summary {
        position: static;
    }
}

@media (max-width: 768px) {
    .checkout-wrapper {
        padding: 30px 0;
    }
    .checkout-page h1 {
        font-size: 24px;
    }
    .checkout-content {
        padding: 20px 15px;
    }
    .checkout-form {
        padding: 20px 16px;
    }
    .payment-methods {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 480px) {
    .checkout-wrapper {
        padding: 20px 0;
    }
    .checkout-page h1 {
        font-size: 20px;
    }
    .checkout-content {
        padding: 15px 12px;
        border-radius: 16px;
    }
    .checkout-form {
        padding: 16px 12px;
    }
    .form-actions {
        flex-direction: column;
    }
    .form-actions .btn {
        width: 100%;
        justify-content: center;
        padding: 12px;
    }
    .checkout-summary {
        padding: 18px 14px;
    }
    .summary-row.total {
        font-size: 18px;
    }
}
</style>

<div class="checkout-wrapper">
    <div class="checkout-container">
        <div class="checkout-page">
            <h1><i class="fas fa-check-circle"></i> Validation de commande</h1>

            <div class="checkout-content">
                <div class="checkout-grid">
                    <!-- Formulaire -->
                    <div class="checkout-form">
                        <h3><i class="fas fa-truck"></i> Informations de livraison</h3>
                        
                        <?php if(isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger"><?= $_SESSION['error'] ?></div>
                        <?php unset($_SESSION['error']); ?>
                        <?php endif; ?>
                        
                        <form method="POST" id="checkoutForm">
                            <div class="form-group">
                                <label>Adresse de livraison *</label>
                                <textarea name="shipping_address" class="form-control" rows="4" required><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label>Mode de paiement *</label>
                                <div class="payment-methods" id="paymentMethods">
                                    <label class="payment-option">
                                        <input type="radio" name="payment_method" value="card" checked>
                                        <i class="fas fa-credit-card"></i>
                                        <span>Carte bancaire</span>
                                    </label>
                                    <label class="payment-option">
                                        <input type="radio" name="payment_method" value="mobile_money" id="mobileMoneyRadio">
                                        <i class="fas fa-mobile-alt"></i>
                                        <span>Mobile Money</span>
                                    </label>
                                    <label class="payment-option">
                                        <input type="radio" name="payment_method" value="paypal">
                                        <i class="fab fa-paypal"></i>
                                        <span>PayPal</span>
                                    </label>
                                    <label class="payment-option">
                                        <input type="radio" name="payment_method" value="transfer">
                                        <i class="fas fa-university"></i>
                                        <span>Virement bancaire</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Champ numéro Mobile Money (caché par défaut) -->
                            <div id="mobile_number_group" class="form-group">
                                <label><i class="fas fa-phone"></i> Numéro de téléphone Mobile Money *</label>
                                <input type="tel" name="mobile_number" id="mobile_number" class="form-control" placeholder="+225 XX XX XX XX">
                            </div>
                            
                            <div class="form-group">
                                <label>Notes (optionnel)</label>
                                <textarea name="notes" class="form-control" rows="3" placeholder="Instructions particulières..."></textarea>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-check-circle"></i> Confirmer ma commande
                                </button>
                                <a href="cart.php" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Retour au panier
                                </a>
                            </div>
                        </form>
                    </div>

                    <!-- Résumé -->
                    <div class="checkout-summary">
                        <h3><i class="fas fa-receipt"></i> Récapitulatif</h3>
                        
                        <?php foreach($cart_items as $item): ?>
                        <div class="summary-item">
                            <span><?= htmlspecialchars($item['name']) ?> × <?= $item['quantity'] ?></span>
                            <span><?= formatPrice($item['price'] * $item['quantity']) ?></span>
                        </div>
                        <?php endforeach; ?>
                        
                        <div class="summary-divider"></div>
                        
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
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const mobileGroup = document.getElementById('mobile_number_group');
    const mobileRadio = document.getElementById('mobileMoneyRadio');
    const mobileInput = document.getElementById('mobile_number');

    // Fonction pour afficher/masquer le champ
    function toggleMobileField() {
        if (mobileRadio.checked) {
            mobileGroup.style.display = 'block';
            mobileInput.setAttribute('required', 'required');
        } else {
            mobileGroup.style.display = 'none';
            mobileInput.removeAttribute('required');
        }
    }

    // Initialiser au chargement
    toggleMobileField();

    // Écouter les changements sur les radios
    const radios = document.querySelectorAll('input[name="payment_method"]');
    radios.forEach(function(radio) {
        radio.addEventListener('change', function() {
            toggleMobileField();
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>