<?php 
$pageTitle = 'Gestion des Catégories';
ob_start();
?>
                <?php if ($error === 'impossible_delete'): ?>
                    <div class="alert alert-danger">
                        ⚠ <strong>Suppression impossible :</strong> Cette catégorie contient des équipements ! Veuillez d'abord supprimer ou réassigner les équipements liés.
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Toutes les catégories</div>
                        <?php if($_SESSION['user_role'] == 'responsable'): ?>
                            <a href="index.php?action=add_category" class="btn btn-primary">➕ Nouvelle catégorie</a>
                        <?php endif; ?>
                    </div>
                    <div class="card-body" style="padding: 0;">
                        <div class="table-container" style="border:none; box-shadow:none; border-radius:0;">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nom de la catégorie</th>
                                        <th>Description</th>
                                        <?php if($_SESSION['user_role'] == 'responsable'): ?>
                                        <th>Actions</th>
                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($categories as $c): ?>
                                    <tr>
                                        <td style="color: var(--text-muted); font-weight: 500;">#<?= $c['id_categorie'] ?></td>
                                        <td style="font-weight: 600;"><?= htmlspecialchars($c['nom_categorie']) ?></td>
                                        <td style="color: var(--text-muted);"><?= htmlspecialchars(substr($c['description'], 0, 50)) ?><?= strlen($c['description']) > 50 ? '...' : '' ?></td>
                                        
                                        <?php if($_SESSION['user_role'] == 'responsable'): ?>
                                        <td>
                                            <a href="index.php?action=edit_category&id=<?= $c['id_categorie'] ?>" class="btn btn-warning" style="padding: 4px 10px; font-size: 0.8rem; margin-right: 4px;">Modifier</a>
                                            <a href="index.php?action=delete_category&id=<?= $c['id_categorie'] ?>" class="btn btn-danger" style="padding: 4px 10px; font-size: 0.8rem;" onclick="return confirm('Confirmez-vous la suppression de cette catégorie ?');">Supprimer</a>
                                        </td>
                                        <?php endif; ?>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
<?php 
$content = ob_get_clean();
require 'view/backoffice/layout.php';
?>
