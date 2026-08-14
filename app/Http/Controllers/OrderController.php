<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Item as item;

use App\Models\Order;

use function Laravel\Prompts\alert;

class OrderController extends Controller
{
    
    public function index(){
        $user = auth()->user();
        $order = Order::where('user_id', $user->id)->get();
        return view('order.index') -> with("orderItems", $order);
    }

    public function storeIndex(){
        $user = auth()->user();

        $orderItems = Order::whereHas('item', function($query) use ($user){
            $query->where('user_id', $user->id);
        })->where('status', 'pending')
        ->with('item')->get();

       return view('order.index', compact('orderItems'));
    }


    public function add($id){
        $this->authorize('create', Order::class);
        $item = Item::findOrFail($id);
        $user = auth()->user();

        $order = Order::where('item_id', $item->id)->where('user_id', $user->id)->first();

        if ($item->stock>0) {
            $item->stock--;
            $item->save();
        }
        else {
            return redirect()->back()->with('error', 'This item is out of stock');
        }

        if ($order){
            $order->quantity++;
            $order->total_price = $order->quantity * $order->per_price;
            $order->save();

        } else {
            $order = Order::create([
                'user_id' =>$user->id,
                'item_id' => $item->id,
                'quantity' => 1,
                'per_price' => $item->price,
                'total_price' => $item->price,
                'status' => 'pending',
                ]);
        }

        $order->save();
        return redirect()->back();
    }

    public function addCart($id){
        $this->authorize('create', Order::class);
        $cart = Cart::findOrFail($id);
        $item = item::findOrFail($cart->item_id);
        $user = auth()->user();
        if ($cart->user_id !== $user->id){
            abort(403);
        }


        $order = Order::where('item_id', $item->id)->first();

        if ($order){
            $order->quantity++;
            $order->save();
        } else {
            $order = Order::create([
                'user_id' =>$user->id,
                'item_id' => $item->id,
                'quantity' => $cart->quantity,
                'per_price' => $item->price,
                'total_price' => $item->price,
                'status' => 'pending',
                ]);
        }

        $cart->delete();

        return redirect()->back();
    }

    public function delete($id){
        $order = order::findOrFail($id);
        $item = item::findOrFail($order->item_id);
        $item->stock = $item->stock + $order->quantity;
        $item->save();
        $order->delete();
        return redirect()->back();
    }

    public function complete($id){
        $order = order::findOrFail($id);
        $order->status = 'complete';
        $order->save();
        return redirect()->back();
    }
}