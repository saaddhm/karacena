<?php
/**
 * Ajoute statut + date_validation à la table tickets (bases existantes).
 *   php scripts/migrate_tickets_statut.php
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit(1);
}

require_once dirname(__DIR__) . '/config/database.php';
require_once BASE_PATH . '/core/Database.php';

$pdo = Database::getInstance()->getPDO();

$cols = $pdo->query("SHOW COLUMNS FROM tickets LIKE 'statut'")->fetch();
if ($cols) {
    echo "Colonnes déjà présentes (statut existe).\n";
    exit(0);
}

$pdo->exec(
    "ALTER TABLE `tickets`
     ADD COLUMN `statut` TINYINT(1) NOT NULL DEFAULT 0
       COMMENT '0 = non validé, 1 = validé'
       AFTER `qr_data`,
     ADD COLUMN `date_validation` TIMESTAMP NULL DEFAULT NULL
       COMMENT 'Premier scan valide'
       AFTER `statut`"
);

echo "Migration OK : tickets.statut + tickets.date_validation\n";
