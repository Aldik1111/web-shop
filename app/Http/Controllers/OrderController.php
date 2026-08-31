<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Item;

use App\Models\Order;
use App\OrderSerivceInterface;
use App\OrderStatus;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function __construct(private OrderSerivceInterface $orderService){}
    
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
        $item = Item::findOrFail($id);
        $this->authorize('create', [Order::class, $item]);

        try {
            $this->orderService->createSingle(auth()->user(), $item, 1);
        } catch (\RuntimeException $e){
            return redirect()->back()->with('error', 'This item is out of stock');
        }
        return redirect()->back()->with('success', "Order created");
    }

    public function addCart($id){
        $user = auth()->user();
        $cart = Cart::findOrFail($id);
        $item = Item::whereKey($cart->item_id)->lockForUpdate()->firstOrFail();
        $this->authorize('create', [Order::class, $item]);

        try {
            $this->orderService->createFormCartItem($user, $cart);
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', 'Fail when order create');
        }
        return redirect()->back()->with('success', "Order created");
    }

    public function cartAll(){
        $user = auth()->user();
        $cartItems = Cart::where("user_id", $user->id)->lockForUpdate()->get();
        foreach($cartItems as $cart) {
            $this->authorize("create", [Order::class, $cart->item]);
            try {
                $this->orderService->createFormCart($user);
            } catch (\RuntimeException $e) {
                return redirect()->back()->with('error', 'Failed create from cart');
            }
        }
        return redirect()->route("order.index")->with('success', "Order created, cart deleted");
    }

    public function delete($id){
        $order = Order::whereKey($id)->lockForUpdate()->firstOrFail();
        $this->authorize('delete_for_user', $order);
        try {
            $this->orderService->cancel($order);
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', 'Fail');
        }
        return redirect()->back()->with('success', "Order deleted");
    }


    public function complete($id){
        $order = Order::whereKey($id)->lockForUpdate()->firstOrFail();
        if($order->isProcessing()){
            $this->authorize('update', $order);
            $order->status = OrderStatus::Complete;
            $order->save();
        }
        return redirect()->back()->with('success', "Order completed");
    }

    public function processing($id){
        $order = Order::whereKey($id)->lockForUpdate()->firstOrFail();
        if($order->isPending()){
            $this->authorize('update', $order);
            $order->status = OrderStatus::Processing;
            $order->save();
        }
        return redirect()->back()->with('success', "Order processing");
    }

    public function cancel($id){
    $order = Order::whereKey($id)->firstOrFail();
    $this->authorize('update', $order);
    
    try {
        $this->orderService->cancel($order);
    } catch (\RuntimeException $e) {
        return redirect()->back()->with('error', 'Fail');
    }
    return redirect()->back()->with('success', "Order cancelled");
    }
}