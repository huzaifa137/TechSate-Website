<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Throwable;

class EnquiryController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        // Bots fill the hidden field: pretend it worked and keep nothing.
        if ($request->filled('website')) {
            return response()->json(['ok' => true]);
        }

        if ($request->integer('ts') > 0 && now()->getTimestampMs() - $request->integer('ts') < 3000) {
            return response()->json(['ok' => false, 'error' => 'Please take a moment to complete the form.'], 429);
        }

        $check = Validator::make($request->all(), [
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:160',
            'message' => 'required|string|max:6000',
            'organisation' => 'nullable|string|max:160',
            'project' => 'nullable|string|max:160',
            'subject' => 'nullable|string|max:200',
            'budget' => 'nullable|string|max:100',
            'timeline' => 'nullable|string|max:100',
        ]);

        if ($check->fails()) {
            return response()->json(['ok' => false, 'error' => 'Please complete the required fields with a valid email.'], 422);
        }

        $in = $check->validated();
        $subject = $in['subject'] ?? 'Website enquiry';

        DB::transaction(function () use ($in, $subject) {
            Message::create([
                'from' => $in['name'], 'email' => $in['email'], 'org' => $in['organisation'] ?? null,
                'subject' => $subject, 'body' => $in['message'],
            ]);

            // A newsletter sign-up is not a sales lead.
            if ($subject !== 'Newsletter subscription') {
                Lead::create([
                    'name' => $in['name'], 'email' => $in['email'], 'org' => $in['organisation'] ?? null,
                    'service' => $in['project'] ?? null, 'budget' => $in['budget'] ?? null, 'timeline' => $in['timeline'] ?? null,
                    'source' => str_starts_with($subject, 'Project brief') ? 'Start-a-project wizard' : 'Contact form',
                    'notes' => $in['message'],
                ]);
            }
        });

        // The enquiry is already saved, so a mail failure is only logged.
        try {
            Mail::raw("From: {$in['name']} <{$in['email']}>\n\n{$in['message']}", fn ($mail) => $mail
                ->to(config('console.enquiry_email'))->replyTo($in['email'])
                ->subject('[TechSate website] '.preg_replace('/\s+/', ' ', $subject)));
        } catch (Throwable $e) {
            report($e);
        }

        return response()->json(['ok' => true]);
    }
}
