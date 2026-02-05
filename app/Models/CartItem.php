<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * CartItem - Modèle représentant un article dans le panier d'achat
 * 
 * Chaque instance représente un produit ajouté au panier par un utilisateur
 * avec sa quantité. Un utilisateur peut avoir plusieurs articles dans son panier.
 * 
 * Relations :
 * - belongsTo User : L'utilisateur propriétaire du panier
 * - belongsTo Product : Le produit ajouté au panier
 * 
 * Attributs calculés :
 * - subtotal : Prix du produit × quantité (attribut accesseur)
 */
class CartItem extends Model
{
    use HasFactory;

    /**
     * Champs qui peuvent être remplis en masse (mass assignment)
     * Permet de créer/mettre à jour un article de panier avec ces champs
     */
    protected $fillable = [
        'user_id',      // ID de l'utilisateur propriétaire du panier
        'product_id',   // ID du produit ajouté au panier
        'quantity',     // Quantité du produit dans le panier
    ];

    /**
     * Conversion automatique des types de données
     * Laravel convertira automatiquement ces champs aux types spécifiés
     */
    protected $casts = [
        'quantity' => 'integer', // Convertit la quantité en entier
    ];

    /**
     * Relation : Un article de panier appartient à un utilisateur
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation : Un article de panier appartient à un produit
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Accesseur : Calcule le sous-total de l'article
     * 
     * Le sous-total = prix du produit × quantité
     * C'est un attribut calculé accessible via $cartItem->subtotal
     * 
     * @return float Le sous-total (prix × quantité)
     */
    public function getSubtotalAttribute()
    {
        return $this->product->price * $this->quantity;
    }
}
