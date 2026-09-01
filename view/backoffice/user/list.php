<?php 
$pageTitle = 'Gestion des Utilisateurs';
ob_start();
?>
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Liste des utilisateurs</div>
                        <?php if($_SESSION['user_role'] == 'responsable'): ?>
                            <a href="index.php?action=add_user" class="btn btn-primary">➕ Ajouter un utilisateur</a>
                        <?php endif; ?>
                    </div>
                    <div class="card-body" style="padding: 0;">
                        <div class="table-container" style="border:none; box-shadow:none; border-radius:0;">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nom Complet</th>
                                        <th>Email</th>
                                        <th>Rôle</th>
                                        <?php if($_SESSION['user_role'] == 'responsable'): ?>
                                        <th>Actions</th>
                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($users as $u): ?>
                                    <tr>
                                        <td style="color: var(--text-muted); font-weight: 500;">#<?= $u['id_utilisateur'] ?></td>
                                        <td style="font-weight: 500;"><?= htmlspecialchars($u['nom'] . ' ' . $u['prenom']) ?></td>
                                        <td><?= htmlspecialchars($u['email']) ?></td>
                                        <td>
                                            <?php 
                                            $r = $u['role'];
                                            if($r == 'responsable') echo '<span class="badge badge-maintenance">Responsable</span>';
                                            elseif($r == 'agent') echo '<span class="badge badge-rented">Agent</span>';
                                            else echo '<span class="badge badge-gray">Client</span>';
                                            ?>
                                        </td>
                                        
                                        <?php if($_SESSION['user_role'] == 'responsable'): ?>
                                        <td>
                                            <a href="index.php?action=edit_user&id=<?= $u['id_utilisateur'] ?>" class="btn btn-warning" style="padding: 4px 10px; font-size: 0.8rem; margin-right: 4px;">Modifier</a>
                                            <a href="index.php?action=delete_user&id=<?= $u['id_utilisateur'] ?>" class="btn btn-danger" style="padding: 4px 10px; font-size: 0.8rem;" onclick="return confirm('Confirmez-vous la suppression ?');">Supprimer</a>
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
