<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item as item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(){
        $item = item::all();
        return view('item.index')->with("items", $item);
    }

    public function my_items(){
        $items = item::where("user_id", auth()->id())->get();
        return view('item.index')->with("items", $items);
    }

    public function show($id){
        $items = item::findOrFail($id);
        return view('item.show', compact('items'));
    }

    public function show_form(){
        $this->authorize('create', item::class);
        return view('item.create', [
            'item' => new item(),
            'categories' => Category::all(),
        ]);
    }

    public function create(Request $request){
        $this->authorize('create', item::class);
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'stock' => 'required|integer',
            'price' => 'required|numeric',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        $item = new item();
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

        return redirect()->route('item.index');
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
            'stock' => 'required|integer',
            'price' => 'required|numeric',
            'image' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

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
        return redirect()->route('item.show', $item->id);
    }


    public function delete(item $item){
        $this->authorize('delete', $item);
        $item->delete();
        return redirect()->route('item.index');
    }
}
