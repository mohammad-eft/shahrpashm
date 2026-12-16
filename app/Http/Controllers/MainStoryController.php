<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\main_story;
use App\Models\story;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MainStoryController extends Controller
{
    public function create(){
        return view('admin.main_story.create');
    }
    public function store(Request $request){
//         dd($request->all());
        $name_img = Str::uuid().request()->file('img')->getClientOriginalName();
        $request->file('img')->storeAs('story' , $name_img , 'public');
        main_story::create([
            'title' => $request->title,
            'summry' => $request->summry,
            'img' => $name_img
        ]);
        return to_route('main_story.create')->with('message' , "استوری با موفقیت ثبت شد");
    }
    public function delete(main_story $main_story){
        story::where('main_story_id' , $main_story->id)->delete();
        $main_story->delete();
        return to_route("main_story.index");
        // dd($main_story->story);
    }
     public function add_store(Request $request){
        $main_story = main_story::find($request->input('id'));
        $stores = $main_story->story;
        return response()->json($stores);
    }
    public function edit(main_story $main_story){
        return view("admin.main_story.edit" , ['main_story' => $main_story]);
    }
    public function update(Request $request){
        $main_story=main_story::find($request->id);
        if(isset($request->file)){
            Storage::disk('public')->delete($main_story->img);
            $name_img = Str::uuid().request()->file('file')->getClientOriginalName();
            $request->file('file')->storeAs('story' , $name_img , 'public');
            $main_story->img=$name_img;
        }
        $main_story->title=$request->title;
        $main_story->summry=$request->summry;
        $main_story->save();
        return to_route("main_story.index");
    }
    public function index(){
        $main_stories = main_story::all();
        return view("admin.main_story.index" , ['main_stories' => $main_stories]);
    }
    public function store_content(main_story $main_story){
        return view("admin.main_story.index_story_content" , ['main_story' => $main_story]);
    }
}
