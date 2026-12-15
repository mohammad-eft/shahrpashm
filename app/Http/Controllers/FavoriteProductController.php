<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\product;
use App\Models\product_attributes;
use App\Models\product_media;
use App\Models\favorite_product;
use Illuminate\Support\Facades\Auth;

class FavoriteProductController extends Controller
{
    public function add(Product $product)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'ابتدا وارد حساب کاربری خود شوید.'
            ]);
        }

        $exists = favorite_product::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'این محصول قبلاً به پسندیده‌ها اضافه شده است.'
            ]);
        }

        favorite_product::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'محصول به پسندیده‌ها اضافه شد.'
        ]);
    }
    public function remove(Product $product)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'ابتدا وارد حساب کاربری خود شوید.'
            ]);
        }

        $favorite = favorite_product::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if (!$favorite) {
            return response()->json([
                'success' => false,
                'message' => 'این محصول در لیست پسندیده‌های شما وجود ندارد.'
            ]);
        }

        $favorite->delete();

        return response()->json([
            'success' => true,
            'message' => 'محصول از پسندیده‌ها حذف شد.'
        ]);
    }
    public function list(){
        dd();
    }
}
