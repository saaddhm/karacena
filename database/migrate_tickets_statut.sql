-- À exécuter sur une base déjà créée (phpMyAdmin ou mysql CLI)
USE `karacena`;

ALTER TABLE `tickets`
  ADD COLUMN `statut` TINYINT(1) NOT NULL DEFAULT 0
    COMMENT '0 = non validé, 1 = validé (entrée)'
    AFTER `qr_data`,
  ADD COLUMN `date_validation` TIMESTAMP NULL DEFAULT NULL
    COMMENT 'Date du premier scan valide'
    AFTER `statut`;
