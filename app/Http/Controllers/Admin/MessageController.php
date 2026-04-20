<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
     public function index()
    {
        $messages = Message::orderBy('created_at', 'desc')->paginate(15);
        $stats = [
            'total' => Message::count(),
            'new' => Message::where('status', 'New')->count(),
            'replied' => Message::where('status', 'Replied')->count(),
        ];
        return view('admin.messages.index', compact('messages', 'stats'));
    }

    public function show($id)
    {
        $message = Message::findOrFail($id);
        if ($message->status == 'New') {
            $message->update(['status' => 'Read']);
        }
        return view('admin.messages.show', compact('message'));
    }

    public function reply(Request $request, $id)
    {
        $message = Message::findOrFail($id);
        
        $request->validate([
            'reply' => 'required|string',
        ]);

        $message->update([
            'admin_reply' => $request->reply,
            'status' => 'Replied',
            'replied_at' => now(),
            'replied_by' => Auth::id(),
        ]);

        return redirect()->route('admin.messages.index')->with('success', 'Reply sent successfully!');
    }

    public function destroy($id)
    {
        $message = Message::findOrFail($id);
        $message->delete();
        return redirect()->route('admin.messages.index')->with('success', 'Message deleted successfully!');
    }

}
