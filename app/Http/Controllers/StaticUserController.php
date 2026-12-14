<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\staticUser;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\classes\homeSetting;
class StaticUserController extends Controller
{
    public function create(){
        $setting=homeSetting::document();
        return view('admin.staticUser.create',['setting'=>$setting]);
        dd('create');
    }
    public function store(Request $request){
        staticUser::create([
            'name'=>$request->name,
            'message'=>$request->message,
        ]);
        return to_route('staticUser.list');
        dd('store');
    }
    public function list(){
        $users=staticUser::all();
        $setting=homeSetting::document();
        return view('admin.staticUser.list',['users'=>$users,'setting'=>$setting]);
        dd('list');
    }
    public function delete(staticUser $staticUser){
        $staticUser->delete();
        return to_route('staticUser.list');
        dd('delete');
    }
    public function edit(Request $request , staticUser $staticUser){
        $setting=homeSetting::document();
        return view('admin.staticUser.edit',['user'=>$staticUser,'setting'=>$setting]);
        dd('edit');
    }
    public function update(Request $request , staticUser $staticUser){
        $staticUser->name=$request->name;
        $staticUser->message=$request->message;
        $staticUser->save();
        return to_route('staticUser.list');
        dd('update');
    }
}
