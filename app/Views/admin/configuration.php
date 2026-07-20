<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($page_title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold text-info" href="<?= base_url('admin/dashboard') ?>">📊 M-Money Admin</a>
        <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-outline-light btn-sm">Retour Dashboard</a>
    </div>
</nav>

<div class="container my-5">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success border-0 shadow-sm mb-4"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Formulaire Ajouter un préfixe -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title fw-bold text-dark mb-4">⚙️ Configurer un Préfixe</h5>
                    <form action="<?= base_url('admin/configuration/ajouter-prefixe') ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="id_operateur" class="form-label text-muted">Opérateur cible</label>
                            <select class="form-select" id="id_operateur" name="id_operateur" required>
                                <?php foreach ($operateurs as $op): ?>
                                    <option value="<?= $op['id'] ?>"><?= esc($op['nom']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="prefixe" class="form-label text-muted">Nouveau Préfixe</label>
                            <input type="text" class="form-control" id="prefixe" name="prefixe" placeholder="Ex: 033" maxlength="5" required>
                        </div>
                        <button type="submit" class="btn btn-info w-100 text-white fw-bold">Ajouter le préfixe</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Liste des Barèmes de Frais Actuels -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 fw-bold text-secondary">📋 Barèmes de Frais Actuels</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-uppercase fs-7">
                                <tr>
                                    <th class="ps-4">Opérateur</th>
                                    <th>Opération</th>
                                    <th>Tranche Min</th>
                                    <th>Tranche Max</th>
                                    <th class="text-end pe-4">Frais</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($baremes as $b): ?>
                                <tr>
                                    <td class="ps-4 fw-bold"><?= esc($b['operateur_nom']) ?></td>
                                    <td><?= esc($b['operation_libelle']) ?></td>
                                    <td><?= number_format($b['montant_min'], 0, ',', ' ') ?> Ar</td>
                                    <td><?= $b['montant_max'] ? number_format($b['max'], 0, ',', ' ') . ' Ar' : '∞' ?></td>
                                    <td class="text-end fw-bold text-danger pe-4">
                                        <?= esc($b['valeur_frais']) ?> <?= $b['type_frais'] === 'POURCENTAGE' ? '%' : 'Ar' ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>