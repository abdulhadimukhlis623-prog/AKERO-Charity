<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
      
       public function ContactIndex(){
        return view('frontend.contact.contactpage');
    }          

    public function store(Request $request)
    {
        // ✅ Strong Validation
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|min:3',
            'email' => 'required|email:rfc,dns|max:255',
            'subject' => 'required|string|max:255|min:5',
            'message' => 'required|string|min:10|max:5000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        // ✅ Save message (secure way)
        $message = ContactMessage::create([
            'name'       => strip_tags($request->name),
            'email'      => $request->email,
            'subject'    => strip_tags($request->subject),
            'message'    => $request->message, // if you use purifier (recommended)
            'status'     => 'unread',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // ✅ Future: trigger notification (next step)
        // event(new NewContactMessage($message));

        return response()->json([
            'success' => true,
            'message' => 'Message sent successfully'
        ]);
    }


public function index()
{
    $messages = ContactMessage::latest()->paginate(10);

    return view('admin.messages.index', compact('messages'));
}



public function show($id)
{
    $message = ContactMessage::with('replies')->findOrFail($id);

    // ✅ Auto mark as read (real system behavior)
    if ($message->status === 'unread') {
        $message->update([
            'status' => 'read',
            'read_at' => Carbon::now()
        ]);
    }

    return view('admin.messages.show', compact('message'));
}




public function reply(Request $request, $id)
{
    $validator = Validator::make($request->all(), [
        'message' => 'required|string|min:3|max:1000'
    ], [
        'message.required' => 'Reply message is required!',
        'message.min' => 'Reply must be at least 3 characters.',
        'message.max' => 'Reply cannot exceed 1000 characters.'
    ]);

    // ❌ VALIDATION ERROR
    if ($validator->fails()) {
        return back()
            ->withErrors($validator)
            ->withInput()
            ->with('error', $validator->errors()->first());
    }

    $contact = ContactMessage::findOrFail($id);

    // ✅ Save reply
    $contact->replies()->create([
        'message' => $request->message,
        'is_admin' => true
    ]);

    // ✅ Update status
    $contact->update([
        'status' => 'replied',
        'replied_at' => now()
    ]);

    // ✅ Send Email
    Mail::raw($request->message, function($mail) use ($contact){
        $mail->to($contact->email)
             ->subject('Reply: ' . $contact->subject);
    });

    return back()->with('success', 'Reply sent successfully!');
}
public function destroy($id)
{
    $message = ContactMessage::findOrFail($id);
    $message->delete();

    return redirect()->back()->with('success', 'Message deleted successfully');
}

// ContactController.php

public function notifications()
{
    $messages = ContactMessage::latest()
        ->take(5)
        ->get();

    $unreadCount = ContactMessage::where('status', 'unread')->count();

    return response()->json([
        'messages' => $messages,
        'unread' => $unreadCount
    ]);
}


public function markAsRead($id)
{
    $message = ContactMessage::findOrFail($id);

    if($message->status === 'unread'){
        $message->update([
            'status' => 'read',
            'read_at' => now()
        ]);
    }

    return response()->json(['success' => true]);
}


}
