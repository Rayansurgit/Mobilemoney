<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Portefeuille</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f1f5f9; }
        .mobile-container { max-width: 450px; margin: 0 auto; background: #ffffff; min-height: 100vh; box-shadow: 0 0 20px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<div class="mobile-container d-flex flex-column">
    <div class="bg-primary text-white p-4 rounded-bottom-4 shadow-sm text-center">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="fw-bold small opacity-75">Compte : <?= esc($client['numero']) ?></span>
            <a href="<?= base_url('client/logout') ?>" class="text-white text-decoration-none small opacity-75">Quitter</a>
        </div>
        <p class="mb-1 text-uppercase small tracking-wide opacity-70">Solde disponible</p>
        <h1 class="fw-bold mb-0"><?= number_format($client['solde'], 2, ',', ' ') ?> <span class="fs-5">Ar</span></h1>
    </div>

    <div class="p-4">
        <h6 class="text-secondary fw-bold mb-3">Opérations rapides</h6>
        <div class="row g-3 text-center">
            <div class="col-4">
                <a href="<?= base_url('client/operation/depot') ?>" class="card border-0 bg-light p-3 text-decoration-none text-dark rounded-3 shadow-xs">
                    <span class="fs-3 mb-1">📥</span>
                    <span class="small fw-bold">Dépôt</span>
                </a>
            </div>
            <div class="col-4">
                <a href="<?= base_url('client/operation/retrait') ?>" class="card border-0 bg-light p-3 text-decoration-none text-dark rounded-3 shadow-xs">
                    <span class="fs-3 mb-1">📤</span>
                    <span class="small fw-bold">Retrait</span>
                </a>
            </div>
            <div class="col-4">
                <a href="<?= base_url('client/operation/transfert') ?>" class="card border-0 bg-light p-3 text-decoration-none text-dark rounded-3 shadow-xs">
                    <span class="fs-3 mb-1">💸</span>
                    <span class="small fw-bold">Transfert</span>
                </a>
            </div>
        </div>
    </div>

    <div class="p-4 flex-grow-1">
        <h6 class="text-secondary fw-bold mb-3">Historique des transactions</h6>
        <div class="list-group list-group-flush">
            <?php if (!empty($transactions)): ?>
                <?php foreach ($transactions as $t): ?>
                    <div class="list-group-item px-0 border-0 d-flex justify-content-between align-items-center py-3 border-bottom border-light">
                        <div>
                            <h6 class="mb-0 fw-bold text-dark"><?= esc($t['operation_libelle']) ?></h6>
                            <small class="text-muted"><?= date('d/m/Y H:i', strtotime($t['date_transaction'])) ?></small>
                        </div>
                        <div class="text-end">
                            <!-- Si le client actuel est le bénéficiaire d'un transfert, le montant est positif -->
                            <?php if ($t['operation_code'] === 'TRANSFERT' && $t['id_client_destination'] == $client['id']): ?>
                                <span class="fw-bold text-success">+<?= number_format($t['montant_brut'], 0, ',', ' ') ?> Ar</span>
                            <?php else: ?>
                                <span class="fw-bold text-danger">-<?= number_format($t['montant_net'], 0, ',', ' ') ?> Ar</span>
                                <br><small class="text-muted fs-8">Frais: <?= number_format($t['frais'], 0, ',', ' ') ?> Ar</small>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center text-muted small py-4">Aucune opération effectuée.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>