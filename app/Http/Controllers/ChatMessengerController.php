<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\MessageAttachment;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ChatMessengerController extends Controller
{
    // 1. Chat Contact List (Left Sidebar - Conversations)
    public function getChatConversations(Request $request)
    {
        $userId = Auth::id();

        $contacts = User::where('id', '!=', $userId)
            ->get()
            ->map(function ($contact) use ($userId) {
                // Dono ke beech ka aakhri chat message nikalna ('type' = 'chat')
                $lastMessage = Message::where('type', 'chat')
                    ->where(function ($q) use ($userId, $contact) {
                        $q->where('sender_id', $userId)->where('receiver_id', $contact->id);
                    })
                    ->orWhere(function ($q) use ($userId, $contact) {
                        $q->where('sender_id', $contact->id)->where('receiver_id', $userId);
                    })
                    ->latest()
                    ->first();

                // Unread chat messages ka count
                $unreadCount = Message::where('type', 'chat')
                    ->where('sender_id', $contact->id)
                    ->where('receiver_id', $userId)
                    ->whereNull('read_at')
                    ->count();

                $contact->last_message = $lastMessage ? ($lastMessage->body ?? '[Attachment]') : null;
                $contact->last_message_time = $lastMessage ? $lastMessage->created_at : null;
                $contact->unread_count = $unreadCount;

                return $contact;
            })
            ->sortByDesc('last_message_time')
            ->values();

        return response()->json([
            'status' => true,
            'conversations' => $contacts
        ]);
    }

    // 2. Specific User ke sath Chat Messages Fetch Karna (Chat Window + Attachments)
    public function getChatMessages(Request $request, $receiverId)
    {
        $userId = Auth::id();

        $messages = Message::where('type', 'chat')
            ->where(function ($q) use ($userId, $receiverId) {
                $q->where('sender_id', $userId)->where('receiver_id', $receiverId);
            })
            ->orWhere(function ($q) use ($userId, $receiverId) {
                $q->where('sender_id', $receiverId)->where('receiver_id', $userId);
            })
            ->whereNull('deleted_at')
            ->with('attachments') // Message ke sath attachments bhi load honge
            ->orderBy('created_at', 'asc')
            ->get();

        // Jaise hi chat open ho, unread messages ko 'Read' mark kar dena
        Message::where('type', 'chat')
            ->where('sender_id', $receiverId)
            ->where('receiver_id', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json([
            'status' => true,
            'messages' => $messages
        ]);
    }

    // 3. Naya Chat Message Send Karna (Editor Text + AWS S3 File Attachments)
    public function sendChatMessage(Request $request)
    {
        $request->validate([
            'receiver_id'   => 'required|exists:users,id',
            'body'          => 'nullable|string', // Rich text editor ka HTML content
            'attachments.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx|max:10240',
        ]);

        // ERP Database me chat message record save karein
        $message = Message::create([
            'type'        => 'chat',
            'sender_id'   => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'subject' => 'Chat Message',
            'body'        => $request->body,
        ]);

if ($request->hasFile('attachments')) {
    foreach ($request->file('attachments') as $file) {
        $fileName = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
        
        // S3 par chat_attachments folder me file store karein
        $filePath = $file->storeAs('chat_attachments', $fileName, 's3');

        // S3 disk se official full public URL generate karein
        $fullUrl = Storage::disk('s3')->url($filePath);

        MessageAttachment::create([
            'message_id' => $message->id,
            'file_name'  => $file->getClientOriginalName(),
            'file_path'  => $fullUrl, // Database me ab direct S3 ka full URL save hoga
            'file_size'  => round($file->getSize() / 1024, 2) . ' KB',
        ]);
    }
}

        // Relational data ke sath message return karein taaki frontend par turant dikh sake
        $message->load('attachments');

        return response()->json([
            'status' => true,
            'message' => 'Chat message sent successfully',
            'data' => $message
        ]);
    }
}