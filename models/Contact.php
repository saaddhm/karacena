<?php
/**
 * Modèle Contact
 */

class Contact extends Model
{
    protected string $table = 'contacts';

    public function findNonLus(): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM contacts WHERE lu = 0 ORDER BY created_at DESC"
        );
    }

    public function countNonLus(): int
    {
        return $this->db->count("SELECT COUNT(*) FROM contacts WHERE lu = 0");
    }
}
