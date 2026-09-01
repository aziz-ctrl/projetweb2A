<?php $pageTitle = 'Dashboard'; ?>
<?php ob_start(); ?>

<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-icon">🔧</div>
        <div class="kpi-content">
            <div class="kpi-label">Total Équipements</div>
            <div class="kpi-value"><?= $total_equipments ?></div>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon kpi-success">✅</div>
        <div class="kpi-content">
            <div class="kpi-label">Disponibles</div>
            <div class="kpi-value"><?= $available_equipments ?></div>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon kpi-info">🔄</div>
        <div class="kpi-content">
            <div class="kpi-label">En Location</div>
            <div class="kpi-value"><?= $rented_equipments ?></div>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon kpi-warning">⚠️</div>
        <div class="kpi-content">
            <div class="kpi-label">Maintenance</div>
            <div class="kpi-value"><?= $maintenance_equipments ?></div>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon kpi-danger">❌</div>
        <div class="kpi-content">
            <div class="kpi-label">Endommagés</div>
            <div class="kpi-value"><?= $damaged_equipments ?></div>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon kpi-purple">📝</div>
        <div class="kpi-content">
            <div class="kpi-label">Demandes en attente</div>
            <div class="kpi-value"><?= $pending_rentals ?></div>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon kpi-blue">📅</div>
        <div class="kpi-content">
            <div class="kpi-label">Locations en cours</div>
            <div class="kpi-value"><?= $active_rentals ?></div>
        </div>
    </div>
</div>

<div class="dashboard-grids">
    <!-- Alertes Stock -->
    <div class="card">
        <div class="card-header">
            <div class="card-title">🚨 Alertes de Stock</div>
        </div>
        <div class="card-body">
            <?php if (empty($low_stock_alerts)): ?>
                <p class="text-muted">Aucune alerte de stock.</p>
            <?php else: ?>
                <table class="bo-table">
                    <thead>
                        <tr>
                            <th>Équipement</th>
                            <th>Stock</th>
                            <th>Seuil</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($low_stock_alerts as $alert): ?>
                            <tr>
                                <td><?= htmlspecialchars($alert['nom']) ?></td>
                                <td><span class="badge badge-danger"><?= htmlspecialchars($alert['stock_actuel']) ?></span></td>
                                <td><?= htmlspecialchars($alert['seuil_alerte']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <!-- Retours à contrôler -->
    <div class="card">
        <div class="card-header">
            <div class="card-title">⏰ Retours Imminents / En Retard</div>
        </div>
        <div class="card-body">
            <?php if (empty($pending_returns)): ?>
                <p class="text-muted">Aucun retour prévu prochainement.</p>
            <?php else: ?>
                <table class="bo-table">
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Équipement</th>
                            <th>Date fin</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pending_returns as $ret): ?>
                            <tr>
                                <td><?= htmlspecialchars($ret['client_nom'] . ' ' . $ret['client_prenom']) ?></td>
                                <td><?= htmlspecialchars($ret['equipement_nom']) ?></td>
                                <td>
                                    <?php 
                                        $is_late = (strtotime($ret['date_fin']) < time());
                                    ?>
                                    <span class="badge <?= $is_late ? 'badge-danger' : 'badge-warning' ?>">
                                        <?= date('d/m/Y', strtotime($ret['date_fin'])) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="index.php?action=return_rental&id=<?= $ret['id_location'] ?>" class="btn btn-sm btn-primary">Gérer retour</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
require 'view/backoffice/layout.php';
?>
