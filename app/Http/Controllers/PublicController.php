<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PublicController extends Controller
{
    public function homepage() {
        return view('welcome');
    }

    public function contactUs() {
        return view('contactUs');
    }

    public function thankYou(){
        return view('thankYou');
    }

    public function submit(Request $request) {

        $contactMail = [
            'username' => $request->input('username'),
            'useremail' => $request->input('useremail'),
            'usermessage' => $request->input('usermessage'),
        ];
    
        // dd($contactMail);

        Mail::to($contactMail['useremail'])->send(new ContactMail($contactMail));
        return redirect()->route('thankYou');
    }
}
