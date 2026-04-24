<?php
// File: app/Http/Controllers/ContactController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactMessage;
use App\Mail\ContactAutoReply;
use App\Mail\AdminNotification;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class ContactController extends Controller
{
    public function ContactIndex()
    {
        $settings = \DB::table('site_settings')->first();
        return view('frontend.contact.contactpage', compact('settings'));
    }

    public function store(Request $request)
    {
        // Enhanced Validation
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100|min:3|regex:/^[a-zA-Z\s]+$/',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255|min:5',
            'message' => 'required|string|min:10|max:5000',
        ], [
            'name.regex' => 'Name can only contain letters and spaces.',
            'email.email' => 'Please enter a valid email address.',
            'subject.min' => 'Subject must be at least 5 characters.',
            'message.min' => 'Message must be at least 10 characters.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Save message
            $message = ContactMessage::create([
                'name' => htmlspecialchars(strip_tags($request->name)),
                'email' => filter_var($request->email, FILTER_SANITIZE_EMAIL),
                'subject' => htmlspecialchars(strip_tags($request->subject)),
                'message' => htmlspecialchars(strip_tags($request->message)),
                'status' => 'unread',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'reference_number' => 'REF-' . strtoupper(uniqid()),
            ]);

            // Send auto-reply email to user
            Mail::to($message->email)->send(new ContactAutoReply($message));

            // Send notification to admin
            $adminEmail = \DB::table('site_settings')->value('email') ?? config('mail.from.address');
            Mail::to($adminEmail)->send(new AdminNotification($message));

            return response()->json([
                'status' => 'success',
                'message' => 'Thank you! Your message has been sent successfully. Please check your email for confirmation.',
                'reference' => $message->reference_number
            ]);

        } catch (\Exception $e) {
            \Log::error('Contact form error: ' . $e->getMessage());
            
            return response()->json([
                'status' => 'error',
                'message' => 'Sorry, something went wrong. Please try again later.'
            ], 500);
        }
    }

    public function index()
    {
        $messages = ContactMessage::withCount('replies')
            ->latest()
            ->paginate(15);
        
        $unreadCount = ContactMessage::where('status', 'unread')->count();
        $totalCount = ContactMessage::count();
        $repliedCount = ContactMessage::where('status', 'replied')->count();

        return view('admin.messages.index', compact('messages', 'unreadCount', 'totalCount', 'repliedCount'));
    }

    public function show($id)
    {
        $message = ContactMessage::with(['replies' => function($q) {
            $q->latest();
        }])->findOrFail($id);

        // Auto mark as read
        if ($message->status === 'unread') {
            $message->update([
                'status' => 'read',
                'read_at' => Carbon::now()
            ]);
        }

        // Quick replies
        $quickReplies = [
            'Thank you for contacting us. We have received your message and will get back to you shortly.',
            'We appreciate your patience. Your inquiry is being reviewed by our team.',
            'Thank you for your interest. We will respond to your query within 24 hours.',
            'Your message has been forwarded to the appropriate department.',
        ];

        return view('admin.messages.show', compact('message', 'quickReplies'));
    }

    public function reply(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'message' => 'required|string|min:3|max:2000'
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', $validator->errors()->first());
        }

        try {
            $contact = ContactMessage::findOrFail($id);

            // Save reply
            $reply = $contact->replies()->create([
                'message' => $request->message,
                'is_admin' => true,
                'admin_name' => auth()->user()->name ?? 'Admin'
            ]);

            // Update status
            $contact->update([
                'status' => 'replied',
                'replied_at' => now()
            ]);

            // Send email reply
            Mail::send('emails.admin-reply', [
                'contact' => $contact,
                'replyMessage' => $request->message
            ], function($mail) use ($contact) {
                $mail->to($contact->email)
                     ->subject('Re: ' . $contact->subject)
                     ->replyTo(config('mail.from.address'), config('app.name'));
            });

            return back()->with('success', 'Reply sent successfully to ' . $contact->email);

        } catch (\Exception $e) {
            \Log::error('Reply error: ' . $e->getMessage());
            return back()->with('error', 'Failed to send reply. Please try again.');
        }
    }

    public function quickReply(Request $request, $id)
    {
        $contact = ContactMessage::findOrFail($id);
        
        $quickReplies = [
            'thanks' => 'Thank you for contacting us. We have received your message and will get back to you shortly.',
            'received' => 'We have received your inquiry and appreciate you reaching out to us.',
            'review' => 'Your message is being reviewed by our support team. We will respond within 24-48 hours.',
            'resolved' => 'We believe your inquiry has been resolved. Please let us know if you need further assistance.',
        ];

        $replyText = $quickReplies[$request->type] ?? $request->message;

        return $this->reply(new Request(['message' => $replyText]), $id);
    }

    public function destroy($id)
    {
        $message = ContactMessage::findOrFail($id);
        $message->delete();

        return redirect()->back()->with('success', 'Message deleted successfully');
    }

    public function bulkDelete(Request $request)
    {
        $ids = explode(',', $request->ids);
        ContactMessage::whereIn('id', $ids)->delete();

        return response()->json(['success' => true, 'message' => 'Selected messages deleted']);
    }

    public function notifications()
    {
        $messages = ContactMessage::latest()
            ->take(8)
            ->get()
            ->map(function($msg) {
                return [
                    'id' => $msg->id,
                    'name' => $msg->name,
                    'subject' => $msg->subject,
                    'status' => $msg->status,
                    'created_at' => $msg->created_at->toISOString(),
                    'initials' => substr($msg->name, 0, 1)
                ];
            });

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

    public function export()
    {
        $messages = ContactMessage::withCount('replies')->get();
        
        $filename = 'contact-messages-' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($messages) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Reference', 'Name', 'Email', 'Subject', 'Message', 'Status', 'Date', 'Replies']);

            foreach ($messages as $msg) {
                fputcsv($file, [
                    $msg->reference_number,
                    $msg->name,
                    $msg->email,
                    $msg->subject,
                    $msg->message,
                    $msg->status,
                    $msg->created_at->format('Y-m-d H:i'),
                    $msg->replies_count
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}