<?php
/**
 * Modèle Catégorie
 */

class Category extends Model
{
    protected string $table = 'categories';

    public function findAll(string $orderBy = 'nom', string $direction = 'ASC'): array
    {
        return parent::findAll($orderBy, $direction);
    }
}
