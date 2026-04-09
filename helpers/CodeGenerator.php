<?php
/**
 * Générateur de codes uniques
 * Codes de réservation, codes ticket, QR codes
 */

class CodeGenerator
{
    /**
     * Génère un code de réservation unique.
     * Format : KRC-XXXXXXXX (ex: KRC-4F2A9D1B)
     */
    public static function generateReservationCode(): string
    {
        return 'KRC-' . strtoupper(bin2hex(random_bytes(4)));
    }

    /**
     * Génère un code de ticket unique.
     * Format : TKT-XXXXXXXXXXXXXXXX
     */
    public static function generateTicketCode(): string
    {
        return 'TKT-' . strtoupper(bin2hex(random_bytes(8)));
    }

    /**
     * Génère un slug URL-friendly à partir d'un titre.
     */
    public static function generateSlug(string $title): string
    {
        // Conversion des caractères accentués
        $chars = [
            'à' => 'a', 'â' => 'a', 'ä' => 'a', 'á' => 'a', 'ã' => 'a',
            'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e',
            'î' => 'i', 'ï' => 'i', 'í' => 'i', 'ì' => 'i',
            'ô' => 'o', 'ö' => 'o', 'ó' => 'o', 'ò' => 'o', 'õ' => 'o',
            'ù' => 'u', 'û' => 'u', 'ü' => 'u', 'ú' => 'u',
            'ç' => 'c', 'ñ' => 'n',
            'À' => 'a', 'Â' => 'a', 'Ä' => 'a',
            'È' => 'e', 'É' => 'e', 'Ê' => 'e',
            'Î' => 'i', 'Ï' => 'i',
            'Ô' => 'o', 'Ö' => 'o',
            'Ù' => 'u', 'Û' => 'u', 'Ü' => 'u',
            'Ç' => 'c',
        ];

        $slug = strtr($title, $chars);
        $slug = strtolower($slug);
        $slug = preg_replace('/[^a-z0-9\s\-]/', '', $slug);
        $slug = preg_replace('/[\s\-]+/', '-', $slug);
        $slug = trim($slug, '-');

        return $slug;
    }

    /**
     * Génère les données pour un QR code (URL ou texte encodé).
     * Retourne une URL d'image QR via l'API Google Charts.
     *
     * @param  string $data  Texte ou URL à encoder
     * @param  int    $size  Taille en pixels (défaut 200x200)
     * @return string        URL de l'image QR
     */
    public static function generateQRCodeUrl(string $data, int $size = 200): string
    {
        // On encode les données pour l'URL
        $encoded = urlencode($data);
        return "https://api.qrserver.com/v1/create-qr-code/?size={$size}x{$size}&data={$encoded}&color=1a0a0a&bgcolor=fdf6e3";
    }

    /**
     * Génère les données QR pour un ticket.
     * Contient le code unique pour validation sur place.
     */
    public static function buildQRData(string $codeReservation, string $codeTicket, string $spectacleTitre): string
    {
        return implode('|', [
            'KARACENA-2026',
            'RES:' . $codeReservation,
            'TKT:' . $codeTicket,
            'SPE:' . mb_substr($spectacleTitre, 0, 50),
        ]);
    }

    /**
     * Extrait le code ticket (TKT-…) depuis le texte brut du QR ou une saisie manuelle.
     */
    public static function extractTicketCodeFromScan(string $raw): ?string
    {
        $raw = trim($raw);
        if ($raw === '') {
            return null;
        }
        if (preg_match('/^TKT-[A-Z0-9]+$/i', $raw)) {
            return strtoupper($raw);
        }
        if (str_contains($raw, '|')) {
            foreach (explode('|', $raw) as $part) {
                $part = trim($part);
                if (str_starts_with($part, 'TKT:')) {
                    $c = strtoupper(trim(substr($part, 4)));
                    if (preg_match('/^TKT-[A-F0-9]+$/i', $c)) {
                        return $c;
                    }
                }
            }
        }
        if (preg_match('/TKT:([A-Z0-9\-]+)/i', $raw, $m)) {
            $c = strtoupper(preg_replace('/^TKT-?/i', '', $m[1]));
            return 'TKT-' . $c;
        }
        if (preg_match('/\b(TKT-[A-F0-9]+)\b/i', $raw, $m)) {
            return strtoupper($m[1]);
        }
        return null;
    }

    /**
     * Extrait le code réservation (KRC-…) depuis le contenu du QR.
     */
    public static function extractReservationCodeFromScan(string $raw): ?string
    {
        $raw = trim($raw);
        if ($raw === '') {
            return null;
        }
        if (preg_match('/^KRC-[A-Z0-9]+$/i', $raw)) {
            return strtoupper($raw);
        }
        if (str_contains($raw, '|')) {
            foreach (explode('|', $raw) as $part) {
                $part = trim($part);
                if (str_starts_with($part, 'RES:')) {
                    $c = strtoupper(trim(substr($part, 4)));
                    if (preg_match('/^KRC-[A-F0-9]+$/i', $c)) {
                        return $c;
                    }
                }
            }
        }
        if (preg_match('/RES:(KRC-[A-F0-9]+)/i', $raw, $m)) {
            return strtoupper($m[1]);
        }
        if (preg_match('/\b(KRC-[A-F0-9]+)\b/i', $raw, $m)) {
            return strtoupper($m[1]);
        }
        return null;
    }

    /**
     * Formate un montant en dirhams.
     */
    public static function formatMontant(float $montant): string
    {
        return number_format($montant, 2, ',', ' ') . ' DH';
    }

    /**
     * Formate une date en français.
     */
    public static function formatDate(string $date): string
    {
        $jours   = ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
        $mois    = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin',
                    'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];

        $ts      = strtotime($date);
        $jour    = $jours[(int) date('w', $ts)];
        $numJour = (int) date('j', $ts);
        $numMois = (int) date('n', $ts);
        $annee   = date('Y', $ts);

        return "{$jour} {$numJour} {$mois[$numMois]} {$annee}";
    }

    /**
     * Formate une heure HH:MM.
     */
    public static function formatHeure(string $heure): string
    {
        return substr($heure, 0, 5);
    }

    /**
     * Formate une durée en minutes en texte lisible.
     */
    public static function formatDuree(?int $minutes): string
    {
        if (!$minutes) return 'Durée à définir';
        if ($minutes < 60) return "{$minutes} min";
        $h   = intdiv($minutes, 60);
        $min = $minutes % 60;
        return $min > 0 ? "{$h}h{$min}" : "{$h}h";
    }
}
