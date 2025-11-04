<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Mail\ContactusMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
   public function contactUs()
    {
        return view('contactus');
    }

    public function sendemail(Request $request)
    {
        // dd($request->all())
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'nullable|email',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|max:2000',
        ]);

        $contact = Contact::create([
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
             'message' => $validated['message'],
             'subject' => $validated['subject'],
             'ip_address' => $request->ip(),
        ]);

       
        Mail::to('admin@gmail.com')->queue(new ContactusMail($contact));


        return back()->with('success', 'Your message has been sent successfully!');
    }
}

