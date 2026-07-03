<?php
require_once '../config/database.php';

// Le mot de passe que vous voulez utiliser
$new_password = 'admin123';
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// Mettre à jour tous les admins avec ce mot de passe
$stmt = $pdo->prepare("UPDATE users SET password = ? WHERE role = 'admin'");
$result = $stmt->execute([$hashed_password]);

// Vérifier si des admins existent
$count = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();

if ($count == 0) {
    // Créer un admin s'il n'existe pas
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, full_name, role) VALUES (?, ?, ?, ?, 'admin')");
    $stmt->execute(['admin', 'admin@planetdepots.com', $hashed_password, 'Administrateur']);
    $created = true;
} else {
    $created = false;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialisation Admin - Planet Dépôts</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* ============================================================
           PALETTE PROFESSIONNELLE - Planet Dépôts Pharmaceutique
           ============================================================ */
        :root {
            --primary: #005a8c;
            --primary-dark: #003d66;
            --primary-light: #2e8bcc;
            --secondary: #00a86b;
            --secondary-light: #4cdb9c;
            --accent: #f5a623;
            --accent-light: #fce4b4;
            --danger: #dc3545;
            --success: #28a745;
            --warning: #ffc107;
            --dark: #1a2a3a;
            --dark-light: #2d3b4f;
            --light: #f4f7fa;
            --gray: #6c757d;
            --gray-light: #e2e8f0;
            --shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
            --shadow-hover: 0 8px 30px rgba(0, 0, 0, 0.12);
            --radius: 16px;
            --transition: all 0.3s ease;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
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
        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(255,255,255,0.05) 0%, transparent 50%),
                radial-gradient(circle at 90% 80%, rgba(255,255,255,0.05) 0%, transparent 50%);
            z-index: 0;
        }

        body::after {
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

        .card {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 28px;
            padding: 45px 40px 40px;
            max-width: 580px;
            width: 100%;
            box-shadow: 0 30px 80px rgba(0,0,0,0.25), 0 0 0 1px rgba(255,255,255,0.1);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 40px 100px rgba(0,0,0,0.3);
        }

        .card-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .card-header .icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            box-shadow: 0 8px 30px rgba(0, 90, 140, 0.3);
        }

        .card-header .icon i {
            font-size: 36px;
            color: var(--accent);
        }

        .card-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: var(--dark);
            letter-spacing: -0.3px;
        }

        .card-header p {
            color: var(--gray);
            font-size: 15px;
            margin-top: 4px;
        }

        .status-box {
            background: rgba(0,0,0,0.02);
            border-radius: var(--radius);
            padding: 20px 24px;
            margin-bottom: 20px;
            border: 1px solid var(--gray-light);
        }

        .status-box .status-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 0;
            font-size: 14px;
            color: var(--dark);
        }

        .status-box .status-item i {
            font-size: 18px;
            width: 24px;
            text-align: center;
        }

        .status-box .status-item .success { color: var(--success); }
        .status-box .status-item .info { color: var(--primary); }
        .status-box .status-item .warning { color: var(--warning); }

        .credentials-box {
            background: rgba(0,0,0,0.02);
            border-radius: var(--radius);
            padding: 20px 24px;
            margin-bottom: 25px;
            border: 1px solid var(--gray-light);
        }

        .credentials-box h3 {
            font-size: 16px;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .credentials-box h3 i {
            color: var(--primary);
        }

        .credentials-box .cred-item {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            font-size: 14px;
            border-bottom: 1px dashed var(--gray-light);
        }

        .credentials-box .cred-item:last-child {
            border-bottom: none;
        }

        .credentials-box .cred-item strong {
            color: var(--dark);
            font-weight: 500;
        }

        .credentials-box .cred-item code {
            background: var(--light);
            padding: 2px 10px;
            border-radius: 4px;
            font-size: 13px;
            color: var(--primary-dark);
            font-weight: 600;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 32px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border: none;
            border-radius: 60px;
            font-weight: 600;
            font-size: 15px;
            transition: var(--transition);
            cursor: pointer;
            text-decoration: none;
            box-shadow: 0 6px 20px rgba(0, 90, 140, 0.35);
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 90, 140, 0.45);
        }

        .btn i {
            font-size: 16px;
        }

        .btn-block {
            width: 100%;
            justify-content: center;
        }

        /* Responsive */
        @media (max-width: 640px) {
            .card {
                padding: 30px 20px 25px;
                border-radius: 20px;
            }
            .card-header h1 {
                font-size: 22px;
            }
            .card-header .icon {
                width: 64px;
                height: 64px;
            }
            .card-header .icon i {
                font-size: 28px;
            }
            .status-box, .credentials-box {
                padding: 16px 16px;
            }
            .credentials-box .cred-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 2px;
            }
        }

        @media (max-width: 400px) {
            .card {
                padding: 20px 14px;
            }
            .card-header h1 {
                font-size: 19px;
            }
            .btn {
                font-size: 14px;
                padding: 10px 20px;
            }
        }
    </style>
</head>
<body>

<div class="card">
    <div class="card-header">
        <div class="icon">
            <i class="fas fa-key"></i>
        </div>
        <h1>🔑 Réinitialisation Admin</h1>
        <p>Gestion des identifiants administrateur</p>
    </div>

    <div class="status-box">
        <div class="status-item">
            <i class="fas fa-circle <?= $result ? 'success' : 'warning' ?>"></i>
            <span>
                <?php if($result): ?>
                    <span class="success">✅ Mot de passe mis à jour avec succès !</span>
                <?php else: ?>
                    <span class="warning">⚠️ Erreur lors de la mise à jour</span>
                <?php endif; ?>
            </span>
        </div>
        <?php if($created): ?>
        <div class="status-item">
            <i class="fas fa-check-circle success"></i>
            <span class="success">✅ Nouvel administrateur créé !</span>
        </div>
        <?php endif; ?>
        <div class="status-item">
            <i class="fas fa-users info"></i>
            <span>Administrateurs trouvés : <strong><?= $count ?></strong></span>
        </div>
    </div>

    <div class="credentials-box">
        <h3><i class="fas fa-id-card"></i> Identifiants de connexion</h3>
        <div class="cred-item">
            <strong>Nom d'utilisateur :</strong>
            <code>admin</code>
        </div>
        <div class="cred-item">
            <strong>Mot de passe :</strong>
            <code>admin123</code>
        </div>
        <div class="cred-item">
            <strong>Email :</strong>
            <code>admin@planetdepots.com</code>
        </div>
    </div>

    <a href="login.php" class="btn btn-block">
        <i class="fas fa-sign-in-alt"></i> Aller à la page de connexion
    </a>
</div>

</body>
</html>