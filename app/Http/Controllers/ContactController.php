<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    //
    public function submit(Request $request){
        $validData = $request->validate
        (
            [
                  'name' => 'required',
                  'email'=> ['required', 'email'],
                  'message' => 'required'
            ]
        );

        // send email
            Mail::to('diarrisso49@gmail.com')
                ->send(new ContactMail($validData['name'], $validData['email'], $validData['message']));
         return ['success'=> true];

    }
}
