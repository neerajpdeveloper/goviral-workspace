<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\MessageAttachment;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendInternalMail;

class MailController extends Controller
{
    // Inbox Messages
    public function inbox()
    {
        $messages = Message::where('receiver_id', Auth::id())
                            ->where('type', 'mail')
                           ->with('sender', 'attachments')
                           ->orderBy('created_at', 'desc')
                           ->paginate(10);

        $users = User::where('id', '!=', Auth::id())->get();

        return view('mail.inbox', compact('messages', 'users'));
    }

    // Sent Messages
    public function sent()
    {
        $messages = Message::where('sender_id', Auth::id())
                            ->where('type', 'mail')
                           ->with('receiver', 'attachments')
                           ->orderBy('created_at', 'desc')
                           ->paginate(10);

        $users = User::where('id', '!=', Auth::id())->get();

        return view('mail.inbox', compact('messages', 'users'));
    }

    // Store / Send Mail: ERP Record + AWS S3 + Real SMTP Email Dispatch
    public function store(Request $request)
    {
        $request->validate([
            'receiver_ids'   => 'required|array',
            'receiver_ids.*' => 'exists:users,id',
            'subject'        => 'required|string|max:255',
            'body'           => 'required|string',
            'attachments.*'  => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx|max:10240',
        ]);

        foreach ($request->receiver_ids as $receiverId) {
            $receiver = User::find($receiverId);

            // Step 1: ERP Database mein record save karein (Internal Tracking)
            $message = Message::create([
                'type' => 'mail',
                'sender_id'   => Auth::id(),
                'receiver_id' => $receiverId,
                'subject'     => $request->subject,
                'body'        => $request->body,
            ]);

            $attachmentsArray = [];

if ($request->hasFile('attachments')) {
    $attachmentsArray = [];

    foreach ($request->file('attachments') as $file) {
        $fileName = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
        
        // S3 par file store karein aur automatic public read permissions ke liye optional config de sakte hain
        $filePath = $file->storeAs('mail_attachments', $fileName, 's3');

        // S3 disk se official full public URL generate karein
        $fullUrl = Storage::disk('s3')->url($filePath);

        MessageAttachment::create([
            'message_id' => $message->id,
            'file_name'  => $file->getClientOriginalName(),
            'file_path'  => $fullUrl, // Yahan direct S3 ka full URL save hoga
            'file_size'  => round($file->getSize() / 1024, 2) . ' KB',
        ]);

        // Mailable ya email ke liye array me store karein
        $attachmentsArray[] = [
            'path' => $filePath,
            'name' => $file->getClientOriginalName(),
        ];
    }
}

            // Step 3: Receiver ke Real Email (Gmail SMTP) par mail dispatch karein
            if ($receiver && $receiver->email) {
                try {
                    Mail::to($receiver->email)->queue(new SendInternalMail([
                        'subject'     => $request->subject,
                        'body'        => $request->body,
                        'attachments' => $attachmentsArray
                    ]));
                } catch (\Exception $e) {
                    // Agar mail dispatch mein error aaye toh ERP record safe rahega
                }
            }
        }

        return redirect()->back()->with('success', 'Mail sent successfully to real email and recorded in ERP!');
    }

    // View Single Mail & Read Receipt Update
    public function show($id)
    {
        $message = Message::where('id', $id)
                          ->where(function($query) {
                              $query->where('receiver_id', Auth::id())
                                    ->orWhere('sender_id', Auth::id());
                          })->with('sender', 'receiver', 'attachments')->firstOrFail();

        // Agar receiver mail open kar raha hai, toh read_at timestamp update karein
        if ($message->receiver_id == Auth::id() && !$message->read_at) {
            $message->update(['read_at' => now()]);
        }

        return view('mail.show', compact('message'));
    }
}