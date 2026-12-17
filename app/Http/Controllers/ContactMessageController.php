<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactForm;

class ContactMessageController extends Controller
{

       public function index()
    {
        return view('frontend.contact.index');
    }
    /**
     * Store the contact form data.
     */
    public function store(Request $request)
    {
        // ✅ Validate user input
        $validatedData = $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name'  => 'required|string|max:50',
            'email'      => 'required|email|max:100|unique:contact_forms,email',
            'phone'      => ['nullable'],
            'message'    => 'required|string|max:500',
        ]);

        // ✅ Save validated data into database
        ContactForm::create($validatedData);

        // ✅ Return with success message
        return back()->with('success', 'Your message has been sent successfully!');
    }
}
