<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Mobile Money</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .mobile-frame { max-width: 420px; min-height: 100vh; display: flex; flex-direction: column; justify-content: center; }
    </style>
</head>
<body class="bg-dark">

<div class="container mobile-frame"> 
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <div class="card-body p-5 text-center bg-white">
            <span class="fs-1">💸</span>
            <h3 class="fw-bold text-dark mt-3 mb-1">M-Money</h3>
            <p class="text-muted small mb-4">Entrez votre numéro pour accéder à votre espace</p>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger border-0 small py-2 mb-3"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <form action="<?= base_url('client/login/process') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="form-floating mb-4">
                    <input type="tel" class="form-control rounded-3" id="numero" name="numero" placeholder="03XXXXXXXX" required>
                    <label for="numero">Numéro de téléphone</label>
                </div>
                <button type="submit" class="btn btn-primary w-100 btn-lg rounded-3 fw-bold">Se connecter</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>