<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Item;

use App\Models\Order;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    
    public function index(){
        $user = auth()->user();
        $order = Order::where('user_id', $user->id)->with('item')->get();
        return view('order.index') -> with("orderItems", $order);
    }

    public function storeIndex(){
        $user = auth()->user();
        $orderItems = Order::whereHas('item', function($query) use ($user){
            $query->where('user_id', $user->id);
        })
        ->with('item')->get();

       return view('order.index', compact('orderItems'));
    }


    public function add($id){
        $result = DB::transaction(function () use ($id) {
            $item = Item::whereKey($id)->lockForUpdate()->firstOrFail();
            $this->authorize('create', [Order::class, $item]);
            $user = auth()->user();

            if ($item->stock<=0) { return false; }
            $order = Order::where('item_id', $item->id)
                ->where('user_id', $user->id)
                ->where('status', 'pending')
                ->first();

            $item->decrement('stock');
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
            return true;
        });

        if (!$result) {
            return redirect()->back()->with('error', 'This item is out of stock');
        }

        return redirect()->back()->with('success', "Order created");
    }

    public function addCart($id){
        $user = auth()->user();
        DB::transaction(function () use ($id, $user){
            $cart = Cart::findOrFail($id);
            $item = Item::whereKey($cart->item_id)->lockForUpdate()->firstOrFail();
            $this->authorize('create', [Order::class, $item]);
            if ($cart->user_id !== $user->id){
                abort(403);
            }

            $order = Order::where('item_id', $item->id)
                ->where('user_id', $user->id)
                ->where('status', 'pending')    
                ->first();

            if ($order){
                $order->quantity+= $cart->quantity;
                $order->total_price =  $order->quantity * $order->per_price;
                $order->save();
            } else {
                $order = Order::create([
                    'user_id' =>$user->id,
                    'item_id' => $item->id,
                    'quantity' => $cart->quantity,
                    'per_price' => $item->price,
                    'total_price' => $item->price * $cart->quantity,
                    'status' => 'pending',
                    ]);
            }
            $cart->delete();
        });
        return redirect()->back()->with('success', "Order created");
    }

    public function cartAll(){
        $user = auth()->user();
        DB::transaction(function () use ($user){
            $cartItems = Cart::where("user_id", $user->id)->lockForUpdate()->get();
            foreach($cartItems as $cart) {
                $item = Item::whereKey($cart->item_id)->lockForUpdate()->firstOrFail();
                $this->authorize("create", [Order::class, $item]);

                $order=Order::where('item_id', $item->id)->where('user_id', $user->id)->where('status', 'pending')->lockForUpdate()->first();

                if($order){
                    $order->quantity+=$cart->quantity;
                    $order->total_price= $order->quantity * $order->per_price;
                    $order->save();
                } else {
                    $order = Order::create([
                        'user_id' => $user->id,
                        'item_id' => $item->id,
                        'quantity' => $cart->quantity,
                        'per_price' => $item->price,
                        'total_price' => $cart-> quantity * $item->price,
                        'status' => 'pending',
                    ]);
                }
                $cart->delete();
            }
        });
        return redirect()->route("order.index")->with('success', "Order created, cart deleted");
    }

    public function delete($id){
        DB::transaction(function () use ($id){
            $order = Order::whereKey($id)->lockForUpdate()->firstOrFail();
            $this->authorize('delete_for_user', $order);
            $item = Item::whereKey($order->item_id)->lockForUpdate()->firstOrFail();
            $item->increment('stock', $order->quantity);
            $item->save();
            
            $order->status = 'cancelled';
            $order->save();
        });
        return redirect()->back()->with('success', "Order deleted");
    }

    public function complete($id){
        $order = Order::whereKey($id)->lockForUpdate()->firstOrFail();
        if($order->isProcessing()){
            $this->authorize('update', $order);
            $order->status = 'complete';
            $order->save();
        }
        return redirect()->back()->with('success', "Order completed");
    }

    public function processing($id){
        $order = Order::whereKey($id)->lockForUpdate()->firstOrFail();
        if($order->isPending()){
            $this->authorize('update', $order);
            $order->status = "processing";
            $order->save();
        }
        return redirect()->back()->with('success', "Order processing");
    }

    public function cancel($id){
    $order = Order::whereKey($id)->firstOrFail();
    
    if($order->isCancelable()){
        $item = Item::whereKey($order->item_id)->lockForUpdate()->firstOrFail();
        $order->lockForUpdate();
        $this->authorize('update', $order);
        DB::transaction(function () use ($order, $item){
            $item->increment('stock', $order->quantity);
            $item->save();
            $order->status = "cancelled";
            $order->save();
        });
    }
        return redirect()->back()->with('success', "Order cancelled");
    }
}