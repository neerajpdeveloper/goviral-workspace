<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class SendInternalMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $mailData;

    public function __construct($mailData)
    {
        $this->mailData = $mailData;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->mailData['subject'] ?? 'Internal Mail',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.internal_mail', // Yahan blade template view pass kiya gaya hai
            with: [
                'mailData' => $this->mailData,
            ],
        );
    }

    public function attachments(): array
{
    $attachments = [];

    if (!empty($this->mailData['attachments'])) {
        foreach ($this->mailData['attachments'] as $file) {
            // 1. Agar direct UploadedFile object hai (sync bhejte waqt)
            if (is_object($file)) {
                $attachments[] = Attachment::fromPath($file->getRealPath())
                    ->as($file->getClientOriginalName());
            } 
            // 2. Agar S3 ka path ya array format hai (queue me bhejte waqt)
            elseif (is_array($file) && isset($file['path'])) {
                if (Storage::disk('s3')->exists($file['path'])) {
                    $fileContent = Storage::disk('s3')->get($file['path']);
                    $attachments[] = Attachment::fromData(fn () => $fileContent, $file['name'] ?? 'attachment');
                }
            }
            // 3. Agar sirf string path hai
            elseif (is_string($file) && file_exists($file)) {
                $attachments[] = Attachment::fromPath($file);
            }
        }
    }

    return $attachments;
}
}