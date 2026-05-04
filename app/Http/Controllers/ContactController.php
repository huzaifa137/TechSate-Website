<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    /**
     * Handle contact form submission
     */
    public function submit(Request $request)
    {
        // Validate the form data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|min:10',
        ]);

        // Set default subject if not provided
        if (empty($validated['subject'])) {
            $validated['subject'] = 'New Contact Form Message';
        }

        try {
            // Save to database
            $contactMessage = ContactMessage::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'subject' => $validated['subject'],
                'message' => $validated['message'],
                'status' => 'New',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            // Send email notification to admin (techsatetechnologies@gmail.com)
            $this->sendAdminNotification($contactMessage);

            // Return success response for AJAX
            return response()->json([
                'success' => true,
                'message' => 'Thank you for contacting us! We will get back to you within 24 hours.',
                'data' => $contactMessage
            ]);

        } catch (\Exception $e) {
            // Log error for debugging
            Log::error('Contact form submission error: ' . $e->getMessage());
            
            // Still return success to user but log the error
            return response()->json([
                'success' => true,
                'message' => 'Thank you for contacting us! We have received your message.',
            ]);
        }
    }

    /**
     * Send email notification to admin
     */
    private function sendAdminNotification($message)
    {
        try {
            // Using Laravel's mail system
            Mail::send('emails.contact-notification', ['messageData' => $message], function ($mail) use ($message) {
                $mail->to('techsatetechnologies@gmail.com')
                     ->subject('New Contact Message: ' . $message->subject)
                     ->from($message->email, $message->name)
                     ->replyTo($message->email, $message->name);
            });
        } catch (\Exception $e) {
            Log::error('Failed to send admin email: ' . $e->getMessage());
        }
    }
}