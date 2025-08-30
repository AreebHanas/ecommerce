<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function show()
    {
        return view('contact');
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        $htmlContent = view('contact', $data)->render();

        Mail::html($htmlContent, function ($message) use ($data) {
            $message->to('areebhanas06@gmail.com')  // <-- Your email
                    ->subject('New Contact Message from ' . $data['name'])
                    ->replyTo($data['email']);
        });

        return redirect()->back()->with('success', 'Message sent successfully!');
    }
}
