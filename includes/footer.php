</main>

<!-- ============================================================
    FOOTER - Version avec palette professionnelle
============================================================ -->
<footer>
    <style>
        /* ============================================================
           STYLES SPÉCIFIQUES AU FOOTER (PALETTE PRO)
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
            --light: #f4f7fa;
            --gray: #6c757d;
            --gray-light: #e2e8f0;
            --shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
            --shadow-hover: 0 8px 30px rgba(0, 0, 0, 0.12);
            --radius: 10px;
            --transition: all 0.3s ease;
        }

        footer {
            background: linear-gradient(135deg, var(--dark), var(--primary-dark));
            color: white;
            padding: 60px 0 20px;
            border-top: 3px solid var(--accent);
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-col h4 {
            font-size: 1.1rem;
            margin-bottom: 15px;
            color: var(--accent);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .footer-col h4 i {
            color: var(--accent);
        }

        .footer-col p {
            font-size: 0.9rem;
            opacity: 0.8;
            line-height: 1.8;
        }

        .footer-col ul {
            list-style: none;
            padding: 0;
        }

        .footer-col ul li {
            margin-bottom: 8px;
        }

        .footer-col ul li a {
            color: rgba(255, 255, 255, 0.8);
            transition: var(--transition);
            font-size: 0.9rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .footer-col ul li a:hover {
            color: var(--accent);
            padding-left: 5px;
        }

        .footer-col ul li i {
            width: 20px;
            color: var(--accent);
        }

        .social-links {
            display: flex;
            gap: 12px;
            margin-top: 15px;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            color: white;
            text-decoration: none;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .social-links a:hover {
            background: var(--accent);
            color: var(--dark);
            transform: translateY(-3px);
            box-shadow: 0 4px 15px rgba(245, 166, 35, 0.4);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .footer-bottom p {
            font-size: 0.85rem;
            opacity: 0.7;
            margin: 0;
        }

        .payment-icons {
            display: flex;
            gap: 15px;
            font-size: 1.5rem;
            opacity: 0.7;
        }

        .payment-icons i {
            transition: var(--transition);
            cursor: default;
        }

        .payment-icons i:hover {
            opacity: 1;
            color: var(--accent);
        }

        @media (max-width: 768px) {
            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 480px) {
            .footer-grid {
                grid-template-columns: 1fr;
            }
            .footer-bottom {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>

    <div class="container">
        <div class="footer-grid">
            <!-- Colonne 1 : À propos -->
            <div class="footer-col">
                <h4>
                    <i class="fas fa-hospital-user"></i>
                    <?= SITE_NAME ?>
                </h4>
                <p>
                    Votre pharmacie en ligne de confiance. Nous vous accompagnons 
                    dans votre santé avec des produits de qualité et un service 
                    personnalisé.
                </p>
                <div class="social-links">
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>

            <!-- Colonne 2 : Liens rapides -->
            <div class="footer-col">
                <h4>Liens rapides</h4>
                <ul>
                    <li><a href="products.php"><i class="fas fa-chevron-right"></i> Nos produits</a></li>
                    <li><a href="about.php"><i class="fas fa-chevron-right"></i> À propos</a></li>
                    <li><a href="contact.php"><i class="fas fa-chevron-right"></i> Contact</a></li>
                    <li><a href="faq.php"><i class="fas fa-chevron-right"></i> FAQ</a></li>
                </ul>
            </div>

            <!-- Colonne 3 : Services -->
            <div class="footer-col">
                <h4>Services</h4>
                <ul>
                    <li><a href="delivery.php"><i class="fas fa-chevron-right"></i> Livraison</a></li>
                    <li><a href="payment.php"><i class="fas fa-chevron-right"></i> Paiement sécurisé</a></li>
                    <li><a href="returns.php"><i class="fas fa-chevron-right"></i> Retours et remboursements</a></li>
                    <li><a href="prescription.php"><i class="fas fa-chevron-right"></i> Ordonnances en ligne</a></li>
                </ul>
            </div>

            <!-- Colonne 4 : Contact -->
            <div class="footer-col">
                <h4>Contact</h4>
                <ul>
                    <li>
                        <i class="fas fa-phone"></i>
                        <a href="tel:<?= SITE_PHONE ?>"><?= SITE_PHONE ?></a>
                    </li>
                    <li>
                        <i class="fas fa-envelope"></i>
                        <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a>
                    </li>
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        <?= SITE_ADDRESS ?>
                    </li>
                    <li>
                        <i class="fas fa-clock"></i>
                        Lun-Sam: 8h - 20h
                    </li>
                </ul>
            </div>
        </div>

        <!-- Footer bottom -->
        <div class="footer-bottom">
            <p>
                &copy; <?= date('Y') ?> <?= SITE_NAME ?> - Tous droits réservés
            </p>
            <div class="payment-icons">
                <i class="fab fa-cc-visa" title="Visa"></i>
                <i class="fab fa-cc-mastercard" title="Mastercard"></i>
                <i class="fab fa-cc-paypal" title="PayPal"></i>
                <i class="fas fa-mobile-alt" title="Mobile Money"></i>
            </div>
        </div>
    </div>
</footer>

<!-- ============================================================
    SCRIPTS
============================================================ -->
<script src="assets/js/main.js"></script>

<!-- Notification de session -->
<?php if (isset($_SESSION['success'])): ?>
<script>
    showNotification('<?= $_SESSION['success'] ?>', 'success');
</script>
<?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
<script>
    showNotification('<?= $_SESSION['error'] ?>', 'error');
</script>
<?php unset($_SESSION['error']); ?>
<?php endif; ?>

</body>
</html>