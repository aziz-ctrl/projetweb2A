<?php 
$pageTitle = 'Retour Équipement — Location #' . $rental['id_location'];
ob_start();
?>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger">⚠ <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="card" style="max-width: 600px;">
                <div class="card-header">
                    <div class="card-title">Enregistrer le retour</div>
                </div>
                <div class="card-body">
                    <div style="background: var(--background); border-radius: var(--radius-md); padding: 16px; margin-bottom: 24px; border: 1px solid var(--border);">
                        <strong><?= htmlspecialchars($rental['equipement_nom']) ?></strong><br>
                        <span style="color: var(--text-muted); font-size: 0.9rem;">
                            Client : <?= htmlspecialchars($rental['client_prenom'] . ' ' . $rental['client_nom']) ?> |
                            Période : <?= $rental['date_debut'] ?> → <?= $rental['date_fin'] ?> |
                            Montant base : <?= number_format($rental['montant_total'], 2) ?> DT
                        </span>
                    </div>

                    <form id="form-return" method="POST" action="index.php?action=return_rental&id=<?= $rental['id_location'] ?>" class="form">
                        <div class="form-group" style="display:flex; gap:16px;">
                            <div style="flex:1;">
                                <label class="form-label">Date de retour effectif</label>
                                <input type="date" name="date_retour" class="form-control" value="<?= date('Y-m-d') ?>">
                            </div>
                            <div style="flex:1;">
                                <label class="form-label">État de l'équipement au retour</label>
                                <select name="etat_retour" class="form-select">
                                    <option value="disponible">✅ Bon état — Remis disponible</option>
                                    <option value="maintenance">🔧 Maintenance nécessaire</option>
                                    <option value="endommagé">💥 Endommagé</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Frais additionnels (DT) - Optionnel</label>
                            <input type="text" name="frais_additionnels" class="form-control" value="0.00" placeholder="Ex: 15.00">
                            <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 4px;">Frais de réparation, retard, nettoyage, etc.</div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Commentaire de retour</label>
                            <textarea name="commentaire" class="form-control" rows="3" placeholder="Notes sur l'état de l'équipement, raisons des frais, etc."></textarea>
                        </div>

                        <div class="form-actions mt-3">
                            <button type="submit" class="btn btn-primary" onclick="return confirm('Confirmer le retour de cet équipement ?')">Valider le retour</button>
                            <a href="index.php?action=list_rentals" class="btn btn-outline">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
<script src="view/js/controle.js"></script>
<?php 
$content = ob_get_clean();
require 'view/backoffice/layout.php';
?>
