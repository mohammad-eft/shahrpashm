<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\main_story;
use App\Models\story;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MainStoryController extends Controller
{
    public function create()
    {
        return view('admin.main_story.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'summry' => 'nullable|string',
            'img' => 'required|image|mimes:jpg,jpeg,png,webp|max:30720',
        ], [
            'title.required' => 'وارد کردن عنوان استوری الزامی است.',
            'title.string' => 'عنوان استوری باید متن باشد.',
            'title.max' => 'عنوان استوری نباید بیشتر از ۲۵۵ کاراکتر باشد.',

            'summry.string' => 'کپشن استوری باید متن باشد.',

            'img.required' => 'انتخاب تصویر الزامی است.',
            'img.image' => 'فایل انتخاب‌شده باید تصویر باشد.',
            'img.mimes' => 'فقط فرمت‌های JPG، JPEG، PNG و WEBP مجاز هستند.',
            'img.max' => 'حجم تصویر نباید بیشتر از ۳۰ مگابایت باشد.',
        ]);

        $file = $request->file('img');

        // تولید نام امن و تصادفی برای فایل
        $extension = $file->guessExtension();
        $name_img = Str::uuid() . '.' . $extension;

        $file->storeAs('main_story', $name_img, 'public');

        main_story::create([
            'title' => $request->title,
            'summry' => $request->summry,
            'img' => $name_img
        ]);

        return to_route('main_story.create')
            ->with('message', 'استوری با موفقیت ثبت شد');
    }

    public function delete(main_story $main_story)
    {
        story::where('main_story_id', $main_story->id)->delete();

        // حذف تصویر کاور
        Storage::disk('public')->delete('main_story/' . $main_story->img);

        $main_story->delete();

        return to_route('main_story.index');
    }

    public function add_store(Request $request)
    {
        $main_story = main_story::find($request->input('id'));

        if (!$main_story) {
            return response()->json([
                'success' => false,
                'message' => 'استوری موردنظر پیدا نشد.'
            ], 404);
        }

        $stores = $main_story->story;

        return response()->json($stores);
    }

    public function edit(main_story $main_story)
    {
        return view('admin.main_story.edit', [
            'main_story' => $main_story
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:main_stories,id',
            'title' => 'required|string|max:255',
            'summry' => 'nullable|string',
            'file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:30720',
        ], [
            'id.required' => 'شناسه استوری ارسال نشده است.',
            'id.integer' => 'شناسه استوری نامعتبر است.',
            'id.exists' => 'استوری موردنظر پیدا نشد.',

            'title.required' => 'وارد کردن عنوان استوری الزامی است.',
            'title.string' => 'عنوان استوری باید متن باشد.',
            'title.max' => 'عنوان استوری نباید بیشتر از ۲۵۵ کاراکتر باشد.',

            'summry.string' => 'کپشن استوری باید متن باشد.',

            'file.image' => 'فایل انتخاب‌شده باید تصویر باشد.',
            'file.mimes' => 'فقط فرمت‌های JPG، JPEG، PNG و WEBP مجاز هستند.',
            'file.max' => 'حجم تصویر نباید بیشتر از ۳۰ مگابایت باشد.',
        ]);

        $main_story = main_story::findOrFail($request->id);

        if ($request->hasFile('file')) {

            $file = $request->file('file');

            // تولید نام امن و تصادفی
            $extension = $file->guessExtension();
            $name_img = Str::uuid() . '.' . $extension;

            // ذخیره تصویر جدید
            $file->storeAs('main_story', $name_img, 'public');

            // حذف تصویر قبلی
            Storage::disk('public')->delete('main_story/' . $main_story->img);

            $main_story->img = $name_img;
        }

        $main_story->title = $request->title;
        $main_story->summry = $request->summry;

        $main_story->save();

        return to_route('main_story.index');
    }

    public function index()
    {
        $main_stories = main_story::all();

        return view('admin.main_story.index', [
            'main_stories' => $main_stories
        ]);
    }

    public function store_content(main_story $main_story)
    {
        return view('admin.main_story.index_story_content', [
            'main_story' => $main_story
        ]);
    }
}
