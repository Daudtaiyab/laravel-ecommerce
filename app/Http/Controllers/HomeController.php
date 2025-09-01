<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\SubCategory;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function fetch(Request $request)
    {
        $products = Product::select(
            'products.title',
            'products.category_id',
            'products.subcategory_id',
            'products.price',
            'products.description',
            'products.d_price',
            'products.image',
            'products.slug',
            'products.created_at',
            'categories.name as category_name',
            'sub_categories.name as subcategory_name',
            'sub_categories.id as subid'
        )
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->join('sub_categories', 'products.subcategory_id', '=', 'sub_categories.id')->paginate(4);

        if ($request->ajax() && $request->action == "getProduct" && $request->catid != 0) {
            $products = Product::select(
                'products.title',
                'products.category_id',
                'products.subcategory_id',
                'products.price',
                'products.description',
                'products.d_price',
                'products.image',
                'products.slug',
                'products.created_at',
                'categories.name as category_name',
                'sub_categories.name as subcategory_name',
                'sub_categories.id as subid'
            )
                ->join('categories', 'products.category_id', '=', 'categories.id')
                ->join('sub_categories', 'products.subcategory_id', '=', 'sub_categories.id')->where('subcategory_id', $request->catid)->paginate(4);
            return view('productsloop', compact('products'));
        }
        $data['subcategory'] = SubCategory::all();
        $data['products']    = $products;
        $data['mobile']      = Product::select(
            'products.title',
            'products.category_id',
            'products.subcategory_id',
            'products.price',
            'products.description',
            'products.d_price',
            'products.image',
            'products.slug',
            'products.created_at',
            'categories.name as category_name',
            'sub_categories.name as subcategory_name',
            'sub_categories.id as subid'
        )
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->join('sub_categories', 'products.subcategory_id', '=', 'sub_categories.id')->where('subcategory_id', 1)->get();
        return view('index')->with($data);
    }

    public function shop(Request $request)
    {
        $products = Product::select(
            'products.id',
            'products.title',
            'products.category_id',
            'products.subcategory_id',
            'products.price',
            'products.description',
            'products.d_price',
            'products.image',
            'products.slug',
            'products.created_at',
            'categories.name as category_name',
            'sub_categories.name as subcategory_name',
            'sub_categories.id as subid'
        )
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->join('sub_categories', 'products.subcategory_id', '=', 'sub_categories.id')
            ->paginate(9);

        if ($request->ajax()) {
            $query = Product::select(
                'products.id',
                'products.title',
                'products.category_id',
                'products.subcategory_id',
                'products.price',
                'products.description',
                'products.d_price',
                'products.image',
                'products.slug',
                'products.created_at',
                'categories.name as category_name',
                'sub_categories.name as subcategory_name',
                'sub_categories.id as subid'
            )
                ->join('categories', 'products.category_id', '=', 'categories.id')
                ->join('sub_categories', 'products.subcategory_id', '=', 'sub_categories.id');

            // ✅ filter by multiple categories
            if ($request->has('category') && is_array($request->category) && count($request->category) > 0) {
                $query->whereIn('products.category_id', $request->category);
            }

            // ✅ filter by multiple subcategories
            if ($request->has('subcategory') && is_array($request->subcategory) && count($request->subcategory) > 0) {
                $query->whereIn('products.subcategory_id', $request->subcategory);
            }

            if ($request->has('price') && $request->price > 0) {
                $query->where('products.d_price', '<=', $request->price);
            }

            $products = $query->paginate(9);

            return view('shopproduct', compact('products'));
        }

        $data['subcategory'] = SubCategory::withCount('products')->get();
        $data['category']    = Category::withCount('products')->get();
        $data['products']    = $products;

        return view('shop')->with($data);
    }

}