/**
 * Admin JavaScript - Planet Dépôts Pharmaceutique
 * Version 1.2 (Palette professionnelle)
 */

document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // ============================================================
    // CONFIRMATION DE SUPPRESSION (avec message personnalisé)
    // ============================================================
    const deleteButtons = document.querySelectorAll('.delete-confirm');
    deleteButtons.forEach(function(button) {
        button.addEventListener('click', function(e) {
            const message = this.dataset.message || 'Êtes-vous sûr de vouloir supprimer cet élément ? Cette action est irréversible.';
            if (!confirm('⚠️ ' + message)) {
                e.preventDefault();
            }
        });
    });

    // ============================================================
    // NOTIFICATIONS (style cohérent avec le front)
    // ============================================================
    function showNotification(message, type) {
        const existing = document.querySelector('.admin-notification');
        if (existing) existing.remove();

        const colors = {
            success: '#28a745',
            error: '#dc3545',
            warning: '#ffc107',
            info: '#005a8c'
        };

        const bgColor = colors[type] || colors.info;
        const iconMap = {
            success: 'fa-check-circle',
            error: 'fa-exclamation-circle',
            warning: 'fa-exclamation-triangle',
            info: 'fa-info-circle'
        };
        const icon = iconMap[type] || 'fa-info-circle';

        const notification = document.createElement('div');
        notification.className = 'admin-notification';
        notification.innerHTML = `
            <div style="display:flex;align-items:center;gap:12px;">
                <i class="fas ${icon}"></i>
                <span>${message}</span>
                <button class="admin-notification-close" style="background:none;border:none;color:inherit;font-size:20px;cursor:pointer;margin-left:auto;">&times;</button>
            </div>
        `;

        document.body.appendChild(notification);

        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            background: ${bgColor};
            color: white;
            padding: 15px 25px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            animation: slideIn 0.5s ease;
            max-width: 400px;
            min-width: 300px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
        `;

        const closeBtn = notification.querySelector('.admin-notification-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', function() {
                notification.remove();
            });
        }

        setTimeout(function() {
            if (notification.parentNode) {
                notification.style.opacity = '0';
                notification.style.transform = 'translateX(100px)';
                notification.style.transition = 'all 0.5s ease';
                setTimeout(function() {
                    notification.remove();
                }, 500);
            }
        }, 5000);
    }

    // ============================================================
    // AJOUT D'ANIMATION KEYFRAMES (si non présent)
    // ============================================================
    if (!document.getElementById('admin-notification-animations')) {
        const styleSheet = document.createElement('style');
        styleSheet.id = 'admin-notification-animations';
        styleSheet.textContent = `
            @keyframes slideIn {
                from { transform: translateX(100px); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
        `;
        document.head.appendChild(styleSheet);
    }

    // ============================================================
    // APERÇU D'IMAGE
    // ============================================================
    const imageInput = document.getElementById('image_input');
    const imagePreview = document.getElementById('image_preview');
    
    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imagePreview.style.display = 'block';
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    }

    // ============================================================
    // CHART.JS - STATISTIQUES (couleurs harmonisées)
    // ============================================================
    if (document.getElementById('salesChart')) {
        const ctx = document.getElementById('salesChart').getContext('2d');
        const chartDataElement = document.getElementById('chart-data');
        
        if (chartDataElement) {
            try {
                const chartData = JSON.parse(chartDataElement.textContent);
                
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: chartData.labels,
                        datasets: [{
                            label: 'Chiffre d\'affaires',
                            data: chartData.values,
                            borderColor: '#005a8c',        // Nouveau bleu principal
                            backgroundColor: 'rgba(0, 90, 140, 0.1)',
                            tension: 0.4,
                            fill: true,
                            pointBackgroundColor: '#00a86b' // Nouveau vert
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    color: '#1a2a3a'
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    color: '#6c757d',
                                    callback: function(value) {
                                        return value + ' FCFA';
                                    }
                                }
                            },
                            x: {
                                ticks: {
                                    color: '#6c757d'
                                }
                            }
                        }
                    }
                });
            } catch (e) {
                console.warn('Erreur de chargement des données du graphique', e);
            }
        }
    }

    // ============================================================
    // RECHERCHE DANS LES TABLEAUX
    // ============================================================
    const searchInputs = document.querySelectorAll('.table-search');
    searchInputs.forEach(function(input) {
        input.addEventListener('keyup', function() {
            const filter = this.value.toLowerCase();
            const table = this.closest('.table-responsive').querySelector('table');
            if (table) {
                const rows = table.querySelectorAll('tbody tr');
                rows.forEach(function(row) {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(filter) ? '' : 'none';
                });
            }
        });
    });

    // ============================================================
    // GESTION DES FORMULAIRES AVEC CONFIRMATION
    // ============================================================
    const formsWithConfirm = document.querySelectorAll('form[data-confirm]');
    formsWithConfirm.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            const message = this.dataset.confirm || 'Confirmer cette action ?';
            if (!confirm('⚠️ ' + message)) {
                e.preventDefault();
            }
        });
    });

    // ============================================================
    // MISE À JOUR DU STATUT DES COMMANDES (exemple)
    // ============================================================
    const statusSelects = document.querySelectorAll('.order-status-select');
    statusSelects.forEach(function(select) {
        select.addEventListener('change', function() {
            const orderId = this.dataset.orderId;
            const newStatus = this.value;
            // Envoyer la requête AJAX (exemple)
            fetch('admin/update_order_status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ order_id: orderId, status: newStatus })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('Statut mis à jour avec succès', 'success');
                } else {
                    showNotification(data.message || 'Erreur lors de la mise à jour', 'error');
                }
            })
            .catch(function() {
                showNotification('Erreur de connexion', 'error');
            });
        });
    });

    console.log('✅ Admin script chargé (v1.2)');
});