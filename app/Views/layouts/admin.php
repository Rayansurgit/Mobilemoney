<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $page_title ?? 'Administration' ?></title>
    <!-- Tu pourras lier ici ton CSS exporté de Figma ou un framework comme Bootstrap -->
    <style>
        body { font-family: sans-serif; margin: 0; display: flex; }
        .sidebar { width: 250px; background: #2c3e50; color: white; height: 100vh; padding: 20px; }
        .sidebar a { color: white; display: block; padding: 10px 0; text-decoration: none; }
        .sidebar a:hover { color: #1abc9c; }
        .main-content { flex-1: 1; padding: 30px; background: #f8f9fa; width: 100%; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

    <!-- Barre latérale de navigation -->
    <div class="sidebar">
        <h2>M-Money Admin</h2>
        <hr>
        <a href="<?= base_url('admin/dashboard') ?>">📊 Situation des Gains</a>
        <a href="<?= base_url('admin/clients') ?>">👥 Comptes Clients</a>
        <a href="<?= base_url('admin/configuration') ?>">⚙️ Configurations</a>
        <br><br>
        <a href="<?= base_url('admin/login') ?>" style="color: #e74c3c;">Déconnexion</a>
    </div>

    <!-- Contenu dynamique de la page -->
    <div class="main-content">
        <h1><?= $page_title ?></h1>
        <!-- C'est ici que CodeIgniter va injecter le contenu de tes vues spécifiques -->
        <?= $this->renderSection('content') ?>
    </div>

</body>
</html>