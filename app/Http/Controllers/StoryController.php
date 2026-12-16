<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\story;
use App\Models\main_story;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StoryController extends Controller
{
    public function create(){
        $main_story = main_story::all();
        return view('admin.story.create' , ['main_story' => $main_story]);
    }
    public function store(Request $request){
    //    dd($request->all());
        $name = Str::uuid().request()->file('img')->getClientOriginalName();
        $format = request()->file('img')->getClientOriginalExtension();
//        dd($name);
        $request->file('img')->storeAs('story' , $name , 'public');
        story::create([
            'title' => $request->title,
            'summry' => $request->summry,
            'path' => $name,
            'format' => $format,
            'main_story_id' => $request->main_story_id
        ]);
        return to_route('story.create')->with('message' , "محتوای استوری با موفقیت ثبت شد");
    }
    public function delete(story $story){
        $story->delete();
        return to_route("story.index");
    }
    public function edit(story $story){
        $main_stories = main_story::all();
        return view("admin.story.edit" , ['story' => $story , 'main_stories' => $main_stories]);
    }
    public function update(Request $request){
        $story = story::find($request->id);
        $story->title = $request->title;
        $story->summry = $request->summry;
        $story->main_story_id = $request->main_story_id;
        if(isset($request->file)){
            $name = Str::uuid().request()->file('file')->getClientOriginalName();
            $format = request()->file('file')->getClientOriginalExtension();
            $request->file('file')->storeAs('story' , $name , 'public');
            $story->format = $format;
            $story->path = $name;
        }
        $story->save();
        return to_route("story.index");
    }
    public function index(){    
        $stories = story::all();
        foreach ($stories as $story) {
            $story->main_story;
            // dd($story->main_story);
        }
        return view("admin.story.index" , ['stories' => $stories]);
    }
}
