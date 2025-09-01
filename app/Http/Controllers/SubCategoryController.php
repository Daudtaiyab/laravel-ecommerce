<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;

class SubCategoryController extends Controller
{

    public function list()
    {
        $subcategories = SubCategory::select(
            'sub_categories.name',
            'sub_categories.category_id',
            'sub_categories.created_at',
            'categories.name as category_name'
        )->join('categories', 'categories.id', '=', 'sub_categories.category_id')->get();
        return view("admin.products.subcategory-list", compact("subcategories"));
    }
    public function fetch(Request $request)
    {
        $categories = SubCategory::where('id', '=', $request->category)->get();
        return response(json_encode($categories));
    }
    public function view()
    {
        $categories = Category::all();
        return view('admin.products.subcategory-create', compact('categories'));
    }

    public function store(Request $request)
    {
        $subcategory              = new SubCategory();
        $subcategory->name        = $request->name;
        $subcategory->category_id = $request->category_id;
        $subcategory->save();

        return redirect('products/list')->with('success', 'Subcategory created successfully');
    }
}