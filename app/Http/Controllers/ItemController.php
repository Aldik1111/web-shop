<?php

namespace App\Http\Controllers;

use App\HasStatus;
use App\ItemStatus;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    public function index(Request $request){

        $query = Item::query()->where('status', ItemStatus::Active);

        if ($request->filled('search')){
            $query->where('name', 'LIKE', '%'.$request->search.'%'); 
        }
        if ($request->sort === 'price_asc'){
            $query->orderBy('price', 'asc');
        }
        else if ($request->sort === 'price_desc'){
            $query->orderBy('price', 'desc');
        } else {
            $query->orderBy('name', 'asc');
        }

        $item = $query->paginate(10)->withQueryString();
        return view('item.index')->with(["items"=> $item, 'search'=> $request->search]);
    }

    public function my_items(){
        $items = Item::where("user_id", auth()->id())->paginate(10);
        return view('item.index')->with("items", $items);
    }

    public function show($id){
        $items = Item::where('status', ItemStatus::Active)->findOrFail($id);
        return view('item.show', compact('items'));
    }

    public function show_form(){    
        $this->authorize('create', Item::class);
        return view('item.create', [
            'item' => new Item(),
            'categories' => Category::all(),
        ]);
    }

    public function create(Request $request){
        $this->authorize('create', Item::class);
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'stock' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        $item = new Item();
        $item->user_id = auth()->id();
        $item->category_id = $data['category_id'];
        $item->name = $data['name'];
        $item->description = $data['description'];
        $item->price = $data['price']; 
        $item->stock = $data['stock']; 
        if ($request->hasFile('image')){
            $path = $request->file('image')->store('items', 'public');
            $item->image = $path;
        }
        $item->save();

        return redirect()->route('item.index')->with("success", "Item created! ");
    }
    


    public function edit(Item $item)
    {
        $this->authorize('update', $item);
        $categories = Category::all();
        return view('item.edit', compact('item', 'categories'));
    }

    public function update(Item $item, Request $request){
        $this->authorize('update', $item);

        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'stock' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'image' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $item->category_id = $data['category_id'];
        $item->name = $data['name'];
        $item->description = $data['description'];
        $item->price = $data['price']; 
        $item->stock = $data['stock'];
        
        if ($request->hasFile('image')){
            if($item->image){
                Storage::disk('public')->delete($item->image);
            }
            $path = $request->file('image')->store('items', 'public');
            $item->image = $path;
        }
        $item->save();
        return redirect()->route('item.show', $item->id)->with('success', 'item updated');
    }


    public function delete(Item $item){
        try{
            $this->authorize('delete', $item);
            // Storage::disk('public')->delete($item->image);
            $item->status = ItemStatus::Passive;
            $item->save();
            return redirect()->route('item.index')->with('success', 'Item deleted');
        } catch (AuthorizationException $e) {
            return redirect()->back()->with('error', "You cannot delete this item now.");
        }
    }


}
