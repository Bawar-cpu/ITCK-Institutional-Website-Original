<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactForm;

class ContactFormController extends Controller
{

    public function index()
    {
        return view('frontend.contact.index');
    }

    /**
     * Store a new contact form submission.
     */
    public function store(Request $request)
    {
        // ✅ 1. Validate form input
        $validatedData = $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name'  => 'required|string|max:50',
            'email'      => 'required|email|max:100|unique:contact_forms,email',
            'phone'      => ['nullable', 'regex:/^(\(07\)\s?\d{8}|\+93\s?7\d{8})$/'],
            'message'    => 'required|string|max:500',
        ]);

        // ✅ 2. Save to database
        ContactForm::create($validatedData);

        // ✅ 3. Return a success response
        return back()->with('success', 'Your message has been sent successfully!');
    }
}
