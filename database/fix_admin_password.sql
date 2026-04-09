-- Corrige le hash du compte admin si l’ancien import ne permettait pas la connexion.
-- Mot de passe après exécution : password
USE `karacena`;
UPDATE `admins`
SET `password` = '$2y$12$ktdOmAI.Af8Q6XUpg0mbjeFlrPUmKAW0rKmiUH/EBIH44qarPZLUi'
WHERE `username` = 'admin' LIMIT 1;
