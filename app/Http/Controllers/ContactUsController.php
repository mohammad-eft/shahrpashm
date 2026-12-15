<?php

namespace App\Http\Controllers;
use App\Models\contactUs;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\classes\homeSetting;
use App\Models\phone_code;
class ContactUsController extends Controller
{
    public function create()
    {
        $setting = homeSetting::document();
        return view('contactUs.create', ['setting'=>$setting]);
    }

    public function store(Request $request)
    {
        $userId = null;
        if(Auth::check()){
            $userId = Auth::id();
        }
        contactUs::create([
            'user_id'=>$userId,
            'title' => $request->title,
            'description' => $request->description,
            'phoneNumber' => $request->phoneNumber
        ]);
        // if(Auth::check())
        //     return to_route('contactUs.myMessage');
        // if(!Auth::check())
        return redirect('/')->with('contactMessage', 'پیام شما با موفقیت به ادمین ارسال شد');
    }

    public function index()
    {
        $allContactUs = contactUs::all();
        $setting = homeSetting::document();
        return view('admin.contactUs.index', ['allContactUs' => $allContactUs, 'setting'=>$setting]);
    }
    public function single(contactUs $contactUs)
    {
        $setting = homeSetting::document();
        return view('admin.contactUs.single', ['contactUs' => $contactUs, 'setting'=>$setting]);
    }
    public function clientSingle(contactUs $contactUs)
    {
        $setting = homeSetting::document();
        return view('contactUs.show', ['contactUs' => $contactUs, 'setting'=>$setting]);
    }
    public function myMessage()
    {
        $setting = homeSetting::document();
        return view('contactUs.myMessage', ['setting'=>$setting]);
    }

    public function edit(contactUs $contactUs)
    {
        $setting = homeSetting::document();
        return view('contactUs.edit', ['contactUs' => $contactUs,'setting'=>$setting]);
    }

    public function update(Request $request)
    {
        $contactUs = contactUs::find($request->id);
        $contactUs->title = $request->title;
        $contactUs->description = $request->description;
        $contactUs->phoneNumber = $request->phoneNumber;
        $contactUs->save();
        return to_route('contactUs.myMessage');
    }

    public function delete(contactUs $contactUs)
    {
        $contactUs->delete();
        return redirect()->back();
        // return to_route('contactUs.myMessage');
    }
    public function deleteAll(Request $request)
    {
        if(!isset($request->allContactUs)){
            return redirect()->back()->with('message', 'هیچ موردی برای حذف وجود ندارد');
        }
        foreach($request->allContactUs as $contactUs){
            $contactUs = contactUs::find($contactUs);
        }
        $contactUs->delete();
        return redirect()->back()->with('success', 'همه موارد انتخاب شده حذف شدند');
    }
    public function sendCode(Request $request){
        $phoneNumber = $request->input('phoneNumber');
        $code = rand(1000, 10000);
        phone_code::upsert(['phoneNumber' => $request->phoneNumber, 'code' => $code], ['phoneNumber'], ['code']);
        
        $ch = curl_init('https://api.iranpayamak.com/ws/v1/sms/pattern');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json',
            'Api-Key: osgFftrhVdgwBgUCTgKpESk2mNzHBoIVfCm7cFIj6CMZZPcYSf',
            'Content-Type: application/json'
        ]);
        $payload = [
            'code' => 'r7wOuTW7lk',
            'attributes' => [
                'activation_code' => $code,
            ],
            'recipient' => $phoneNumber,
            'line_number' => '50002178584000',
            'number_format' => 'english'
        ];
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        $response = curl_exec($ch);
        return response()->json($response);
    }
    public function checkCode(Request $request){
        $phoneNumber = $request->input('phoneNumber');
        $code = $request->input('code');
        $response = phone_code::where('phoneNumber', $phoneNumber)->where('code', $code)->first();
        $flag = false;
        if($response){
            $flag = true;
        }
        return response()->json($flag);
    }

}
