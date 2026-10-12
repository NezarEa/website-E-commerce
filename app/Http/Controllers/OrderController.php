<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * OrderController - Gère toutes les opérations liées aux commandes
 * 
 * Ce contrôleur permet aux utilisateurs authentifiés de :
 * - Voir la liste de leurs commandes
 * - Voir les détails d'une commande spécifique
 * - Accéder à la page de checkout
 * - Créer une nouvelle commande depuis le panier
 */
class OrderController extends Controller
{
    /**
     * Affiche la liste de toutes les commandes de l'utilisateur
     * 
     * Récupère toutes les commandes de l'utilisateur connecté,
     * triées par date (plus récentes en premier) avec pagination
     * 
     * @return \Illuminate\View\View Vue listant les commandes avec pagination
     */
    public function index()
    {
        $user = Auth::user();
        
        // Récupère toutes les commandes de l'utilisateur
        // 'with('items.product')' charge les articles et leurs produits en une seule requête
        // 'latest()' trie par date de création décroissante (plus récentes en premier)
        // 'paginate(10)' divise les résultats en pages de 10 commandes
        $orders = Order::where('user_id', $user->id)
            ->with('items.product')
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * Affiche les détails d'une commande spécifique
     * 
     * Vérifie que l'utilisateur est bien propriétaire de la commande
     * avant d'afficher les détails (sécurité)
     * 
     * @param Order $order La commande à afficher (routage par modèle)
     * @return \Illuminate\View\View Vue des détails de la commande
     */
    public function show(Order $order)
    {
        // Sécurité : vérifie que l'utilisateur est bien propriétaire de cette commande
        // Empêche l'accès aux commandes d'autres utilisateurs
        if ($order->user_id !== Auth::id()) {
            abort(403); // Erreur 403 : Accès interdit
        }

        // Charge les articles de la commande avec leurs produits associés
        $order->load('items.product');

        return view('orders.show', compact('order'));
    }

    /**
     * Affiche la page de checkout (paiement)
     * 
     * Vérifie que le panier n'est pas vide et que le stock est disponible
     * avant d'afficher le formulaire de checkout
     * 
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse 
     *         Vue du checkout ou redirection vers le panier si erreur
     */
    public function checkout()
    {
        $user = Auth::user();
        // Récupère tous les articles du panier avec leurs produits
        $cartItems = $user->cartItems()->with('product')->get();

        // Vérifie que le panier n'est pas vide
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->withErrors(['cart' => 'Your cart is empty.']);
        }

        // Valide la disponibilité du stock pour chaque article du panier
        // Vérifie que la quantité demandée ne dépasse pas le stock disponible
        foreach ($cartItems as $cartItem) {
            if ($cartItem->quantity > $cartItem->product->stock) {
                return redirect()->route('cart.index')
                    ->withErrors([
                        'stock' => "Insufficient stock for {$cartItem->product->name}. Available: {$cartItem->product->stock}",
                    ]);
            }
        }

        // Calcule le total de la commande en additionnant tous les sous-totaux
        $total = $cartItems->sum(fn($item) => $item->subtotal);

        return view('orders.checkout', [
            'cartItems' => $cartItems,
            'total' => $total,
        ]);
    }

    /**
     * Crée une nouvelle commande depuis le panier
     * 
     * Cette méthode :
     * 1. Vérifie que le panier n'est pas vide
     * 2. Vérifie la disponibilité du stock
     * 3. Crée la commande avec un numéro unique
     * 4. Crée les articles de commande (order_items)
     * 5. Met à jour le stock des produits
     * 6. Vide le panier
     * 
     * Note : C'est une simulation de paiement, aucun vrai paiement n'est traité
     * 
     * @param Request $request Contient les informations de livraison et paiement (simulé)
     * @return \Illuminate\Http\RedirectResponse Redirection vers les détails de la commande créée
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'shipping_address' => 'required|string|max:255',
            'shipping_city' => 'required|string|max:255',
            'shipping_zip' => 'required|string|max:20',
            'shipping_country' => 'required|string|max:255',
        ]);

        // Récupère tous les articles du panier avec leurs produits
        $cartItems = $user->cartItems()->with('product')->get();

        // Vérifie que le panier n'est pas vide
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->withErrors(['cart' => 'Your cart is empty.']);
        }

        // Valide la disponibilité du stock pour chaque article
        // Cette vérification est importante car le stock peut avoir changé entre
        // l'affichage du checkout et la soumission du formulaire
        foreach ($cartItems as $cartItem) {
            if ($cartItem->quantity > $cartItem->product->stock) {
                return redirect()->route('cart.index')
                    ->withErrors([
                        'stock' => "Insufficient stock for {$cartItem->product->name}. Available: {$cartItem->product->stock}",
                    ]);
            }
        }

        // Calcule le total de la commande
        $total = $cartItems->sum(fn($item) => $item->subtotal);

        // Toutes les écritures sont regroupées dans une transaction afin qu'une
        // erreur ne laisse pas la commande à moitié créée ou le stock décrémenté
        $order = DB::transaction(function () use ($user, $cartItems, $total, $validated) {
            // Crée la commande avec un numéro unique généré aléatoirement
            // Format : ORD-XXXXXXXXXX (10 caractères aléatoires en majuscules)
            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => 'ORD-' . strtoupper(Str::random(10)),
                'total' => $total,
                'status' => 'pending', // Statut initial : en attente
                'shipping_address' => $validated['shipping_address'],
                'shipping_city' => $validated['shipping_city'],
                'shipping_zip' => $validated['shipping_zip'],
                'shipping_country' => $validated['shipping_country'],
            ]);

            // Pour chaque article du panier, crée un article de commande
            // et met à jour le stock du produit
            foreach ($cartItems as $cartItem) {
                // Crée un article de commande avec le prix au moment de la commande
                // (important pour garder une trace du prix même si le produit change de prix plus tard)
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->product->price, // Prix au moment de la commande
                ]);

                // Réduit le stock du produit par la quantité commandée
                // Utilise decrement() qui est une méthode Eloquent pratique
                $cartItem->product->decrement('stock', $cartItem->quantity);
            }

            // Vide le panier après avoir créé la commande
            // Tous les articles ont été convertis en articles de commande
            $user->cartItems()->delete();

            return $order;
        });

        return redirect()->route('orders.show', $order)
            ->with('success', 'Order placed successfully!');
    }
}
