<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\story;
use App\Models\main_story;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StoryController extends Controller
{
    public function create()
    {
        $main_story = main_story::all();

        return view('admin.story.create', [
            'main_story' => $main_story
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'summry' => 'nullable|string',
            'main_story_id' => 'required|exists:main_stories,id',
            'img' => [
                'required',
                'file',
                'max:30720',
                'mimetypes:image/jpeg,image/png,image/webp,video/mp4',
            ],
        ], [
            'title.required' => 'وارد کردن عنوان استوری الزامی است.',
            'title.string' => 'عنوان استوری باید متن باشد.',
            'title.max' => 'عنوان استوری نباید بیشتر از ۲۵۵ کاراکتر باشد.',

            'summry.string' => 'کپشن استوری باید متن باشد.',

            'main_story_id.required' => 'انتخاب استوری اصلی الزامی است.',
            'main_story_id.exists' => 'استوری اصلی انتخاب‌شده معتبر نیست.',

            'img.required' => 'انتخاب تصویر یا ویدیوی استوری الزامی است.',
            'img.file' => 'فایل انتخاب‌شده معتبر نیست.',
            'img.max' => 'حجم فایل نباید بیشتر از ۳۰ مگابایت باشد.',
            'img.mimetypes' => 'فقط تصاویر JPG، JPEG، PNG، WEBP و ویدیوهای MP4 مجاز هستند.',
        ]);

        $file = $request->file('img');

        $mimeType = $file->getMimeType();

        $allowedMimes = [
            'image/jpeg',
            'image/png',
            'image/webp',
            'video/mp4',
        ];

        if (!in_array($mimeType, $allowedMimes, true)) {
            return back()
                ->withErrors(['img' => 'فرمت فایل انتخاب‌شده مجاز نیست.'])
                ->withInput();
        }

        $extension = $file->guessExtension();

        $name = Str::uuid() . '.' . $extension;

        $file->storeAs('story', $name, 'public');

        story::create([
            'title' => $request->title,
            'summry' => $request->summry,
            'path' => $name,
            'format' => $extension,
            'main_story_id' => $request->main_story_id
        ]);

        return to_route('story.create')
            ->with('message', 'محتوای استوری با موفقیت ثبت شد');
    }

    public function delete(story $story)
    {
        $story->delete();

        return to_route('story.index');
    }

    public function edit(story $story)
    {
        $main_stories = main_story::all();

        return view('admin.story.edit', [
            'story' => $story,
            'main_stories' => $main_stories
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:stories,id',
            'title' => 'required|string|max:255',
            'summry' => 'nullable|string',
            'main_story_id' => 'required|exists:main_stories,id',
            'file' => [
                'nullable',
                'file',
                'max:30720',
                'mimetypes:image/jpeg,image/png,image/webp,video/mp4',
            ],
        ], [
            'id.required' => 'شناسه استوری ارسال نشده است.',
            'id.exists' => 'استوری موردنظر پیدا نشد.',

            'title.required' => 'وارد کردن عنوان استوری الزامی است.',
            'title.string' => 'عنوان استوری باید متن باشد.',
            'title.max' => 'عنوان استوری نباید بیشتر از ۲۵۵ کاراکتر باشد.',

            'summry.string' => 'کپشن استوری باید متن باشد.',

            'main_story_id.required' => 'انتخاب استوری اصلی الزامی است.',
            'main_story_id.exists' => 'استوری اصلی انتخاب‌شده معتبر نیست.',

            'file.file' => 'فایل انتخاب‌شده معتبر نیست.',
            'file.max' => 'حجم فایل نباید بیشتر از ۳۰ مگابایت باشد.',
            'file.mimetypes' => 'فقط تصاویر JPG، JPEG، PNG، WEBP و ویدیوهای MP4 مجاز هستند.',
        ]);

        $story = story::findOrFail($request->id);

        $story->title = $request->title;
        $story->summry = $request->summry;
        $story->main_story_id = $request->main_story_id;

        if ($request->hasFile('file')) {

            $file = $request->file('file');

            $mimeType = $file->getMimeType();

            $allowedMimes = [
                'image/jpeg',
                'image/png',
                'image/webp',
                'video/mp4',
            ];

            if (!in_array($mimeType, $allowedMimes, true)) {
                return back()
                    ->withErrors(['file' => 'فرمت فایل انتخاب‌شده مجاز نیست.'])
                    ->withInput();
            }

            $extension = $file->guessExtension();

            $name = Str::uuid() . '.' . $extension;

            $file->storeAs('story', $name, 'public');

            // حذف فایل قبلی
            if ($story->path) {
                Storage::disk('public')->delete('story/' . $story->path);
            }

            $story->format = $extension;
            $story->path = $name;
        }

        $story->save();

        return to_route('story.index');
    }

    public function index()
    {
        $stories = story::all();

        foreach ($stories as $story) {
            $story->main_story;
        }

        return view('admin.story.index', [
            'stories' => $stories
        ]);
    }
}
