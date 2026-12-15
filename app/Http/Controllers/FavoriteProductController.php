<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\product;
use App\Models\product_attributes;
use App\Models\product_media;
use App\Models\favorite_product;
use Illuminate\Support\Facades\Auth;
use App\classes\homeSetting;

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
    // public function list(){
    //     $setting=homeSetting::document();
    //     if(!Auth::check()){
    //         return redirect('/');
    //     }
    //     $favorites = Auth::user()->favoriteProducts()->with('media')->paginate(10);
    //     $flag=false;
    //     foreach ($favorites as $favorite) {
    //         $count=count($favorite->media);
    //         $sum=0;
    //         foreach ($favorite->media as $media) {
    //             $sum++;
    //             if($media->is_main==1){
    //                 $flag=true;
    //             }
    //             if($flag){
    //                 $favorite->media_path=$media->media_path;
    //             }
    //             if($sum==$count && $flag==false){
    //                 $favorite->media_path=$media->media_path;
    //             }

    //         }
    //         // dd($favorite->media);
    //         $flag=false;
    //     }
    //     // dd($products);
    //     return view('user.favoritProduct.list',['setting'=>$setting,'favorites'=>$favorites]);
    // }
    public function list()
    {
        $setting = homeSetting::document();

        if (!Auth::check()) {
            return redirect('/');
        }

        $favorites = Auth::user()
            ->favoriteProducts()
            ->with(['media'])
            ->paginate(10);

        foreach ($favorites as $favorite) {

            $mainMedia = $favorite->media->firstWhere('is_main', 1);

            if (!$mainMedia) {
                $mainMedia = $favorite->media->last();
            }

            $favorite->media_path = $mainMedia
                ? $mainMedia->media_path
                : null;
        }

        return view('user.favoritProduct.list', [
            'setting' => $setting,
            'favorites' => $favorites
        ]);
    }
}
