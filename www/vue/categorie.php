<?php
include 'entete.php';

if (!empty($_GET['id'])) {
    $categorie = getCategorie($_GET['id']);
}
?>
<div class="home-content">

    <div class="page-header">
        <div>
            <h1>Catégories</h1>
            <p>Gérez les catégories d'articles</p>
        </div>
    </div>

    <div class="overview-boxes" style="grid-template-columns: 1fr 2fr;">

        <div class="card animate-slide-up">
            <div class="card-header">
                <div class="title">
                    <i class='bx bx-category'></i>
                    <?= !empty($_GET['id']) ? "Modifier la catégorie" : "Nouvelle catégorie" ?>
                </div>
            </div>
            <div class="card-body">
                <form action="<?= !empty($_GET['id']) ? "../model/modifCategorie.php" : "../model/ajoutCategorie.php" ?>" method="post">
                    <input value="<?= !empty($_GET['id']) ? $categorie['id'] : "" ?>" type="hidden" name="id">

                    <div class="form-group" style="margin-bottom: 14px;">
                        <label for="libelle_categorie">Libellé *</label>
                        <input value="<?= !empty($_GET['id']) ? $categorie['libelle_categorie'] : "" ?>" type="text" name="libelle_categorie" id="libelle_categorie" placeholder="Nom de la catégorie" required>
                    </div>

                    <div class="form-actions" style="margin-top: 16px; padding-top: 16px;">
                        <button type="submit" class="btn-success" style="display: inline-flex; align-items: center; gap: 8px;">
                            <i class='bx bx-save'></i>
                            <?= !empty($_GET['id']) ? "Modifier" : "Ajouter" ?>
                        </button>
                        <?php if (!empty($_GET['id'])): ?>
                        <a href="categorie.php" class="btn-secondary" style="text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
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
                <div class="title"><i class='bx bx-list-ul'></i> Liste des catégories</div>
            </div>
            <div class="card-body" style="padding: 0;">
                <div class="table-responsive">
                    <table class="mtable" style="border-radius: 0;">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Libellé catégorie</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $categories = getCategorie();
                            if (!empty($categories) && is_array($categories)) {
                                foreach ($categories as $key => $value) {
                            ?>
                                <tr>
                                    <td>
                                        <span style="width: 28px; height: 28px; background: linear-gradient(135deg, #e0e7ff, #c7d2fe); border-radius: 6px; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; color: var(--primary);">
                                            <?= $key + 1 ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-primary" style="font-size: 13px; padding: 6px 14px;">
                                            <?= htmlspecialchars($value['libelle_categorie']) ?>
                                        </span>
                                    </td>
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
                                    <td colspan="3">
                                        <div class="empty-state">
                                            <i class='bx bx-category'></i>
                                            <p>Aucune catégorie enregistrée</p>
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