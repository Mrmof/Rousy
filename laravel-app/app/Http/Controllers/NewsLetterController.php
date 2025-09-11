<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class NewsLetterController extends Controller
{

    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $email = $request->email;

        // Send confirmation or forward email to admin
        Mail::raw("Thanks for subscribing! 🎉", function ($message) use ($email) {
            $message->to($email)
                ->subject('Newsletter Subscription Confirmed')
                ->from(config('mail.from.address'), config('mail.from.name'));
        });

        return response()->json(['message' => 'Subscribed successfully']);
    }
}
