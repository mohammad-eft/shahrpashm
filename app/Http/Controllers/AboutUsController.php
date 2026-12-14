<?php

namespace App\Http\Controllers;

use App\Models\aboutUs;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\classes\homeSetting;
use Illuminate\Support\Facades\Storage;

class AboutUsController extends Controller
{
    public function create_edit()
    {
        $setting = homeSetting::document();
        $aboutUs = aboutUs::first();
        return view('admin.aboutUs.create', ['aboutUs' => $aboutUs, 'setting'=>$setting]);
    }

    public function updateOrcreate(Request $request)
    {
        $id = $request->id ?? 1;
        $aboutUs = aboutUs::find($id);
        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'image_title' => $request->image_title,
            'image_subtitle' => $request->image_subtitle,
        ];
        if ($request->hasFile('image')) {
            if ($aboutUs && $aboutUs->image) {
                Storage::disk('public')->delete($aboutUs->image);
            }
            $data['image'] = $request->file('image')->store('aboutUs', 'public');
        }
        aboutUs::updateOrCreate(
            ['id' => $id],
            $data
        );

        return redirect()->back()->with('success', 'اطلاعات با موفقیت ذخیره شدند');
    }

    public function index()
    {
        $allAboutUs = aboutUs::all();
        $setting = homeSetting::document();
        return view('admin.aboutUs.index', ['allAboutUs' => $allAboutUs, 'setting'=>$setting]);
    }

    public function delete(aboutUs $aboutUs)
    {
        $aboutUs->delete();
        return redirect('/aboutUs/aboutUs');
    }

    public function clientList()
    {
        $aboutUs = aboutUs::first();
        $setting = homeSetting::document();
        return view("about", ['aboutUs' => $aboutUs, 'setting'=>$setting]);
    }
}
