<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
     public function submit(Request $request)
    {
        // Validate the form data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        // Here you can:
        // 1. Save to database
        // 2. Send email notification
        
        // Return success response for AJAX
        return response()->json([
            'success' => true,
            'message' => 'Thank you for contacting us! We will get back to you within 24 hours.'
        ]);
    }
    
}
