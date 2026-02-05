<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Review - Modèle représentant un avis/note sur un produit
 * 
 * Chaque instance représente une évaluation laissée par un utilisateur sur un produit.
 * Un utilisateur ne peut laisser qu'un seul avis par produit (contrainte unique en base).
 * 
 * Relations :
 * - belongsTo User : L'utilisateur qui a laissé l'avis
 * - belongsTo Product : Le produit évalué
 * 
 * Champs :
 * - rating : Note de 1 à 5 étoiles (obligatoire)
 * - comment : Commentaire textuel optionnel (max 1000 caractères)
 */
class Review extends Model
{
    use HasFactory;

    /**
     * Champs qui peuvent être remplis en masse (mass assignment)
     * Permet de créer/mettre à jour un avis avec ces champs
     */
    protected $fillable = [
        'user_id',      // ID de l'utilisateur qui a laissé l'avis
        'product_id',   // ID du produit évalué
        'rating',       // Note de 1 à 5 étoiles
        'comment',     // Commentaire optionnel de l'utilisateur
    ];

    /**
     * Conversion automatique des types de données
     * Laravel convertira automatiquement ces champs aux types spécifiés
     */
    protected $casts = [
        'rating' => 'integer', // Convertit la note en entier
    ];

    /**
     * Relation : Un avis appartient à un utilisateur
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation : Un avis appartient à un produit
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
