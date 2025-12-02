<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Panier;
use App\Models\Product;
use App\Models\PanierItems;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class PanierController extends Controller
{
    // Afficher le panier
    public function index()
    {
        $panier = Panier::where('user_id', Auth::id())->firstOrCreate([]);

        //$products = PanierItem::where('panier_id', $panier->id)->get();

        return view('panier.index', compact('panier'));
    }

    // Ajouter un produit au panier
    public function add(Request $request, Product $product)
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Vous devez être connecté pour ajouter au panier.');
        }
    

        //controller la quantité
        $validated = $request->validate([
            'quantity' => 'required'
        ]);        
        $validated['user_id'] = $user->id;

        $validated['product_id'] = $product->id;
        $validated['price'] = $product->price;
        Cart::create($validated); // enregistrer dans la table carts
        
        return back()->with('success', 'Produit ajouté au panier');

    }



    // Modifier la quantité
    public function update(Request $request, PanierItems $item)
    {
        $item->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Quantité mise à jour');
    }

    // Supprimer un produit du panier
    public function remove(PanierItems $product)
    {
        $item->delete();

        return back()->with('success', 'Article supprimé');
    }
}
