<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * ReviewController - Gère toutes les opérations liées aux avis produits
 * 
 * Ce contrôleur permet aux utilisateurs authentifiés de :
 * - Créer un avis sur un produit (note de 1 à 5 étoiles + commentaire)
 * - Modifier leur propre avis
 * - Supprimer leur propre avis
 * 
 * Règles importantes :
 * - Un utilisateur ne peut laisser qu'un seul avis par produit
 * - Un utilisateur ne peut modifier/supprimer que ses propres avis
 */
class ReviewController extends Controller
{
    /**
     * Crée un nouvel avis pour un produit
     * 
     * Vérifie que l'utilisateur n'a pas déjà laissé un avis pour ce produit
     * (un seul avis par utilisateur et par produit)
     * 
     * @param Request $request Contient la note (1-5) et le commentaire optionnel
     * @param Product $product Le produit à noter (routage par modèle)
     * @return \Illuminate\Http\RedirectResponse Redirection vers la page du produit avec message
     */
    public function store(Request $request, Product $product)
    {
        // Valide les données : note obligatoire entre 1 et 5, commentaire optionnel max 1000 caractères
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        // Vérifie si l'utilisateur a déjà laissé un avis pour ce produit
        // Empêche les doublons (un seul avis par utilisateur et par produit)
        $existingReview = Review::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($existingReview) {
            // Si un avis existe déjà, retourne une erreur
            return back()->withErrors([
                'rating' => 'You have already reviewed this product.',
            ]);
        }

        // Crée le nouvel avis avec les données validées
        Review::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'rating' => $request->input('rating'), // Note de 1 à 5
            'comment' => $request->input('comment'), // Commentaire optionnel
        ]);

        return back()->with('success', 'Review submitted successfully!');
    }

    /**
     * Met à jour un avis existant
     * 
     * Permet à l'utilisateur de modifier sa note et/ou son commentaire
     * Vérifie que l'utilisateur est bien propriétaire de l'avis
     * 
     * @param Request $request Contient la nouvelle note et/ou commentaire
     * @param Review $review L'avis à modifier (routage par modèle)
     * @return \Illuminate\Http\RedirectResponse Redirection vers la page du produit avec message
     */
    public function update(Request $request, Review $review)
    {
        // Sécurité : vérifie que l'utilisateur est bien propriétaire de cet avis
        // Empêche la modification d'avis appartenant à d'autres utilisateurs
        if ($review->user_id !== Auth::id()) {
            abort(403); // Erreur 403 : Accès interdit
        }

        // Valide les nouvelles données
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        // Met à jour l'avis avec les nouvelles valeurs
        $review->update([
            'rating' => $request->input('rating'),
            'comment' => $request->input('comment'),
        ]);

        return back()->with('success', 'Review updated successfully!');
    }

    /**
     * Supprime un avis
     * 
     * Permet à l'utilisateur de supprimer son propre avis
     * Vérifie que l'utilisateur est bien propriétaire de l'avis
     * 
     * @param Review $review L'avis à supprimer (routage par modèle)
     * @return \Illuminate\Http\RedirectResponse Redirection vers la page du produit avec message
     */
    public function destroy(Review $review)
    {
        // Sécurité : vérifie que l'utilisateur est bien propriétaire de cet avis
        // Empêche la suppression d'avis appartenant à d'autres utilisateurs
        if ($review->user_id !== Auth::id()) {
            abort(403); // Erreur 403 : Accès interdit
        }

        // Supprime l'avis de la base de données
        $review->delete();

        return back()->with('success', 'Review deleted successfully!');
    }
}
