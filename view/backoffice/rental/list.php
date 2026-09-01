<?php 
$pageTitle = 'Gestion des Locations';
ob_start();
?>
            <?php if (isset($_GET['success'])): ?>
                <div class="alert" style="background: var(--success-bg); color: var(--success-text); border: 1px solid var(--success);">
                    ✅ <?php
                    $msgs = ['validated' => 'Location confirmée avec succès.', 'cancelled' => 'Location annulée.', 'returned' => 'Retour enregistré avec succès.'];
                    echo $msgs[$_GET['success']] ?? 'Opération réussie.';
                    ?>
                </div>
            <?php endif; ?>
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger">
                    ⚠ <?php
                    $errs = ['not_available' => "L'équipement n'est plus disponible pour ces dates.", 'invalid_action' => "Action non autorisée pour ce statut."];
                    echo $errs[$_GET['error']] ?? 'Une erreur est survenue.';
                    ?>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <div class="card-title">Toutes les demandes de location</div>
                </div>
                <div class="card-body" style="padding: 0;">
                    <div class="table-container" style="border:none; box-shadow:none; border-radius:0;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Client</th>
                                    <th>Équipement</th>
                                    <th>Dates</th>
                                    <th>Durée</th>
                                    <th>Montant</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($rentals) > 0): ?>
                                    <?php foreach ($rentals as $r): ?>
                                    <?php
                                        $debut = new DateTime($r['date_debut']);
                                        $fin = new DateTime($r['date_fin']);
                                        $duree = $debut->diff($fin)->days + 1;
                                    ?>
                                    <tr>
                                        <td style="color: var(--text-muted); font-weight: 500;">#<?= $r['id_location'] ?></td>
                                        <td style="font-weight: 500;"><?= htmlspecialchars($r['client_prenom'] . ' ' . $r['client_nom']) ?></td>
                                        <td><?= htmlspecialchars($r['equipement_nom']) ?></td>
                                        <td style="font-size: 0.85rem;"><?= $r['date_debut'] ?> → <?= $r['date_fin'] ?></td>
                                        <td><?= $duree ?> j</td>
                                        <td style="font-weight: 600; color: var(--success);"><?= number_format($r['montant_total'], 2) ?> DT</td>
                                        <td>
                                            <?php
                                            $s = $r['statut'];
                                            if ($s === 'en attente') echo '<span class="badge badge-maintenance">En attente</span>';
                                            elseif ($s === 'validée') echo '<span class="badge badge-rented">En cours</span>';
                                            elseif ($s === 'terminée') echo '<span class="badge badge-available">Terminée</span>';
                                            elseif ($s === 'annulée') echo '<span class="badge badge-damaged">Annulée</span>';
                                            ?>
                                        </td>
                                        <td style="white-space: nowrap;">
                                            <a href="index.php?action=detail_rental&id=<?= $r['id_location'] ?>" class="btn btn-primary" style="padding: 4px 8px; font-size: 0.78rem; margin-right: 2px;">Détails</a>
                                            <?php if ($r['statut'] === 'en attente'): ?>
                                                <a href="index.php?action=validate_rental&id=<?= $r['id_location'] ?>" class="btn btn-success" style="padding: 4px 8px; font-size: 0.78rem; margin-right: 2px;" onclick="return confirm('Valider cette location ?');">Valider</a>
                                                <a href="index.php?action=cancel_rental&id=<?= $r['id_location'] ?>" class="btn btn-danger" style="padding: 4px 8px; font-size: 0.78rem;" onclick="return confirm('Annuler cette location ?');">Refuser</a>
                                            <?php elseif ($r['statut'] === 'validée'): ?>
                                                <a href="index.php?action=return_rental&id=<?= $r['id_location'] ?>" class="btn btn-warning" style="padding: 4px 8px; font-size: 0.78rem;">Retour</a>
                                            <?php endif; ?>
                                            <?php if ($r['statut'] !== 'annulée'): ?>
                                                <div style="margin-top: 4px; display: flex; gap: 4px; flex-wrap: wrap;">
                                                    <a href="index.php?action=pdf_contract&id=<?= $r['id_location'] ?>" target="_blank" class="btn btn-outline" style="padding: 3px 7px; font-size: 0.72rem; border-color: #2563eb; color: #2563eb;">📄 Contrat</a>
                                                    <a href="index.php?action=pdf_invoice&id=<?= $r['id_location'] ?>" target="_blank" class="btn btn-outline" style="padding: 3px 7px; font-size: 0.72rem; border-color: #10b981; color: #10b981;">🧾 Facture</a>
                                                    <a href="index.php?action=pdf_receipt&id=<?= $r['id_location'] ?>" target="_blank" class="btn btn-outline" style="padding: 3px 7px; font-size: 0.72rem; border-color: #f59e0b; color: #f59e0b;">✅ Reçu</a>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="8" style="text-align:center; padding: 24px; color: var(--text-muted);">Aucune demande de location pour l'instant.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
<?php 
$content = ob_get_clean();
require 'view/backoffice/layout.php';
?>
