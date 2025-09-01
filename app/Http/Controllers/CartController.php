<?php
namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function fetch()
    {

        if (Auth::check()) {
            $cart = Cart::where("userid", Auth::user()->id)->get();
            foreach ($cart as $item) {
                $item->total_price = $item->product->d_price * $item->quantity;
            }
            $grandTotal = $cart->sum('total_price');
            return view('cart', compact('cart', 'grandTotal'));
        } else {
            return redirect()->route('user.login');
        }
    }

    public function updateCart(Request $request)
    {
        $cart           = Cart::where('product_id', $request->pid)->where('userid', Auth::user()->id)->first();
        $cart->quantity = $request->quantity;
        $cart->save();
        $total_value = $cart->quantity * $cart->product->d_price;
        $cart        = Cart::where("userid", Auth::user()->id)->get();
        foreach ($cart as $item) {
            $item->total_price = $item->product->d_price * $item->quantity;
        }
        $grandTotal = $cart->sum('total_price');
        return response()->json(['totalValue' => $total_value, 'grandTotal' => $grandTotal]);
    }
    public function deleteCart(Request $request)
    {
        $cart = Cart::where('product_id', $request->pid)->where('userid', Auth::user()->id)->first();
        $cart->delete();
        $cart = Cart::where("userid", Auth::user()->id)->get();
        foreach ($cart as $item) {
            $item->total_price = $item->product->d_price * $item->quantity;
        }
        $grandTotal = $cart->sum('total_price');
        $count      = Cart::where('userid', Auth::user()->id)->count();
        if ($count == 0) {
            return response()->json(['grandTotal' => $grandTotal, 'count' => $count, 'empty' => 'No products in your cart.']);
        } else {
            return response()->json(['grandTotal' => $grandTotal, 'count' => $count]);
        }

    }
}