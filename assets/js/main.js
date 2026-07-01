// ============================================
// GESTION TRAITEUR - JAVASCRIPT GLOBAL
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    
    // Auto-hide flash messages après 5 secondes
    const flash = document.getElementById('flashMessage');
    if (flash) {
        setTimeout(() => {
            flash.style.opacity = '0';
            flash.style.transform = 'translateX(100%)';
            setTimeout(() => flash.remove(), 300);
        }, 5000);
    }
    
    // Confirmation avant suppression
    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir supprimer cet élément ?')) {
                e.preventDefault();
            }
        });
    });
    
    // Toggle menu mobile
    const menuToggle = document.querySelector('.menu-toggle');
    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            document.querySelector('.nav-links').classList.toggle('active');
        });
    }
    
    // Formatage automatique des prix
    document.querySelectorAll('.price-input').forEach(input => {
        input.addEventListener('blur', function() {
            let val = parseFloat(this.value);
            if (!isNaN(val)) {
                this.value = val.toFixed(2);
            }
        });
    });
    
    // Date minimale = aujourd'hui pour les inputs date
    document.querySelectorAll('input[type="date"]').forEach(input => {
        const today = new Date().toISOString().split('T')[0];
        if (!input.min) input.min = today;
    });
    
});

/**
 * Fonction utilitaire : format date FR
 */
function formatDateFR(dateString) {
    const options = { day: 'numeric', month: 'long', year: 'numeric' };
    return new Date(dateString).toLocaleDateString('fr-FR', options);
}

/**
 * Fonction utilitaire : confirmation personnalisée
 */
function confirmAction(message) {
    return confirm(message || 'Confirmer cette action ?');
}