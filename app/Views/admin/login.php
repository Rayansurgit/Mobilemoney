<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .login-container { max-width: 400px; margin-top: 10%; }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center">
    <div class="card login-container shadow-sm w-100">
        <div class="card-header bg-dark text-white text-center py-3">
            <h4 class="mb-0">Espace Admin</h4>
        </div>
        <div class="card-body p-4">
            
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger py-2 text-center" role="alert">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('admin/login') ?>" method="POST">
                <?= csrf_field() ?> 
                
                <div class="mb-3">
                    <label for="username" class="form-label">Identifiant</label>
                    <input type="text" name="username" id="username" class="form-control" required placeholder="ex: admin" autocomplete="off">
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" name="password" id="password" class="form-control" required placeholder="••••••••"> <!-- mdp 1234 -->
                </div>

                <button type="submit" class="btn btn-dark w-100 py-2">Se connecter</button>
            </form>
            
        </div>
    </div>
</div>

</body>
</html>