PRAGMA foreign_keys = ON;

DROP VIEW IF EXISTS `v_situation_comptes_clients`;
DROP VIEW IF EXISTS `v_situation_gains_frais`;
DROP TABLE IF EXISTS `transaction`;
DROP TABLE IF EXISTS `client`;
DROP TABLE IF EXISTS `configuration`;
DROP TABLE IF EXISTS `operateur`;
DROP TABLE IF EXISTS `type`;
DROP TABLE IF EXISTS `admin`;

CREATE TABLE `admin` (
    `id` INTEGER PRIMARY KEY AUTOINCREMENT,
    `username` TEXT NOT NULL UNIQUE,
    `password` TEXT NOT NULL
);

CREATE TABLE `type` (
    `id` INTEGER PRIMARY KEY AUTOINCREMENT,
    `libelle` TEXT NOT NULL UNIQUE,            
    `description` TEXT NULL
);

CREATE TABLE `operateur` (
    `id` INTEGER PRIMARY KEY AUTOINCREMENT,
    `nom` TEXT NOT NULL UNIQUE,              
    `prefixes` TEXT NOT NULL,             
    `date_creation` DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE `configuration` (
    `id` INTEGER PRIMARY KEY AUTOINCREMENT,
    `id_operateur` INTEGER NOT NULL,
    `id_type` INTEGER NOT NULL,
    `min` REAL NOT NULL,
    `max` REAL NULL,
    `type_frais` TEXT NOT NULL,
    `frais` REAL NOT NULL,
    FOREIGN KEY (`id_operateur`) REFERENCES `operateur`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`id_type`) REFERENCES `type`(`id`) ON DELETE CASCADE,
    CHECK (`type_frais` IN ('FIXE', 'POURCENTAGE'))
);

CREATE TABLE `client` (
    `id` INTEGER PRIMARY KEY AUTOINCREMENT,
    `nom` TEXT NOT NULL,
    `prenom` TEXT NOT NULL,
    `numero` TEXT NOT NULL UNIQUE, 
    `password` TEXT NULL,                   
    `solde` REAL DEFAULT 0.00,
    `date_creation` DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE `transaction` (
    `id` INTEGER PRIMARY KEY AUTOINCREMENT,
    `id_operateur` INTEGER NOT NULL,
    `id_type` INTEGER NOT NULL,
    `id_client` INTEGER NOT NULL,             
    `id_client_dest` INTEGER NULL,            
    `montant` REAL NOT NULL,
    `frais_applique` REAL NOT NULL,
    `montant_final` REAL NOT NULL,
    `date_transaction` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`id_operateur`) REFERENCES `operateur`(`id`),
    FOREIGN KEY (`id_type`) REFERENCES `type`(`id`),
    FOREIGN KEY (`id_client`) REFERENCES `client`(`id`),
    FOREIGN KEY (`id_client_dest`) REFERENCES `client`(`id`)
);

-- Situation gain via les différents frais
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

-- Situation des comptes clients
CREATE VIEW `v_situation_comptes_clients` AS
SELECT 
    id AS client_id,
    nom AS client_nom,
    prenom AS client_prenom,
    numero AS client_numero,
    solde AS solde_actuel,
    date_creation AS date_inscription
FROM `client`;

-- donnees

INSERT INTO `admin` (`username`, `password`) VALUES ('admin', '1234');

INSERT INTO `type` (`libelle`, `description`) VALUES 
('DEPOT', 'Dépôt d''argent sur le compte client'),
('RETRAIT', 'Retrait d''argent depuis le compte client'),
('TRANSFERT', 'Transfert d''argent de client à client');

INSERT INTO `operateur` (`nom`, `prefixes`) VALUES 
('Mvola', '034,038'),
('AirtelMoney', '033'),
('OrangeMoney', '032,037');

INSERT INTO `configuration` (`id_operateur`, `id_type`, `min`, `max`, `type_frais`, `frais`) VALUES 
(1, 2, 0, 5000, 'FIXE', 100.00),
(1, 2, 5001, 20000, 'FIXE', 300.00),
(1, 2, 20001, NULL, 'POURCENTAGE', 1.5),
(2, 3, 0, NULL, 'POURCENTAGE', 1.0);

INSERT INTO `client` (`nom`, `prenom`, `numero`, `solde`) VALUES 
('Rabe', 'Jean', '0341122233', 50000.00),
('Rakoto', 'Paul', '0334455566', 12500.00),
('Rasoa', 'Marie', '0327788899', 350000.00);

INSERT INTO `transaction` (`id_operateur`, `id_type`, `id_client`, `id_client_dest`, `montant`, `frais_applique`, `montant_final`) VALUES 
(1, 2, 1, NULL, 4000.00, 100.00, 4100.00),
(1, 2, 3, NULL, 30000.00, 450.00, 30450.00),
(2, 3, 2, 1, 10000.00, 100.00, 10100.00);