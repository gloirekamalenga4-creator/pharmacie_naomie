<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$page_title = 'Contact';
$success = '';
$error = '';

// Récupérer les infos de l'utilisateur connecté de manière sécurisée
$user_name = '';
$user_email = '';

if (isLoggedIn()) {
    $user = getUserById($_SESSION['user_id']);
    if ($user) {
        $user_name = $user['full_name'];
        $user_email = $user['email'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $subject = sanitize($_POST['subject']);
    $message = sanitize($_POST['message']);
    
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = 'Tous les champs sont requis';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email invalide';
    } else {
        $to = SITE_EMAIL;
        $body = "Nom: $name\n";
        $body .= "Email: $email\n";
        $body .= "Sujet: $subject\n\n";
        $body .= "Message:\n$message";
        
        $headers = "From: $email\r\n";
        $headers .= "Reply-To: $email\r\n";
        
        if (mail($to, $subject, $body, $headers)) {
            $success = 'Votre message a été envoyé avec succès. Nous vous répondrons dans les plus brefs délais.';
        } else {
            $error = 'Erreur lors de l\'envoi du message. Veuillez réessayer.';
        }
    }
}

include 'includes/header.php';
?>

<style>
/* ============================================================
   PAGE CONTACT - DESIGN MODERNE AVEC FOND DYNAMIQUE
   ============================================================ */
.contact-wrapper {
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

.contact-wrapper::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: 
        radial-gradient(circle at 10% 20%, rgba(255,255,255,0.05) 0%, transparent 50%),
        radial-gradient(circle at 90% 80%, rgba(255,255,255,0.05) 0%, transparent 50%);
    z-index: 0;
}

.contact-wrapper::after {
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

.contact-container {
    position: relative;
    z-index: 1;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.contact-page h1 {
    font-size: 32px;
    font-weight: 700;
    color: white;
    margin-bottom: 30px;
    text-shadow: 0 4px 20px rgba(0,0,0,0.3);
    display: flex;
    align-items: center;
    gap: 12px;
}

.contact-page h1 i {
    color: var(--accent);
}

.contact-content {
    background: rgba(255, 255, 255, 0.88);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border-radius: 24px;
    padding: 30px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    border: 1px solid rgba(255,255,255,0.2);
}

.contact-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 30px;
}

.contact-form {
    background: rgba(255, 255, 255, 0.6);
    border-radius: 16px;
    padding: 28px;
    border: 1px solid rgba(255,255,255,0.3);
}

.contact-form h3 {
    font-size: 20px;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.contact-form h3 i {
    color: var(--primary);
}

.contact-info-side {
    background: rgba(255, 255, 255, 0.6);
    border-radius: 16px;
    padding: 28px;
    border: 1px solid rgba(255,255,255,0.3);
    align-self: start;
}

.contact-info-side h3 {
    font-size: 20px;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.contact-info-side h3 i {
    color: var(--primary);
}

.contact-info-side ul {
    list-style: none;
    padding: 0;
}

.contact-info-side ul li {
    display: flex;
    gap: 16px;
    padding: 16px 0;
    border-bottom: 1px solid rgba(0,0,0,0.06);
}

.contact-info-side ul li:last-child {
    border-bottom: none;
}

.contact-info-side ul li i {
    font-size: 22px;
    color: var(--primary);
    width: 28px;
    margin-top: 2px;
    flex-shrink: 0;
}

.contact-info-side ul li div {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.contact-info-side ul li strong {
    font-size: 14px;
    color: var(--dark);
    font-weight: 600;
}

.contact-info-side ul li span,
.contact-info-side ul li a {
    color: var(--gray);
    font-size: 14px;
    text-decoration: none;
    transition: var(--transition);
}

.contact-info-side ul li a:hover {
    color: var(--primary);
}

.contact-info-side .opening-hours span {
    display: block;
    line-height: 1.6;
}

/* Formulaires */
.form-group {
    margin-bottom: 20px;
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
    min-height: 120px;
}

.alert {
    padding: 14px 18px;
    border-radius: 12px;
    margin-bottom: 20px;
    font-size: 14px;
    font-weight: 500;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert-danger {
    background: #fde8e8;
    color: #a94442;
    border: 1px solid #f5c6cb;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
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
    box-shadow: 0 6px 20px rgba(74, 144, 217, 0.3);
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(74, 144, 217, 0.45);
    color: white;
}

/* Responsive */
@media (max-width: 992px) {
    .contact-grid {
        grid-template-columns: 1fr;
        gap: 25px;
    }
}

@media (max-width: 768px) {
    .contact-wrapper {
        padding: 30px 0;
    }
    .contact-page h1 {
        font-size: 24px;
    }
    .contact-content {
        padding: 20px 15px;
    }
    .contact-form {
        padding: 20px 16px;
    }
    .contact-info-side {
        padding: 20px 16px;
    }
}

@media (max-width: 480px) {
    .contact-wrapper {
        padding: 20px 0;
    }
    .contact-page h1 {
        font-size: 20px;
    }
    .contact-content {
        padding: 15px 12px;
        border-radius: 16px;
    }
    .contact-form {
        padding: 16px 12px;
    }
    .contact-info-side {
        padding: 16px 12px;
    }
    .contact-info-side ul li {
        padding: 12px 0;
    }
    .contact-info-side ul li i {
        font-size: 18px;
        width: 22px;
    }
    .btn-primary {
        width: 100%;
        justify-content: center;
        padding: 12px;
    }
}
</style>

<div class="contact-wrapper">
    <div class="contact-container">
        <div class="contact-page">
            <h1><i class="fas fa-envelope"></i> Contactez-nous</h1>

            <div class="contact-content">
                <div class="contact-grid">
                    <div class="contact-form">
                        <h3><i class="fas fa-paper-plane"></i> Envoyez-nous un message</h3>
                        
                        <?php if($success): ?>
                        <div class="alert alert-success"><?= $success ?></div>
                        <?php endif; ?>
                        
                        <?php if($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="form-group">
                                <label>Nom complet *</label>
                                <input type="text" name="name" class="form-control" required 
                                       value="<?= htmlspecialchars($user_name) ?>">
                            </div>
                            
                            <div class="form-group">
                                <label>Email *</label>
                                <input type="email" name="email" class="form-control" required 
                                       value="<?= htmlspecialchars($user_email) ?>">
                            </div>
                            
                            <div class="form-group">
                                <label>Sujet *</label>
                                <input type="text" name="subject" class="form-control" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Message *</label>
                                <textarea name="message" class="form-control" rows="5" required></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane"></i> Envoyer
                            </button>
                        </form>
                    </div>

                    <div class="contact-info-side">
                        <h3><i class="fas fa-info-circle"></i> Nos coordonnées</h3>
                        <ul>
                            <li>
                                <i class="fas fa-phone"></i>
                                <div>
                                    <strong>Téléphone</strong>
                                    <a href="tel:<?= SITE_PHONE ?>"><?= SITE_PHONE ?></a>
                                </div>
                            </li>
                            <li>
                                <i class="fas fa-envelope"></i>
                                <div>
                                    <strong>Email</strong>
                                    <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a>
                                </div>
                            </li>
                            <li>
                                <i class="fas fa-map-marker-alt"></i>
                                <div>
                                    <strong>Adresse</strong>
                                    <span><?= SITE_ADDRESS ?></span>
                                </div>
                            </li>
                            <li>
                                <i class="fas fa-clock"></i>
                                <div class="opening-hours">
                                    <strong>Horaires d'ouverture</strong>
                                    <span>Lundi - Samedi : 8h - 20h</span>
                                    <span>Dimanche : Fermé</span>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>