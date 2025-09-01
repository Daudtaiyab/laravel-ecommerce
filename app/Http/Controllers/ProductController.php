<?php
namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductController extends Controller
{

    public function loadForm()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }
    public function list()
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
            'sub_categories.name as subcategory_name'
        )
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->join('sub_categories', 'products.subcategory_id', '=', 'sub_categories.id')->get();
        return view("admin.products.list", compact("products"));
    }

    public function store(Request $request)
    {
        // $product = new Product();
        $image = $request->file('image');
        if ($image) {
            $img_name = time() . rand(100000, 999999) . $image->getClientOriginalName();
            $image->move('image', $img_name);
            $img_name = "image/" . $img_name;
        }
        $product                 = new Product();
        $slug                    = Str::slug($request->title);
        $product->title          = $request->title;
        $product->category_id    = $request->category_id;
        $product->subcategory_id = $request->subcategory;
        $product->description    = $request->description;
        $product->price          = $request->price;
        $product->d_price        = $request->d_price;
        $product->image          = isset($img_name) ? $img_name : null;
        $product->slug           = $slug;
        $product->save();
        return redirect()->route("products.list")->with("success", "Product created successfully");
    }

    public function getProduct($slug)
    {
        $product = Product::where("slug", $slug)->first();
        return view('product-detail', compact('product'));
    }

    public function addToCart(Request $request)
    {
        // dd($request->toArray());
        $productid = $request->productid;
        $userid    = Auth::user()->id;
        $quantity  = isset($request->quantity) ? $request->quantity : 1;
        if (Cart::where('product_id', $productid)->where('userid', $userid)->exists()) {
            $count = Cart::where('userid', $userid)->count();
            return response()->json(['success' => false, 'cartCount' => $count, 'msg' => 'Product already added to cart', 'background' => 'linear-gradient(to right, #ff0000, #ff000f)']);
        } else {
            $carts             = new Cart();
            $carts->userid     = $userid;
            $carts->product_id = $productid;
            $carts->quantity   = $quantity;
            $carts->save();
            $count = Cart::where('userid', $userid)->count();
            return response()->json(['success' => true, 'cartCount' => $count, 'msg' => 'Product added successfully', 'background' => 'linear-gradient(to right, #00b09b, #96c93d)']);
        }
    }

}