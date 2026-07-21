<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($page_title) ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold text-info" href="#">📊 M-Money Admin</a>
        <div class="d-flex">
            <a href="<?= base_url('admin/configuration') ?>" class="btn btn-outline-light btn-sm me-2">⚙️ Configuration</a>
            <!-- <a href="<?= base_url('admin/logout') ?>" class="btn btn-danger btn-sm">Déconnexion</a> -->
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="row g-4">
        <!-- Section Gains Opérateurs -->
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 fw-bold text-secondary">📈 Situation des Gains par Réseau</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-uppercase fs-7">
                                <tr>
                                    <th class="ps-4">Opérateur</th>
                                    <th>Type d'Opération</th>
                                    <th class="text-end">Volume Transité</th>
                                    <th class="text-end pe-4">Total Gains (Frais)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($gains)): ?>
                                    <?php foreach ($gains as $row): ?>
                                        <tr>
                                            <td class="ps-4 fw-bold"><?= esc($row['operateur_nom']) ?></td>
                                            <td>
                                                <span class="badge <?= $row['operation_libelle'] === 'Retrait' ? 'bg-warning text-dark' : 'bg-success' ?>">
                                                    <?= esc($row['operation_libelle']) ?>
                                                </span>
                                            </td>
                                            <td class="text-end text-muted"><?= number_format($row['volume_total'], 2, ',', ' ') ?> Ar</td>
                                            <td class="text-end fw-bold text-success pe-4">+ <?= number_format($row['total_gains'], 2, ',', ' ') ?> Ar</td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="4" class="text-center text-muted py-4">Aucune transaction enregistrée pour le moment.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section Comptes Clients -->
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 fw-bold text-secondary">👥 Surveillance des Comptes Clients</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-uppercase fs-7">
                                <tr>
                                    <th class="ps-4">Numéro de Téléphone</th>
                                    <th class="text-end pe-4">Solde Actuel</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($clients)): ?>
                                    <?php foreach ($clients as $client): ?>
                                        <tr>
                                            <td class="ps-4"><code class="fw-bold fs-6 text-dark"><?= esc($client['numero']) ?></code></td>
                                            <td class="text-end fw-bold text-dark pe-4"><?= number_format($client['solde'], 2, ',', ' ') ?> Ar</td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="2" class="text-center text-muted py-4">Aucun client actif dans la base.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>