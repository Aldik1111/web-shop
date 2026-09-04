<?php

namespace App\Http\Controllers;

use App\ItemStatus;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(){
        $categories = Category::all();
        return view('category.index')->with("categories", $categories);
    }

    public function item_by_category($id){
        $items = Item::where('category_id', $id)->where('status', ItemStatus::Active)->paginate(10);
        return view('item.index')->with("items", $items);
    }

    public function show_form(){
        return view('category.create');
    }

    public function create(Request $request){
        $data = $request->validate([]);

        $category = new Category;
        $category -> name = $data['name'];
        $category -> description = $data['description'];
        $category -> save();

        return redirect()->route('categories');
    }

    public function edit($id){
        $category = Category::findOrFail($id);
        if ($category->user_id !== auth()->id()){
            return view('category.index');
        }
        return view('category.edit')->with("category", $category);
    }

    public function update($id, Request $request){
        $data = $request->validate([]);

        $category = new Category;
        $category->name= $data['name'];
        $category->description = $data['description'];

        $category->save();

        return redirect()->route('categories.index');
    }

    public function delete($id){
        $category = Category::findOrFail($id);
        if ($category->user_id !== auth()->id()){
            return redirect()->route('/');
        }
        $category->delete();
        return redirect()->route('category');
    }
}
