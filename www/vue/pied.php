<script>
// =============================================
// SIDEBAR TOGGLE
// =============================================
const sidebar = document.getElementById('sidebar');
const sidebarBtn = document.getElementById('sidebarBtn');

if (sidebarBtn) {
    sidebarBtn.onclick = function() {
        sidebar.classList.toggle('active');
        if (sidebar.classList.contains('active')) {
            sidebarBtn.classList.replace('bx-menu', 'bx-menu-alt-right');
        } else {
            sidebarBtn.classList.replace('bx-menu-alt-right', 'bx-menu');
        }
        localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('active'));
    };
}

// Restore sidebar state
if (localStorage.getItem('sidebarCollapsed') === 'true') {
    sidebar.classList.add('active');
    if (sidebarBtn) sidebarBtn.classList.replace('bx-menu', 'bx-menu-alt-right');
}

// =============================================
// THEME TOGGLE
// =============================================
const themeToggle = document.getElementById('themeToggle');
const themeIcon = document.getElementById('themeIcon');

function applyTheme(dark) {
    if (dark) {
        document.body.classList.add('dark-theme');
        if (themeIcon) {
            themeIcon.classList.replace('bx-moon', 'bx-sun');
        }
    } else {
        document.body.classList.remove('dark-theme');
        if (themeIcon) {
            themeIcon.classList.replace('bx-sun', 'bx-moon');
        }
    }
}

// Load saved theme
const savedTheme = localStorage.getItem('theme');
if (savedTheme === 'dark') applyTheme(true);

if (themeToggle) {
    themeToggle.onclick = function() {
        const isDark = document.body.classList.toggle('dark-theme');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
        applyTheme(isDark);
        showToast('info', 'Thème', `Thème ${isDark ? 'sombre' : 'clair'} activé`);
    };
}

// =============================================
// PROFILE DROPDOWN
// =============================================
function toggleProfileMenu() {
    const dropdown = document.getElementById('profileDropdown');
    if (dropdown) {
        dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
    }
}

// Close dropdown when clicking outside
document.addEventListener('click', function(e) {
    const dropdown = document.getElementById('profileDropdown');
    const profileDetails = document.querySelector('.profile-details');
    if (dropdown && profileDetails && !profileDetails.contains(e.target) && !dropdown.contains(e.target)) {
        dropdown.style.display = 'none';
    }
});

// =============================================
// LOGOUT CONFIRMATION
// =============================================
function confirmLogout(e) {
    e.preventDefault();
    if (confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) {
        window.location.href = '../model/connexion.php?action=logout';
    }
}

// =============================================
// GLOBAL TOAST NOTIFICATIONS
// =============================================
function showToast(type, title, message) {
    let container = document.getElementById('toastContainer');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toastContainer';
        container.className = 'toast-container';
        document.body.appendChild(container);
    }

    const iconMap = {
        'success': 'bx-check-circle',
        'error': 'bx-error-circle',
        'warning': 'bx-error',
        'info': 'bx-info-circle'
    };

    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `
        <i class='bx ${iconMap[type] || 'bx-info-circle'} toast-icon'></i>
        <div class="toast-content">
            <div class="toast-title">${title}</div>
            <div class="toast-message">${message}</div>
        </div>
        <button class="toast-close" onclick="this.parentElement.remove()">&times;</button>
        <div class="toast-progress"></div>
    `;

    container.appendChild(toast);

    setTimeout(() => {
        if (toast.parentElement) {
            toast.style.animation = 'slideInRight 0.3s ease reverse';
            setTimeout(() => toast.remove(), 300);
        }
    }, 5000);
}

// =============================================
// GLOBAL LOADING
// =============================================
function showLoading() {
    let overlay = document.getElementById('loadingOverlay');
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.id = 'loadingOverlay';
        overlay.className = 'loading-overlay';
        overlay.innerHTML = '<div class="loading-spinner"></div>';
        document.body.appendChild(overlay);
    }
    overlay.classList.remove('hidden');
}

function hideLoading() {
    const overlay = document.getElementById('loadingOverlay');
    if (overlay) overlay.classList.add('hidden');
}

// =============================================
// GLOBAL SEARCH (basic navigation)
// =============================================
const globalSearch = document.getElementById('globalSearch');
if (globalSearch) {
    globalSearch.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && this.value.trim()) {
            const query = this.value.toLowerCase().trim();
            const routes = {
                'vente': 'vente.php',
                'article': 'article.php',
                'client': 'client.php',
                'fournisseur': 'fournisseur.php',
                'commande': 'commande.php',
                'categorie': 'categorie.php',
                'stock': 'stock.php',
                'rapport': 'rapports.php',
                'devis': 'devis.php',
                'utilisateur': 'utilisateurs.php',
                'dashboard': 'dashboard.php',
            };
            for (const [key, url] of Object.entries(routes)) {
                if (query.includes(key)) {
                    window.location.href = url;
                    return;
                }
            }
            showToast('info', 'Recherche', `Aucun résultat pour "${this.value}"`);
        }
    });
}

// =============================================
// KEYBOARD SHORTCUTS
// =============================================
document.addEventListener('keydown', function(e) {
    // Ctrl+/ to focus search
    if ((e.ctrlKey || e.metaKey) && e.key === '/') {
        e.preventDefault();
        if (globalSearch) globalSearch.focus();
    }
    // Escape to close modals/dropdowns
    if (e.key === 'Escape') {
        const modal = document.querySelector('.modal.show');
        if (modal) modal.classList.remove('show');
        const dropdown = document.getElementById('profileDropdown');
        if (dropdown) dropdown.style.display = 'none';
    }
});

// =============================================
// CLEANUP SESSION MESSAGES
// =============================================
</script>
</body>
<?php unset($_SESSION['message']); ?>
</html>
