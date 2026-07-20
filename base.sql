PRAGMA foreign_keys = ON;

DROP VIEW IF EXISTS `v_situation_comptes_clients`;
DROP VIEW IF EXISTS `v_situation_gains_frais`;
DROP TABLE IF EXISTS `transaction`;
DROP TABLE IF EXISTS `client`;
DROP TABLE IF EXISTS `configuration`;
DROP TABLE IF EXISTS `operateur`;
DROP TABLE IF EXISTS `type`;

-- Table des Types d'opérations
CREATE TABLE `type` (
    `id` INTEGER PRIMARY KEY AUTOINCREMENT,
    `libelle` TEXT NOT NULL UNIQUE,            -- ex: 'DEPOT', 'RETRAIT', 'TRANSFERT'
    `description` TEXT NULL
);

-- Table des Opérateurs
CREATE TABLE `operateur` (
    `id` INTEGER PRIMARY KEY AUTOINCREMENT,
    `nom` TEXT NOT NULL UNIQUE,                -- ex: 'Mvola', 'AirtelMoney', 'OrangeMoney'
    `prefixes` TEXT NOT NULL,                 -- ex: '034,038' (stocké en texte pour le 0)
    `date_creation` DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table de Configuration des Barèmes (Frais par tranche)
CREATE TABLE `configuration` (
    `id` INTEGER PRIMARY KEY AUTOINCREMENT,
    `id_operateur` INTEGER NOT NULL,
    `id_type` INTEGER NOT NULL,
    `min` REAL NOT NULL,                      -- Borne minimale de la tranche
    `max` REAL NULL,                          -- Borne maximale (NULL = 'et plus')
    `type_frais` TEXT NOT NULL,               -- Remplaçant de l'ENUM
    `frais` REAL NOT NULL,                    -- Valeur du frais (ex: 150.00 ou 1.5)
    FOREIGN KEY (`id_operateur`) REFERENCES `operateur`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`id_type`) REFERENCES `type`(`id`) ON DELETE CASCADE,
    CHECK (`type_frais` IN ('FIXE', 'POURCENTAGE'))
);

-- Table des Clients
CREATE TABLE `client` (
    `id` INTEGER PRIMARY KEY AUTOINCREMENT,
    `nom` TEXT NOT NULL,
    `prenom` TEXT NOT NULL,
    `numero` TEXT NOT NULL UNIQUE, 
    'password' TEXT NOT NULL UNIQUE,   -- Numéro unique (ex: '0341122233')
    `solde` REAL DEFAULT 0.00,                -- Solde actuel du compte
    `date_creation` DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table des Transactions
CREATE TABLE `transaction` (
    `id` INTEGER PRIMARY KEY AUTOINCREMENT,
    `id_operateur` INTEGER NOT NULL,
    `id_type` INTEGER NOT NULL,
    `id_client` INTEGER NOT NULL,
    `montant` REAL NOT NULL,                  -- Montant brut saisi
    `frais_applique` REAL NOT NULL,           -- Frais figé au moment T
    `montant_final` REAL NOT NULL,            -- Montant net calculé
    `date_transaction` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`id_operateur`) REFERENCES `operateur`(`id`),
    FOREIGN KEY (`id_type`) REFERENCES `type`(`id`),
    FOREIGN KEY (`id_client`) REFERENCES `client`(`id`)
);

CREATE TABLE `admin` (
    `id` INTEGER PRIMARY KEY AUTOINCREMENT,
    `username` TEXT NOT NULL UNIQUE,
    `password` TEXT NOT NULL
);

-- Vue 1 : Situation gain via les différents frais (Retrait et Transfert uniquement)
CREATE VIEW `v_situation_gains_frais` AS
SELECT 
    o.nom AS operateur_nom,
    t.libelle AS operation_libelle,
    COUNT(tr.id) AS nombre_operations,
    SUM(tr.montant) AS volume_total,
    SUM(tr.frais_applique) AS total_gains
FROM `transaction` tr
JOIN `operateur` o ON tr.id_operateur = o.id
JOIN `type` t ON tr.id_type = t.id
WHERE t.libelle IN ('RETRAIT', 'TRANSFERT')
GROUP BY tr.id_operateur, tr.id_type;

-- Vue 2 : Situation des comptes clients
CREATE VIEW `v_situation_comptes_clients` AS
SELECT 
    id AS client_id,
    nom AS client_nom,
    prenom AS client_prenom,
    numero AS client_numero,
    solde AS solde_actuel,
    date_creation AS date_inscription
FROM `client`;

-- 4. INSERTION DES DONNÉES 

INSERT INTO `admin` (`username`, `password`) VALUES ('admin', '1234');

-- Données des Types
INSERT INTO `type` (`libelle`, `description`) VALUES 
('DEPOT', 'Dépôt d''argent sur le compte client'),
('RETRAIT', 'Retrait d''argent depuis le compte client'),
('TRANSFERT', 'Transfert d''argent de client à client');

-- Données des Opérateurs
INSERT INTO `operateur` (`nom`, `prefixes`) VALUES 
('Mvola', '034,038'),
('AirtelMoney', '033'),
('OrangeMoney', '032,037');

-- Données de Configuration des Barèmes (Exemple Mvola & Airtel)
-- Retrait Mvola : 0-5000 Ar -> 100 Ar fixe | 5001-20000 Ar -> 300 Ar fixe | >20000 Ar -> 1.5%
INSERT INTO `configuration` (`id_operateur`, `id_type`, `min`, `max`, `type_frais`, `frais`) VALUES 
(1, 2, 0, 5000, 'FIXE', 100.00),
(1, 2, 5001, 20000, 'FIXE', 300.00),
(1, 2, 20001, NULL, 'POURCENTAGE', 1.5),
-- Transfert Airtel : Tous montants -> 1%
(2, 3, 0, NULL, 'POURCENTAGE', 1.0);

-- Données des Clients
INSERT INTO `client` (`nom`, `prenom`, `numero`, `solde`) VALUES 
('Rabe', 'Jean', '0341122233', 50000.00),
('Rakoto', 'Paul', '0334455566', 12500.00),
('Rasoa', 'Marie', '0327788899', 350000.00);

-- Données de Simulation de Transactions Passées (Pour alimenter les vues de gains)
INSERT INTO `transaction` (`id_operateur`, `id_type`, `id_client`, `montant`, `frais_applique`, `montant_final`) VALUES 
(1, 2, 1, 4000.00, 100.00, 4100.00),    -- Retrait Mvola de Jean (Tranche fixe 100 Ar)
(1, 2, 3, 30000.00, 450.00, 30450.00),  -- Retrait Mvola de Marie (Tranche 1.5% de 30k = 450 Ar)
(2, 3, 2, 10000.00, 100.00, 10100.00);  -- Transfert Airtel de Paul (Tranche 1% de 10k = 100 Ar)