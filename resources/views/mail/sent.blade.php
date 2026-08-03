@extends('layouts.app')

@section('content')
<div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    
    <!-- Top Header -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 shadow-2xl flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-white tracking-tight">Internal Mailbox</h2>
            <p class="text-xs text-slate-400 mt-1">Track sent messages, attachments, and read receipts.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('mail.compose') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-semibold shadow-lg shadow-indigo-600/20 transition">
                + Compose Mail
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <!-- Sidebar Navigation -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4 space-y-2 h-fit">
            <a href="{{ route('mail.inbox') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold text-slate-400 hover:bg-slate-800 hover:text-white transition">
                <span>📥 Inbox</span>
            </a>
            <a href="{{ route('mail.sent') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold bg-indigo-600 text-white shadow-lg shadow-indigo-600/20">
                <span>📤 Sent Mail</span>
            </a>
        </div>

        <!-- Main Content Area -->
        <div class="md:col-span-3 bg-slate-900 border border-slate-800 rounded-2xl p-5 shadow-xl">
            <h3 class="text-sm font-bold text-white mb-4">Sent Messages</h3>

            <div class="space-y-3">
                @forelse($messages as $msg)
                    <a href="{{ route('mail.show', $msg->id) }}" class="block p-4 rounded-xl border border-slate-800 bg-slate-950/40 hover:border-indigo-500 transition">
                        <div class="flex justify-between items-center text-xs mb-1.5">
                            <span class="text-slate-300 font-medium">To: {{ $msg->receiver->name ?? 'Unknown' }}</span>
                            <span class="text-slate-500 text-[11px]">{{ $msg->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="text-sm font-bold text-white mb-1">{{ $msg->subject }}</div>
                        <p class="text-xs text-slate-400 line-clamp-1 mb-2">{{ $msg->body }}</p>

                        <!-- Read Receipt & Attachments Status Footer -->
                        <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-slate-800/60 text-[11px]">
                            <div>
                                @if($msg->read_at)
                                    <span class="text-emerald-400 font-medium">✔ Read at: {{ \Carbon\Carbon::parse($msg->read_at)->format('d M, h:i A') }}</span>
                                @else
                                    <span class="text-amber-400 font-medium">⏳ Delivered (Unread)</span>
                                @endif
                            </div>
                            @if($msg->attachments->count() > 0)
                                <span class="text-indigo-400">📎 {{ $msg->attachments->count() }} File(s) attached</span>
                            @endif
                        </div>
                    </a>
                @empty
                    <div class="text-center py-12">
                        <p class="text-slate-500 text-xs">No sent messages found.</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $messages->links() }}
            </div>
        </div>
    </div>
</div>
@endsection