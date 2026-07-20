<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($page_title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f1f5f9; }
        .mobile-container { max-width: 450px; margin: 0 auto; background: #ffffff; min-height: 100vh; }
    </style>
</head>
<body>

<div class="mobile-container p-4 d-flex flex-column">
    <div class="d-flex align-items-center mb-4">
        <a href="<?= base_url('client/dashboard') ?>" class="btn btn-light rounded-circle me-3">⬅️</a>
        <h4 class="fw-bold m-0 text-dark"><?= esc($page_title) ?></h4>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger border-0 shadow-sm mb-3"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <form action="<?= base_url('transaction/executer') ?>" method="POST" class="mt-2">
        <?= csrf_field() ?>
        <input type="hidden" name="type_operation" value="<?= esc($type) ?>">

        <div class="mb-4">
            <label for="montant" class="form-label fw-bold text-secondary">Montant de l'opération (Ar)</label>
            <input type="number" class="form-control form-control-lg rounded-3" id="montant" name="montant" placeholder="Ex: 10000" min="100" required>
        </div>

        <?php if ($type === 'TRANSFERT'): ?>
            <div class="mb-4">
                <label for="destinataire" class="form-label fw-bold text-secondary">Numéro du bénéficiaire</label>
                <input type="tel" class="form-control form-control-lg rounded-3" id="destinataire" name="destinataire" placeholder="03XXXXXXXX" required>
            </div>
        <?php endif; ?>

        <button type="submit" class="btn btn-primary btn-lg w-100 rounded-3 fw-bold mt-3 shadow-sm">Confirmer</button>
    </form>
</div>

</body>
</html>