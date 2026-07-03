<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$page_title = 'Inscription';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $full_name = sanitize($_POST['full_name']);
    $phone = sanitize($_POST['phone']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    
    // Validation
    if (empty($username) || empty($email) || empty($full_name) || empty($password)) {
        $error = 'Tous les champs sont requis';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email invalide';
    } elseif (strlen($password) < 6) {
        $error = 'Le mot de passe doit contenir au moins 6 caractères';
    } elseif ($password !== $confirm) {
        $error = 'Les mots de passe ne correspondent pas';
    } else {
        // Vérifier si l'utilisateur existe déjà
        if (getUserByEmail($email)) {
            $error = 'Cet email est déjà utilisé';
        } elseif (getUserByUsername($username)) {
            $error = 'Ce nom d\'utilisateur est déjà pris';
        } else {
            $result = createUser($username, $email, $password, $full_name, $phone);
            if ($result) {
                $success = 'Inscription réussie ! Vous pouvez maintenant vous connecter.';
                header("refresh:2;url=login.php");
            } else {
                $error = 'Erreur lors de l\'inscription. Veuillez réessayer.';
            }
        }
    }
}

include 'includes/header.php';
?>

<style>
/* ============================================================
   PAGE D'INSCRIPTION - DESIGN MODERNE AVEC FOND ANIMÉ
   ============================================================ */
.auth-page {
    min-height: 80vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 60px 20px;
    background: linear-gradient(145deg, #1a2a6c, #b21f1f, #fdbb2d);
    background-size: 400% 400%;
    animation: gradientShift 18s ease infinite;
    position: relative;
    overflow: hidden;
}

@keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* Effet de particules en arrière-plan */
.auth-page::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: 
        radial-gradient(circle at 10% 20%, rgba(255,255,255,0.05) 0%, transparent 50%),
        radial-gradient(circle at 90% 80%, rgba(255,255,255,0.05) 0%, transparent 50%);
    z-index: 0;
}

.auth-page::after {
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

.auth-card {
    position: relative;
    z-index: 1;
    background: rgba(255, 255, 255, 0.92);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-radius: 24px;
    box-shadow: 0 30px 80px rgba(0,0,0,0.35), 0 0 0 1px rgba(255,255,255,0.1);
    padding: 45px 40px 40px;
    max-width: 460px;
    width: 100%;
    transition: transform 0.4s ease, box-shadow 0.4s ease;
}

.auth-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 40px 100px rgba(0,0,0,0.4);
}

.auth-card h2 {
    text-align: center;
    font-size: 26px;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 8px;
    letter-spacing: -0.3px;
}

.auth-card h2 i {
    color: var(--primary);
    margin-right: 10px;
}

.auth-subtitle {
    text-align: center;
    color: var(--gray);
    font-size: 14px;
    margin-bottom: 30px;
}

.form-group {
    margin-bottom: 22px;
    position: relative;
}

.form-group label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: var(--dark);
    margin-bottom: 6px;
    letter-spacing: 0.3px;
}

.form-group .input-group {
    position: relative;
}

.form-group .input-group i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--gray);
    font-size: 16px;
    transition: var(--transition);
}

.form-group .form-control {
    width: 100%;
    padding: 12px 16px 12px 44px;
    border: 2px solid var(--gray-light);
    border-radius: 12px;
    font-size: 15px;
    transition: var(--transition);
    background: white;
    color: var(--dark);
    font-family: inherit;
}

.form-group .form-control:focus {
    border-color: var(--primary);
    outline: none;
    box-shadow: 0 0 0 4px rgba(74, 144, 217, 0.15);
}

.form-group .form-control:focus + i {
    color: var(--primary);
}

.btn-block {
    width: 100%;
    justify-content: center;
    padding: 14px 20px;
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    border: none;
    border-radius: 12px;
    color: white;
    font-weight: 600;
    font-size: 16px;
    transition: var(--transition);
    cursor: pointer;
    box-shadow: 0 6px 20px rgba(74, 144, 217, 0.35);
}

.btn-block:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(74, 144, 217, 0.45);
    background: linear-gradient(135deg, var(--primary-dark), var(--primary));
}

.btn-block i {
    margin-right: 8px;
}

.auth-links {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin-top: 25px;
    gap: 10px;
}

.auth-links a {
    color: var(--primary);
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: var(--transition);
    border-bottom: 1px solid transparent;
}

.auth-links a:hover {
    color: var(--primary-dark);
    border-bottom-color: var(--primary-light);
}

.alert {
    padding: 14px 18px;
    border-radius: 12px;
    margin-bottom: 25px;
    font-size: 14px;
    font-weight: 500;
}

.alert-danger {
    background: #fde8e8;
    color: #a94442;
    border: 1px solid #f5c6cb;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

/* Responsive */
@media (max-width: 480px) {
    .auth-card {
        padding: 30px 20px;
    }
    .auth-card h2 {
        font-size: 22px;
    }
    .form-group .form-control {
        padding: 10px 14px 10px 38px;
        font-size: 14px;
    }
    .btn-block {
        font-size: 15px;
        padding: 12px;
    }
}
</style>

<div class="auth-page">
    <div class="auth-card">
        <h2><i class="fas fa-user-plus"></i> Inscription</h2>
        <p class="auth-subtitle">Créez votre compte en quelques instants</p>
        
        <?php if($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        
        <?php if($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Nom d'utilisateur *</label>
                <div class="input-group">
                    <input type="text" name="username" class="form-control" required 
                           placeholder="john_doe">
                    <i class="fas fa-user"></i>
                </div>
            </div>
            
            <div class="form-group">
                <label>Nom complet *</label>
                <div class="input-group">
                    <input type="text" name="full_name" class="form-control" required 
                           placeholder="John Doe">
                    <i class="fas fa-id-badge"></i>
                </div>
            </div>
            
            <div class="form-group">
                <label>Email *</label>
                <div class="input-group">
                    <input type="email" name="email" class="form-control" required 
                           placeholder="john@example.com">
                    <i class="fas fa-envelope"></i>
                </div>
            </div>
            
            <div class="form-group">
                <label>Téléphone</label>
                <div class="input-group">
                    <input type="tel" name="phone" class="form-control" 
                           placeholder="+225 XX XX XX XX">
                    <i class="fas fa-phone"></i>
                </div>
            </div>
            
            <div class="form-group">
                <label>Mot de passe * (6 caractères minimum)</label>
                <div class="input-group">
                    <input type="password" name="password" class="form-control" required 
                           placeholder="••••••••" minlength="6">
                    <i class="fas fa-lock"></i>
                </div>
            </div>
            
            <div class="form-group">
                <label>Confirmer le mot de passe *</label>
                <div class="input-group">
                    <input type="password" name="confirm_password" class="form-control" required 
                           placeholder="••••••••">
                    <i class="fas fa-check-double"></i>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">
                <i class="fas fa-user-plus"></i> S'inscrire
            </button>
        </form>
        
        <div class="auth-links">
            <a href="login.php">Déjà inscrit ? Connectez-vous</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>