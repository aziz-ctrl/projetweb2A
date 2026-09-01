<?php 
$pageTitle = 'Gestion des Équipements';
ob_start();
?>
                <?php if ($error === 'impossible_delete'): ?>
                    <div class="alert alert-danger">
                        ⚠ <strong>Suppression impossible :</strong> Cet équipement est actuellement utilisé ou possède un historique de location.
                    </div>
                <?php endif; ?>

                <!-- Filtres de recherche -->
                <div class="card mb-3">
                    <div class="card-header">
                        <div class="card-title" style="font-size: 1rem;">🔍 Recherche multicritère</div>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="index.php" class="form">
                            <input type="hidden" name="action" value="list_equipments">
                            <div class="kpi-grid" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 0;">
                                <div>
                                    <label class="form-label">Nom</label>
                                    <input type="text" name="search_nom" class="form-control" value="<?= isset($_GET['search_nom']) ? htmlspecialchars($_GET['search_nom']) : '' ?>" placeholder="Nom...">
                                </div>
                                <div>
                                    <label class="form-label">Catégorie</label>
                                    <select name="search_categorie" class="form-select">
                                        <option value="">Toutes</option>
                                        <?php foreach($categories as $c): ?>
                                            <option value="<?= $c['id_categorie'] ?>" <?= (isset($_GET['search_categorie']) && $_GET['search_categorie'] == $c['id_categorie']) ? 'selected' : '' ?>><?= htmlspecialchars($c['nom_categorie']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div>
                                    <label class="form-label">État</label>
                                    <select name="search_etat" class="form-select">
                                        <option value="">Tous</option>
                                        <option value="disponible" <?= (isset($_GET['search_etat']) && $_GET['search_etat'] == 'disponible') ? 'selected' : '' ?>>Disponible</option>
                                        <option value="en location" <?= (isset($_GET['search_etat']) && $_GET['search_etat'] == 'en location') ? 'selected' : '' ?>>En location</option>
                                        <option value="maintenance" <?= (isset($_GET['search_etat']) && $_GET['search_etat'] == 'maintenance') ? 'selected' : '' ?>>Maintenance</option>
                                        <option value="endommagé" <?= (isset($_GET['search_etat']) && $_GET['search_etat'] == 'endommagé') ? 'selected' : '' ?>>Endommagé</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="form-label">Prix Max (DT)</label>
                                    <input type="number" name="search_prix_max" class="form-control" min="0" step="0.01" value="<?= isset($_GET['search_prix_max']) ? htmlspecialchars($_GET['search_prix_max']) : '' ?>">
                                </div>
                                <div>
                                    <label class="form-label">Disponibilité</label>
                                    <select name="search_dispo" class="form-select">
                                        <option value="">Peu importe</option>
                                        <option value="oui" <?= (isset($_GET['search_dispo']) && $_GET['search_dispo'] == 'oui') ? 'selected' : '' ?>>En stock (> 0)</option>
                                    </select>
                                </div>
                                <div style="display: flex; align-items: flex-end;">
                                    <button type="submit" class="btn btn-primary" style="width: 100%;">Filtrer</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Tous les équipements</div>
                        <?php if($_SESSION['user_role'] == 'responsable'): ?>
                            <a href="index.php?action=add_equipment" class="btn btn-primary">➕ Nouvel équipement</a>
                        <?php endif; ?>
                    </div>
                    <div class="card-body" style="padding: 0;">
                        <div class="table-container" style="border:none; box-shadow:none; border-radius:0;">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Équipement</th>
                                        <th>Catégorie</th>
                                        <th>Prix/j</th>
                                        <th>Stock</th>
                                        <th>État</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($equipments) > 0): ?>
                                        <?php foreach ($equipments as $e): ?>
                                        <tr>
                                            <td style="color: var(--text-muted); font-weight: 500;">#<?= $e['id_equipement'] ?></td>
                                            <td style="font-weight: 600;">
                                                <?= htmlspecialchars($e['nom']) ?>
                                                <?php if($e['stock_actuel'] <= $e['seuil_alerte']): ?>
                                                    <div style="font-size: 0.75rem; color: var(--danger); margin-top: 4px; font-weight: bold;">⚠ Stock faible (Seuil: <?= $e['seuil_alerte'] ?>)</div>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= htmlspecialchars($e['nom_categorie']) ?></td>
                                            <td><?= htmlspecialchars($e['prix_journalier']) ?> DT</td>
                                            <td>
                                                <span style="font-weight: bold; <?= $e['stock_actuel'] <= $e['seuil_alerte'] ? 'color: var(--danger);' : '' ?>">
                                                    <?= htmlspecialchars($e['stock_actuel']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php 
                                                $etat = $e['etat'];
                                                if($etat == 'disponible') echo '<span class="badge badge-available">Disponible</span>';
                                                elseif($etat == 'en location') echo '<span class="badge badge-rented">En location</span>';
                                                elseif($etat == 'maintenance') echo '<span class="badge badge-maintenance">Maintenance</span>';
                                                else echo '<span class="badge badge-damaged">Endommagé</span>';
                                                ?>
                                            </td>
                                            <td>
                                                <a href="index.php?action=detail_equipment&id=<?= $e['id_equipement'] ?>" class="btn btn-primary" style="padding: 4px 10px; font-size: 0.8rem; margin-right: 4px;">Détails</a>
                                                <?php if($_SESSION['user_role'] == 'responsable'): ?>
                                                    <a href="index.php?action=edit_equipment&id=<?= $e['id_equipement'] ?>" class="btn btn-warning" style="padding: 4px 10px; font-size: 0.8rem; margin-right: 4px;">Modifier</a>
                                                    <a href="index.php?action=delete_equipment&id=<?= $e['id_equipement'] ?>" class="btn btn-danger" style="padding: 4px 10px; font-size: 0.8rem;" onclick="return confirm('Confirmez-vous la suppression de cet équipement ?');">Supprimer</a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" style="text-align: center; padding: 24px; color: var(--text-muted);">Aucun équipement ne correspond à vos critères.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
<?php 
$content = ob_get_clean();
require 'view/backoffice/layout.php';
?>
