@extends('layouts.app')

@section('content')
<div class="py-6 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    
    <!-- Top Header Navigation -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 shadow-2xl flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-white tracking-tight">View Message</h2>
            <p class="text-xs text-slate-400 mt-1">Detailed view of the communication and attachments.</p>
        </div>
        <a href="{{ route('mail.inbox') }}" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-xl text-xs font-semibold transition">
            ← Back to Inbox
        </a>
    </div>

    <!-- Message Details Card -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl space-y-5">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center border-b border-slate-800 pb-4 gap-2">
            <div>
                <h3 class="text-lg font-bold text-white">{{ $message->subject }}</h3>
                <p class="text-xs text-slate-400 mt-1">
                    From: <span class="text-white font-medium">{{ $message->sender->name ?? 'Unknown' }}</span> | 
                    To: <span class="text-white font-medium">{{ $message->receiver->name ?? 'Unknown' }}</span>
                </p>
            </div>
            <span class="text-xs text-slate-500">{{ $message->created_at->format('d M Y, h:i A') }}</span>
        </div>

        <!-- Read Receipt Status for Sender -->
        @if(auth()->id() == $message->sender_id)
            <div class="text-xs bg-slate-950 p-3 rounded-xl border border-slate-800 text-slate-400">
                @if($message->read_at)
                    <span class="text-emerald-400 font-semibold">✔ Read:</span> {{ \Carbon\Carbon::parse($message->read_at)->format('d M Y, h:i A') }}
                @else
                    <span class="text-amber-400 font-semibold">⏳ Status:</span> Delivered (Unread by recipient yet)
                @endif
            </div>
        @endif

        <!-- Message Body -->
        <div class="text-sm text-slate-300 leading-relaxed py-2">
            {!! $message->body !!}
        </div>

        <!-- Attached Documents (AWS S3) -->
        @if($message->attachments->count() > 0)
            <div class="border-t border-slate-800 pt-4 mt-4">
                <h4 class="text-xs font-semibold text-slate-400 mb-2">Attached Documents (S3 Storage):</h4>
                <div class="flex flex-wrap gap-2">
                    @foreach($message->attachments as $att)
                        <a href="{{ $att->file_path }}" target="_blank" class="flex items-center gap-2 px-3.5 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-xs text-indigo-400 hover:border-indigo-500 transition">
                            <span>📄 {{ $att->file_name }}</span>
                            <span class="text-slate-500">({{ $att->file_size }})</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection