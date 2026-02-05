<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * OrderItem - Modèle représentant un article dans une commande
 * 
 * Chaque instance représente un produit commandé avec sa quantité et son prix
 * au moment de la commande. Le prix est sauvegardé pour garder une trace historique
 * même si le prix du produit change plus tard.
 * 
 * Relations :
 * - belongsTo Order : La commande à laquelle appartient cet article
 * - belongsTo Product : Le produit commandé
 * 
 * Attributs calculés :
 * - subtotal : Prix sauvegardé × quantité (attribut accesseur)
 * 
 * Note importante : Le prix est sauvegardé au moment de la commande pour
 * conserver l'historique des prix, même si le produit change de prix après.
 */
class OrderItem extends Model
{
    use HasFactory;

    /**
     * Champs qui peuvent être remplis en masse (mass assignment)
     * Permet de créer un article de commande avec ces champs
     */
    protected $fillable = [
        'order_id',     // ID de la commande à laquelle appartient cet article
        'product_id',   // ID du produit commandé
        'quantity',     // Quantité commandée
        'price',        // Prix du produit au moment de la commande (historique)
    ];

    /**
     * Conversion automatique des types de données
     * Laravel convertira automatiquement ces champs aux types spécifiés
     */
    protected $casts = [
        'quantity' => 'integer',      // Convertit la quantité en entier
        'price' => 'decimal:2',       // Convertit le prix en décimal avec 2 décimales
    ];

    /**
     * Relation : Un article de commande appartient à une commande
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Relation : Un article de commande appartient à un produit
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Accesseur : Calcule le sous-total de l'article de commande
     * 
     * Le sous-total = prix sauvegardé × quantité
     * Utilise le prix sauvegardé (pas le prix actuel du produit)
     * pour conserver l'historique de la commande
     * 
     * @return float Le sous-total (prix sauvegardé × quantité)
     */
    public function getSubtotalAttribute()
    {
        return $this->price * $this->quantity;
    }
}
