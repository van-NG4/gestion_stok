<?php
include 'entete.php';
include '../model/userFunctions.php';

$users = getUsers();
$admins = array_filter($users, fn($u) => $u['role'] === 'admin');
$managers = array_filter($users, fn($u) => $u['role'] === 'manager');
$actifs = array_filter($users, fn($u) => ($u['statut'] ?? 'actif') === 'actif');
?>

<div class="home-content">

    <div class="page-header">
        <div>
            <h1>Gestion des Utilisateurs</h1>
            <p>Gérez les accès et permissions de votre équipe</p>
        </div>
        <button onclick="showAddUserModal()" style="display: inline-flex; align-items: center; gap: 8px;">
            <i class='bx bx-user-plus'></i> Ajouter un utilisateur
        </button>
    </div>

    <!-- KPI Row -->
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px;">
        <div class="card" style="background: linear-gradient(135deg, #6366f1, #4f46e5); color: white; border: none; box-shadow: 0 8px 24px rgba(99,102,241,0.35); padding: 18px; position: relative; overflow: hidden;">
            <div style="position: relative; z-index: 1;">
                <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.8px; opacity: 0.85; margin-bottom: 6px;">Total Utilisateurs</div>
                <div style="font-size: 30px; font-weight: 800;"><?= count($users) ?></div>
            </div>
            <i class='bx bx-group' style="position:absolute;right:12px;top:50%;transform:translateY(-50%);font-size:48px;opacity:0.12;"></i>
        </div>
        <div class="card" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed); color: white; border: none; box-shadow: 0 8px 24px rgba(139,92,246,0.35); padding: 18px; position: relative; overflow: hidden;">
            <div style="position: relative; z-index: 1;">
                <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.8px; opacity: 0.85; margin-bottom: 6px;">Administrateurs</div>
                <div style="font-size: 30px; font-weight: 800;"><?= count($admins) ?></div>
            </div>
            <i class='bx bx-shield' style="position:absolute;right:12px;top:50%;transform:translateY(-50%);font-size:48px;opacity:0.12;"></i>
        </div>
        <div class="card" style="background: linear-gradient(135deg, #06b6d4, #0891b2); color: white; border: none; box-shadow: 0 8px 24px rgba(6,182,212,0.35); padding: 18px; position: relative; overflow: hidden;">
            <div style="position: relative; z-index: 1;">
                <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.8px; opacity: 0.85; margin-bottom: 6px;">Managers</div>
                <div style="font-size: 30px; font-weight: 800;"><?= count($managers) ?></div>
            </div>
            <i class='bx bx-user-check' style="position:absolute;right:12px;top:50%;transform:translateY(-50%);font-size:48px;opacity:0.12;"></i>
        </div>
        <div class="card" style="background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; box-shadow: 0 8px 24px rgba(16,185,129,0.35); padding: 18px; position: relative; overflow: hidden;">
            <div style="position: relative; z-index: 1;">
                <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.8px; opacity: 0.85; margin-bottom: 6px;">Actifs</div>
                <div style="font-size: 30px; font-weight: 800;"><?= count($actifs) ?></div>
            </div>
            <i class='bx bx-check-circle' style="position:absolute;right:12px;top:50%;transform:translateY(-50%);font-size:48px;opacity:0.12;"></i>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card animate-slide-up">
        <div class="card-header">
            <div class="title"><i class='bx bx-group'></i> Équipe</div>
            <div style="display: flex; gap: 8px; align-items: center;">
                <input type="text" id="searchUser" placeholder="Rechercher..." style="width: 200px; margin: 0; height: 36px; padding: 0 12px;" oninput="filterUsers(this.value)">
            </div>
        </div>
        <div class="card-body" style="padding: 0;">
            <div class="table-responsive">
                <table class="mtable" style="border-radius: 0;" id="usersTable">
                    <thead>
                        <tr>
                            <th>Utilisateur</th>
                            <th>Email</th>
                            <th>Rôle</th>
                            <th>Statut</th>
                            <th>Membre depuis</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr class="user-row">
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #6366f1, #4f46e5); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 15px; flex-shrink: 0;">
                                        <?= strtoupper(substr($user['nom'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div style="font-weight: 700; font-size: 14px;"><?= htmlspecialchars($user['nom'] . ' ' . $user['prenom']) ?></div>
                                        <div style="font-size: 11px; color: var(--gray);">ID #<?= $user['id'] ?></div>
                                    </div>
                                </div>
                            </td>
                            <td style="font-size: 13px; color: var(--gray);"><?= htmlspecialchars($user['email']) ?></td>
                            <td>
                                <span class="badge badge-<?= $user['role'] ?>">
                                    <i class='bx <?= $user['role'] == 'admin' ? 'bx-shield' : ($user['role'] == 'manager' ? 'bx-user-check' : 'bx-user') ?>'></i>
                                    <?= ucfirst($user['role']) ?>
                                </span>
                            </td>
                            <td>
                                <?php $statut = $user['statut'] ?? 'actif'; ?>
                                <span class="badge badge-<?= $statut == 'actif' ? 'success' : 'danger' ?>">
                                    <i class='bx <?= $statut == 'actif' ? 'bx-check-circle' : 'bx-x-circle' ?>'></i>
                                    <?= ucfirst($statut) ?>
                                </span>
                            </td>
                            <td style="font-size: 13px; color: var(--gray);">
                                <?= date('d/m/Y', strtotime($user['date_creation'])) ?>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-sm" onclick="editUser(<?= $user['id'] ?>)" style="background: linear-gradient(135deg, #3b82f6, #2563eb); display: inline-flex; align-items: center; gap: 4px;" title="Modifier">
                                        <i class='bx bx-edit'></i>
                                    </button>
                                    <button class="btn-sm btn-danger" onclick="deleteUser(<?= $user['id'] ?>)" style="display: inline-flex; align-items: center; gap: 4px;" title="Supprimer">
                                        <i class='bx bx-trash'></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
</section>

<!-- User Modal -->
<div id="userModal" class="modal">
    <div class="modal-content" style="max-width: 520px;">
        <div class="modal-header" style="background: linear-gradient(135deg, #6366f1, #4f46e5); border-radius: 24px 24px 0 0;">
            <h3 class="modal-title" id="modalTitle" style="color: white;">Ajouter un utilisateur</h3>
            <button class="modal-close" onclick="closeUserModal()" style="background: rgba(255,255,255,0.2); color: white;">×</button>
        </div>
        <div class="modal-body">
            <form id="userForm">
                <input type="hidden" id="userId" name="id">
                <div class="form-row" style="margin-bottom: 14px;">
                    <div class="form-group">
                        <label for="nom">Nom *</label>
                        <input type="text" name="nom" id="nom" required placeholder="Nom">
                    </div>
                    <div class="form-group">
                        <label for="prenom">Prénom *</label>
                        <input type="text" name="prenom" id="prenom" required placeholder="Prénom">
                    </div>
                </div>
                <div class="form-group" style="margin-bottom: 14px;">
                    <label for="email">Email *</label>
                    <input type="email" name="email" id="email" required placeholder="email@exemple.com">
                </div>
                <div class="form-group" id="passwordGroup" style="margin-bottom: 14px;">
                    <label for="password">Mot de passe *</label>
                    <input type="password" name="password" id="password" required placeholder="••••••••">
                </div>
                <div class="form-row" style="margin-bottom: 14px;">
                    <div class="form-group">
                        <label for="role">Rôle *</label>
                        <select name="role" id="role" required>
                            <option value="utilisateur">Utilisateur</option>
                            <option value="manager">Manager</option>
                            <option value="admin">Administrateur</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="statut">Statut *</label>
                        <select name="statut" id="statut" required>
                            <option value="actif">Actif</option>
                            <option value="inactif">Inactif</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-secondary" onclick="closeUserModal()">Annuler</button>
            <button type="button" onclick="submitUserForm()" style="display: inline-flex; align-items: center; gap: 8px;">
                <i class='bx bx-save'></i> Enregistrer
            </button>
        </div>
    </div>
</div>

<?php include 'pied.php'; ?>
<div id="toastContainer" class="toast-container"></div>
<div id="loadingOverlay" class="loading-overlay hidden"><div class="loading-spinner"></div></div>

<script>
function showAddUserModal() {
    document.getElementById('modalTitle').textContent = 'Ajouter un utilisateur';
    document.getElementById('userForm').reset();
    document.getElementById('userId').value = '';
    document.getElementById('passwordGroup').style.display = 'block';
    document.getElementById('password').required = true;
    document.getElementById('userModal').classList.add('show');
}

function editUser(id) {
    fetch(`../model/getUser.php?id=${id}`)
        .then(r => r.json())
        .then(user => {
            document.getElementById('modalTitle').textContent = 'Modifier l\'utilisateur';
            document.getElementById('userId').value = user.id;
            document.getElementById('nom').value = user.nom;
            document.getElementById('prenom').value = user.prenom;
            document.getElementById('email').value = user.email;
            document.getElementById('role').value = user.role;
            document.getElementById('statut').value = user.statut || 'actif';
            document.getElementById('passwordGroup').style.display = 'none';
            document.getElementById('password').required = false;
            document.getElementById('userModal').classList.add('show');
        })
        .catch(() => showToast('error', 'Erreur', 'Impossible de charger les données'));
}

function closeUserModal() {
    document.getElementById('userModal').classList.remove('show');
}

function submitUserForm() {
    const form = document.getElementById('userForm');
    if (!form.checkValidity()) { form.reportValidity(); return; }
    const formData = new FormData(form);
    const userId = document.getElementById('userId').value;
    const url = userId ? '../model/updateUser.php' : '../model/createUser.php';
    showLoading();
    fetch(url, { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            hideLoading();
            if (data.success) {
                showToast('success', 'Succès', data.message);
                closeUserModal();
                setTimeout(() => location.reload(), 1500);
            } else {
                showToast('error', 'Erreur', data.message);
            }
        })
        .catch(() => { hideLoading(); showToast('error', 'Erreur', 'Une erreur est survenue'); });
}

function deleteUser(id) {
    if (confirm('Supprimer cet utilisateur ? Cette action est irréversible.')) {
        showLoading();
        fetch(`../model/deleteUser.php?id=${id}`, { method: 'POST' })
            .then(r => r.json())
            .then(data => {
                hideLoading();
                if (data.success) {
                    showToast('success', 'Supprimé', 'Utilisateur supprimé avec succès');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showToast('error', 'Erreur', data.message);
                }
            })
            .catch(() => { hideLoading(); showToast('error', 'Erreur', 'Une erreur est survenue'); });
    }
}

function filterUsers(query) {
    const rows = document.querySelectorAll('.user-row');
    const q = query.toLowerCase();
    rows.forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
}

document.getElementById('userModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeUserModal();
});
</script>
