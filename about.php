<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$page_title = 'À propos';

include 'includes/header.php';
?>

<style>
/* ============================================================
   PAGE À PROPOS - DESIGN MODERNE AVEC FOND DYNAMIQUE
   ============================================================ */
.about-wrapper {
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

.about-wrapper::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: 
        radial-gradient(circle at 10% 20%, rgba(255,255,255,0.05) 0%, transparent 50%),
        radial-gradient(circle at 90% 80%, rgba(255,255,255,0.05) 0%, transparent 50%);
    z-index: 0;
}

.about-wrapper::after {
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

.about-container {
    position: relative;
    z-index: 1;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.about-header {
    text-align: center;
    margin-bottom: 40px;
}

.about-header h1 {
    font-size: 36px;
    font-weight: 700;
    color: white;
    text-shadow: 0 4px 20px rgba(0,0,0,0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
}

.about-header h1 i {
    color: var(--accent);
}

.about-header p {
    font-size: 20px;
    color: rgba(255,255,255,0.8);
    margin-top: 8px;
}

.about-content {
    background: rgba(255, 255, 255, 0.88);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border-radius: 24px;
    padding: 35px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    border: 1px solid rgba(255,255,255,0.2);
}

.about-section {
    margin-bottom: 40px;
}

.about-section:last-child {
    margin-bottom: 0;
}

.about-section h2 {
    font-size: 24px;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.about-section h2 i {
    color: var(--primary);
    font-size: 28px;
}

.about-section p {
    color: var(--gray);
    line-height: 1.8;
    font-size: 16px;
    margin-bottom: 0;
}

.values-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.value-item {
    background: rgba(255, 255, 255, 0.6);
    padding: 25px 20px;
    border-radius: 16px;
    text-align: center;
    transition: var(--transition);
    border: 1px solid rgba(255,255,255,0.3);
}

.value-item:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.06);
    border-color: var(--primary-light);
}

.value-item i {
    font-size: 44px;
    color: var(--primary);
    margin-bottom: 12px;
    display: inline-block;
    transition: var(--transition);
}

.value-item:hover i {
    transform: scale(1.1) rotate(-5deg);
    color: var(--accent);
}

.value-item h4 {
    font-size: 18px;
    color: var(--dark);
    font-weight: 600;
    margin-bottom: 4px;
}

.value-item p {
    font-size: 14px;
    color: var(--gray);
    margin: 0;
}

.contact-info {
    margin-top: 16px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.contact-info p {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 15px;
    color: var(--dark);
    margin: 0;
}

.contact-info i {
    width: 24px;
    color: var(--primary);
    font-size: 18px;
}

/* Responsive */
@media (max-width: 768px) {
    .about-wrapper {
        padding: 30px 0;
    }
    .about-header h1 {
        font-size: 28px;
    }
    .about-header p {
        font-size: 17px;
    }
    .about-content {
        padding: 24px 18px;
    }
    .about-section h2 {
        font-size: 20px;
    }
    .values-grid {
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }
    .value-item {
        padding: 20px 15px;
    }
}

@media (max-width: 480px) {
    .about-wrapper {
        padding: 20px 0;
    }
    .about-header h1 {
        font-size: 22px;
        flex-wrap: wrap;
    }
    .about-header p {
        font-size: 15px;
    }
    .about-content {
        padding: 18px 14px;
        border-radius: 16px;
    }
    .about-section h2 {
        font-size: 18px;
    }
    .about-section p {
        font-size: 15px;
    }
    .values-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }
    .contact-info p {
        font-size: 14px;
    }
}
</style>

<div class="about-wrapper">
    <div class="about-container">
        <div class="about-header">
            <h1><i class="fas fa-info-circle"></i> À propos de <?= SITE_NAME ?></h1>
            <p>Votre pharmacie en ligne de confiance</p>
        </div>

        <div class="about-content">
            <div class="about-section">
                <h2><i class="fas fa-hospital-user"></i> Notre mission</h2>
                <p>
                    <?= SITE_NAME ?> a pour mission de rendre les soins de santé accessibles à tous. 
                    Nous proposons une large gamme de médicaments, produits de parapharmacie et 
                    matériel médical de qualité, livrés directement à votre domicile.
                </p>
            </div>

            <div class="about-section">
                <h2><i class="fas fa-bullseye"></i> Nos valeurs</h2>
                <div class="values-grid">
                    <div class="value-item">
                        <i class="fas fa-shield-alt"></i>
                        <h4>Qualité</h4>
                        <p>Des produits certifiés et traçables</p>
                    </div>
                    <div class="value-item">
                        <i class="fas fa-heart"></i>
                        <h4>Bien-être</h4>
                        <p>Votre santé est notre priorité</p>
                    </div>
                    <div class="value-item">
                        <i class="fas fa-hand-holding-heart"></i>
                        <h4>Confiance</h4>
                        <p>Une équipe à votre écoute</p>
                    </div>
                    <div class="value-item">
                        <i class="fas fa-rocket"></i>
                        <h4>Innovation</h4>
                        <p>Des solutions modernes pour votre santé</p>
                    </div>
                </div>
            </div>

            <div class="about-section">
                <h2><i class="fas fa-users"></i> Notre équipe</h2>
                <p>
                    Notre équipe est composée de pharmaciens diplômés et de professionnels de santé 
                    passionnés par leur métier. Nous sommes là pour vous conseiller et vous accompagner 
                    dans vos besoins de santé.
                </p>
            </div>

            <div class="about-section">
                <h2><i class="fas fa-envelope"></i> Contactez-nous</h2>
                <p>
                    Une question, un conseil, une réclamation ? N'hésitez pas à nous contacter.
                </p>
                <div class="contact-info">
                    <p><i class="fas fa-phone"></i> <?= SITE_PHONE ?></p>
                    <p><i class="fas fa-envelope"></i> <?= SITE_EMAIL ?></p>
                    <p><i class="fas fa-map-marker-alt"></i> <?= SITE_ADDRESS ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>