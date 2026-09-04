<?php

namespace App\Http\Controllers;

use App\CartServiceInterface;
use App\Exceptions\OutOfStockException;
use App\Models\Cart;
use App\Models\Item;


class CartController extends Controller
{
    public function __construct(private CartServiceInterface $cartService){}
    
    public function index(){
        $cart = Cart::where('user_id', auth()->id())->with('item')->get();

        $sum = $cart->sum(function ($cart){
            return $cart->item->price * $cart->quantity;
        });
        return view('cart.index', compact('cart', 'sum'));
    }


    public function add($id){
        $item = Item::findOrFail($id);
        $this->authorize('create', [Cart::class, $item]);
        $user = auth()->user();

        try {
            $this->cartService->add($user, $item);
        } catch (OutOfStockException|\RuntimeException $e) {
            return redirect()->back()->with('error', "ERROR");
        } 
        return redirect()->back()->with('success', "Cart created");
    }

    public function increase($id){
        $cart = Cart::findOrFail($id);
        $this->authorize('update', $cart);

        try {
            $this->cartService->increase($cart);
        } catch (OutOfStockException|\RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back();
    }

    public function decrease($id){
        $cart = Cart::findOrFail($id);
        $this->authorize('update', $cart);

        try {
            $this->cartService->decrease($cart);
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
        return redirect()->back()->with('success');
    }

}
