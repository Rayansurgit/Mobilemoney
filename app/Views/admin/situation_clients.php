<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Situation des Clients</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<!-- Barre de navigation simple -->
<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="#"><i class="bi bi-shield-lock-fill"></i> M-Money Admin</a>
        <div class="d-flex">
            <span class="navbar-text text-white me-3">
                <i class="bi bi-person-circle"></i> <?= session()->get('admin_username') ?>
            </span>
            <a href="<?= base_url('admin/logout') ?>" class="btn btn-outline-danger btn-sm">Déconnexion</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-people-fill text-secondary"></i> Situation des Comptes Clients</h2>
        <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Retour au Dashboard
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-3">ID</th>
                            <th>Nom & Prénom</th>
                            <th>Numéro de Téléphone</th>
                            <th class="text-end">Solde Actuel</th>
                            <th class="text-center">Date d'Inscription</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($clients)): ?>
                            <?php foreach ($clients as $client): ?>
                                <tr>
                                    <td class="ps-3 fw-bold text-secondary">#<?= $client['client_id'] ?></td>
                                    <td><?= esc($client['client_nom']) ?> <?= esc($client['client_prenom']) ?></td>
                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            <i class="bi bi-telephone text-primary"></i> <?= esc($client['client_numero']) ?>
                                        </span>
                                    </td>
                                    <td class="text-end fw-bold">
                                        <span class="<?= $client['solde_actuel'] > 0 ? 'text-success' : 'text-danger' ?>">
                                            <?= number_format($client['solde_actuel'], 2, ',', ' ') ?> Ar
                                        </span>
                                    </td>
                                    <td class="text-center text-muted">
                                        <i class="bi bi-calendar3"></i> <?= date('d/m/Y H:i', strtotime($client['date_inscription'])) ?>
                                    </td>
                                </tr>
                            <?php foreach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="bi bi-exclamation-circle fs-4 d-block mb-2"></i>
                                    Aucun compte client trouvé dans la base de données.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>