<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use PhpParser\Node\Expr\FuncCall;

class ContactController extends Controller
{
    public function show()
    {
        return view('contact');
    }

    // Handle Submission
    public function submit(Request $request)
    {
        //Validate inputs
        $validated = $request->validate([
            'name' => 'required | string | max: 100',
            'email' => 'required | email',
            'phone' => 'nullable | string | max: 20',
            'message' => 'required | string | max: 1000'
        ]);
        //✅Save to database
        Contact::create($validated);

        //✅Redirect with success
        return redirect()->route('contact.thanks')->with('success', 'Your message has been sent successfully!');
    }

    public function thanks()
    {
        return view('contact-thanks');
    }
}
