<?php
/**
 * Helper Sécurité
 * XSS, CSRF, validation des uploads, hashage
 */

class Security
{
    // ── XSS ───────────────────────────────────────────────────

    /**
     * Échappe les caractères HTML pour prévenir le XSS.
     */
    public static function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * Nettoie une chaîne : supprime les balises et échappe.
     */
    public static function clean(string $str): string
    {
        return self::e(strip_tags(trim($str)));
    }

    // ── CSRF ──────────────────────────────────────────────────

    /**
     * Génère et stocke un token CSRF en session.
     */
    public static function generateCsrfToken(): string
    {
        if (empty($_SESSION[CSRF_TOKEN_NAME])) {
            $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
        }
        return $_SESSION[CSRF_TOKEN_NAME];
    }

    /**
     * Génère le champ HTML caché du token CSRF.
     */
    public static function csrfField(): string
    {
        $token = self::generateCsrfToken();
        return sprintf(
            '<input type="hidden" name="%s" value="%s">',
            CSRF_TOKEN_NAME,
            self::e($token)
        );
    }

    /**
     * Vérifie la validité d'un token CSRF.
     */
    public static function verifyCsrfToken(string $token): bool
    {
        $stored = $_SESSION[CSRF_TOKEN_NAME] ?? '';
        return !empty($stored) && hash_equals($stored, $token);
    }

    // ── Mots de passe ─────────────────────────────────────────

    /**
     * Hash sécurisé d'un mot de passe.
     */
    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    /**
     * Vérifie un mot de passe contre son hash.
     */
    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    // ── Uploads ───────────────────────────────────────────────

    /**
     * Valide et déplace un fichier uploadé.
     * Retourne le nom du fichier généré ou false en cas d'erreur.
     *
     * @param  array  $file       $_FILES['field']
     * @param  string $destDir    Chemin du dossier de destination
     * @param  string $prefix     Préfixe du nom de fichier
     * @return string|false
     */
    public static function uploadImage(array $file, string $destDir, string $prefix = 'img'): string|false
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        // Vérification de la taille
        if ($file['size'] > UPLOAD_MAX_SIZE) {
            return false;
        }

        // Vérification du type MIME réel (pas juste l'extension)
        $finfo    = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        if (!in_array($mimeType, ALLOWED_IMAGE_TYPES, true)) {
            return false;
        }

        // Extension sûre basée sur le MIME
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];
        $ext = $extensions[$mimeType];

        // Nom de fichier unique et aléatoire
        $filename = $prefix . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
        $destPath = rtrim($destDir, '/') . '/' . $filename;

        // Création du répertoire si nécessaire
        if (!is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }

        if (!move_uploaded_file($file['tmp_name'], $destPath)) {
            return false;
        }

        return $filename;
    }

    // ── Sessions ──────────────────────────────────────────────

    /**
     * Démarre une session sécurisée.
     */
    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'lifetime' => 0,
                'path'     => '/',
                'secure'   => false, // Mettre true en HTTPS production
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            session_start();
        }
    }

    /**
     * Régénère l'ID de session (après login, pour éviter la fixation de session).
     */
    public static function regenerateSession(): void
    {
        session_regenerate_id(true);
    }

    // ── Validation basique ────────────────────────────────────

    /** Valide un email */
    public static function isValidEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /** Valide un numéro de téléphone marocain (format souple) */
    public static function isValidPhone(string $phone): bool
    {
        return (bool) preg_match('/^(\+212|0)([ \-]?[0-9]){9}$/', $phone);
    }
}
