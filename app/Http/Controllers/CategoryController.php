<?php
namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{

    public function list()
    {
        $categories = Category::all();
        return view("admin.products.category-list", compact("categories"));
    }

    public function store(Request $request)
    {
        $category       = new Category();
        $category->name = $request->name;
        $category->save();

        return redirect('products/list')->with('success', 'Category created successfully');
    }
}