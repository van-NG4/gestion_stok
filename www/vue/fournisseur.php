<?php
include 'entete.php';

if (!empty($_GET['id'])) {
    $fournisseur = getFournisseur($_GET['id']);
}
?>
<div class="home-content">

    <div class="page-header">
        <div>
            <h1>Fournisseurs</h1>
            <p>Gérez vos fournisseurs</p>
        </div>
    </div>

    <div class="overview-boxes" style="grid-template-columns: 1fr 2fr;">

        <div class="card animate-slide-up">
            <div class="card-header">
                <div class="title">
                    <i class='bx bx-buildings'></i>
                    <?= !empty($_GET['id']) ? "Modifier" : "Nouveau fournisseur" ?>
                </div>
            </div>
            <div class="card-body">
                <form action="<?= !empty($_GET['id']) ? "../model/modifFournisseur.php" : "../model/ajoutFournisseur.php" ?>" method="post">
                    <input value="<?= !empty($_GET['id']) ? $fournisseur['id'] : "" ?>" type="hidden" name="id">

                    <div class="form-group" style="margin-bottom: 14px;">
                        <label for="nom">Nom *</label>
                        <input value="<?= !empty($_GET['id']) ? $fournisseur['nom'] : "" ?>" type="text" name="nom" id="nom" placeholder="Nom" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 14px;">
                        <label for="prenom">Prénom</label>
                        <input value="<?= !empty($_GET['id']) ? $fournisseur['prenom'] : "" ?>" type="text" name="prenom" id="prenom" placeholder="Prénom">
                    </div>
                    <div class="form-group" style="margin-bottom: 14px;">
                        <label for="telephone">Téléphone</label>
                        <input value="<?= !empty($_GET['id']) ? $fournisseur['telephone'] : "" ?>" type="text" name="telephone" id="telephone" placeholder="N° de téléphone">
                    </div>
                    <div class="form-group" style="margin-bottom: 14px;">
                        <label for="adresse">Adresse</label>
                        <input value="<?= !empty($_GET['id']) ? $fournisseur['adresse'] : "" ?>" type="text" name="adresse" id="adresse" placeholder="Adresse">
                    </div>

                    <div class="form-actions" style="margin-top: 16px; padding-top: 16px;">
                        <button type="submit" class="btn-success" style="display: inline-flex; align-items: center; gap: 8px;">
                            <i class='bx bx-save'></i>
                            <?= !empty($_GET['id']) ? "Modifier" : "Ajouter" ?>
                        </button>
                        <?php if (!empty($_GET['id'])): ?>
                        <a href="fournisseur.php" class="btn-secondary" style="text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                            <i class='bx bx-x'></i> Annuler
                        </a>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($_SESSION['message']['text'])): ?>
                        <div class="alert <?= $_SESSION['message']['type'] ?>" style="margin-top: 16px;">
                            <?= $_SESSION['message']['text'] ?>
                        </div>
                    <?php unset($_SESSION['message']); endif; ?>
                </form>
            </div>
        </div>

        <div class="card animate-slide-up" style="animation-delay: 0.1s;">
            <div class="card-header">
                <div class="title"><i class='bx bx-list-ul'></i> Liste des fournisseurs</div>
            </div>
            <div class="card-body" style="padding: 0;">
                <div class="table-responsive">
                    <table class="mtable" style="border-radius: 0;">
                        <thead>
                            <tr>
                                <th>Fournisseur</th>
                                <th>Téléphone</th>
                                <th>Adresse</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $fournisseurs = getFournisseur();
                            if (!empty($fournisseurs) && is_array($fournisseurs)) {
                                foreach ($fournisseurs as $value) {
                            ?>
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <div style="width: 36px; height: 36px; background: linear-gradient(135deg, #fef3c7, #fde68a); border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                                <i class='bx bx-buildings' style="color: #d97706; font-size: 16px;"></i>
                                            </div>
                                            <strong><?= htmlspecialchars($value['nom'] . ' ' . $value['prenom']) ?></strong>
                                        </div>
                                    </td>
                                    <td><?= htmlspecialchars($value['telephone'] ?? '—') ?></td>
                                    <td><?= htmlspecialchars($value['adresse'] ?? '—') ?></td>
                                    <td>
                                        <a href="?id=<?= $value['id'] ?>" class="btn-sm" style="text-decoration: none; display: inline-flex; align-items: center; gap: 4px; background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; padding: 6px 12px; border-radius: 6px;">
                                            <i class='bx bx-edit-alt'></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php
                                }
                            } else {
                            ?>
                                <tr>
                                    <td colspan="4">
                                        <div class="empty-state">
                                            <i class='bx bx-buildings'></i>
                                            <p>Aucun fournisseur enregistré</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
</section>

<?php include 'pied.php'; ?>
<div id="toastContainer" class="toast-container"></div>