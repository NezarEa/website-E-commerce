<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        // Vérifier que l'utilisateur est authentifié
        if (!$user) {
            return redirect()->route('login');
        }

        // Calcule le nombre total de commandes de l'utilisateur
        $totalOrders = $user->orders ? $user->orders()->count() : 0;

        // Calcule le nombre d'articles dans le panier de l'utilisateur
        $cartItemsCount = $user->cartItems ? $user->cartItems()->count() : 0;

        return view('dashboard', [
            'totalOrders' => $totalOrders,
            'cartItemsCount' => $cartItemsCount,
        ]);
    }
}
