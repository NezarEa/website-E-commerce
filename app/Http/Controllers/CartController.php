<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * CartController - Gère toutes les opérations liées au panier d'achat
 * 
 * Ce contrôleur permet aux utilisateurs authentifiés de :
 * - Voir leur panier
 * - Ajouter des produits au panier
 * - Modifier les quantités
 * - Supprimer des articles
 * - Vider complètement le panier
 */
class CartController extends Controller
{
    /**
     * Affiche la page du panier avec tous les articles
     * 
     * Récupère tous les articles du panier de l'utilisateur connecté
     * et calcule le total en additionnant tous les sous-totaux
     * 
     * @return \Illuminate\View\View Vue du panier avec les articles et le total
     */
    public function index()
    {
        // Récupère tous les articles du panier de l'utilisateur avec leurs produits associés
        // 'with('product')' charge les produits en une seule requête (eager loading) pour éviter le N+1
        $cartItems = Auth::user()->cartItems()->with('product')->get();
        
        // Calcule le total en additionnant tous les sous-totaux (prix × quantité) de chaque article
        // Utilise une fonction anonyme pour accéder à l'attribut 'subtotal' de chaque item
        $total = $cartItems->sum(fn($item) => $item->subtotal);

        return view('cart.index', [
            'cartItems' => $cartItems,
            'total' => $total,
        ]);
    }

    /**
     * Ajoute un produit au panier ou augmente sa quantité si déjà présent
     * 
     * Si le produit est déjà dans le panier, on additionne les quantités.
     * Sinon, on crée un nouvel article dans le panier.
     * Vérifie toujours que le stock est suffisant.
     * 
     * @param Request $request Contient la quantité demandée
     * @param Product $product Le produit à ajouter (routage par modèle)
     * @return \Illuminate\Http\RedirectResponse Redirection vers le panier avec message de succès
     */
    public function store(Request $request, Product $product)
    {
        // Valide que la quantité est un entier entre 1 et le stock disponible
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $product->stock,
        ]);

        $user = Auth::user();
        // Récupère la quantité depuis la requête, par défaut 1 si non fournie
        $quantity = $request->input('quantity', 1);

        // Vérifie si le produit est déjà dans le panier de l'utilisateur
        $cartItem = CartItem::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {
            // Si le produit existe déjà, on additionne les quantités
            $newQuantity = $cartItem->quantity + $quantity;
            
            // Vérifie que le stock est suffisant pour la nouvelle quantité totale
            if ($newQuantity > $product->stock) {
                return back()->withErrors([
                    'quantity' => 'Not enough stock available. Available: ' . $product->stock,
                ]);
            }

            // Met à jour la quantité de l'article existant
            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            // Si le produit n'est pas dans le panier, on crée un nouvel article
            CartItem::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
            ]);
        }

        return redirect()->route('cart.index')
            ->with('success', 'Product added to cart successfully!');
    }

    /**
     * Met à jour la quantité d'un article dans le panier
     * 
     * Permet à l'utilisateur de modifier directement la quantité d'un article
     * Vérifie que la nouvelle quantité ne dépasse pas le stock disponible
     * 
     * @param Request $request Contient la nouvelle quantité
     * @param CartItem $cartItem L'article à modifier (routage par modèle)
     * @return \Illuminate\Http\RedirectResponse Redirection vers le panier avec message de succès
     */
    public function update(Request $request, CartItem $cartItem)
    {
        // Sécurité : vérifie que l'utilisateur est bien propriétaire de cet article
        // Empêche la modification d'articles appartenant à d'autres utilisateurs
        if ($cartItem->user_id !== Auth::id()) {
            abort(403); // Erreur 403 : Accès interdit
        }

        // Valide que la nouvelle quantité est valide (entre 1 et le stock disponible)
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $cartItem->product->stock,
        ]);

        // Met à jour uniquement la quantité de l'article
        $cartItem->update([
            'quantity' => $request->input('quantity'),
        ]);

        return redirect()->route('cart.index')
            ->with('success', 'Cart updated successfully!');
    }

    /**
     * Supprime un article spécifique du panier
     * 
     * Vérifie d'abord que l'utilisateur est bien propriétaire de l'article
     * pour éviter qu'un utilisateur supprime les articles d'un autre
     * 
     * @param CartItem $cartItem L'article à supprimer (routage par modèle)
     * @return \Illuminate\Http\RedirectResponse Redirection vers le panier avec message de succès
     */
    public function destroy(CartItem $cartItem)
    {
        // Sécurité : vérifie que l'utilisateur est bien propriétaire de cet article
        // Empêche la suppression d'articles appartenant à d'autres utilisateurs
        if ($cartItem->user_id !== Auth::id()) {
            abort(403); // Erreur 403 : Accès interdit
        }

        // Supprime l'article du panier
        $cartItem->delete();

        return redirect()->route('cart.index')
            ->with('success', 'Item removed from cart!');
    }

    /**
     * Vide complètement le panier de l'utilisateur
     * 
     * Supprime tous les articles du panier de l'utilisateur connecté
     * 
     * @return \Illuminate\Http\RedirectResponse Redirection vers le panier avec message de succès
     */
    public function clear()
    {
        // Supprime tous les articles du panier de l'utilisateur connecté
        Auth::user()->cartItems()->delete();

        return redirect()->route('cart.index')
            ->with('success', 'Cart cleared successfully!');
    }
}
