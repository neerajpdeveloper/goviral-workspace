@extends('layouts.app')

@section('content')
<div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    
    <!-- Top Header & Action Bar -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 shadow-2xl flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-indigo-500/20 flex items-center justify-center border border-indigo-500/30">
                    <span class="text-indigo-400 font-bold text-sm">✉</span>
                </div>
                <h2 class="text-xl font-bold text-white tracking-tight">Internal & External Mail Center</h2>
            </div>
            <p class="text-xs text-slate-400 mt-1.5">Manage secure ERP tracked communications, attachments, and real SMTP delivery.</p>
        </div>
        <div>
            <!-- Button to open Modal Popup -->
            <button onclick="openComposeModal()" type="button" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-semibold shadow-lg shadow-indigo-600/20 transition flex items-center gap-2">
                <span>+ Compose New Mail</span>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <!-- Sidebar Navigation -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4 space-y-2 h-fit shadow-xl">
            <a href="{{ route('mail.inbox') }}" class="flex items-center justify-between px-3.5 py-3 rounded-xl text-xs font-semibold {{ request()->routeIs('mail.inbox') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-200' }} transition">
                <span class="flex items-center gap-2">📥 Inbox</span>
            </a>
            <a href="{{ route('mail.sent') }}" class="flex items-center justify-between px-3.5 py-3 rounded-xl text-xs font-semibold {{ request()->routeIs('mail.sent') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-200' }} transition">
                <span class="flex items-center gap-2">📤 Sent Mails</span>
            </a>
        </div>

        <!-- Main Messages List Container -->
        <div class="md:col-span-3 bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl space-y-4">
            <div class="border-b border-slate-800 pb-3 flex justify-between items-center">
                <h3 class="text-sm font-bold text-white uppercase tracking-wider">{{ request()->routeIs('mail.inbox') ? 'Received Messages' : 'Dispatched Sent Messages' }}</h3>
                <span class="text-xs text-slate-500 font-medium">{{ isset($messages) ? $messages->total() : 0 }} Total</span>
            </div>

            <div class="space-y-3">
                @forelse($messages as $msg)
                    <a href="{{ route('mail.show', $msg->id) }}" class="block p-4 rounded-xl border {{ !$msg->read_at && request()->routeIs('mail.inbox') ? 'border-indigo-500/40 bg-indigo-500/5 text-white' : 'border-slate-800 bg-slate-950/40 text-slate-300' }} hover:border-indigo-500 transition shadow-sm">
                        <div class="flex justify-between items-center text-xs mb-1.5">
                            <span class="font-medium text-slate-300">
                                {{ request()->routeIs('mail.inbox') ? 'From: ' . ($msg->sender->name ?? 'Unknown') : 'To: ' . ($msg->receiver->name ?? 'Unknown') }}
                            </span>
                            <span class="text-slate-500 text-[11px]">{{ $msg->created_at->format('d M Y, h:i A') }}</span>
                        </div>
                        
                        <div class="text-sm font-bold text-white mb-1">{{ $msg->subject }}</div>
                        <p class="text-xs text-slate-400 line-clamp-1">{!! strip_tags($msg->body) !!}</p>

                        <div class="flex items-center justify-between mt-3 pt-2.5 border-t border-slate-800/60 text-[11px]">
                            <div>
                                @if(request()->routeIs('mail.sent'))
                                    @if($msg->read_at)
                                        <span class="text-emerald-400 font-medium">✔ Read on {{ \Carbon\Carbon::parse($msg->read_at)->format('d M, h:i A') }}</span>
                                    @else
                                        <span class="text-amber-400 font-medium">⏳ Delivered (Unread yet)</span>
                                    @endif
                                @else
                                    <span class="text-slate-500">Internal ERP & SMTP Verified</span>
                                @endif
                            </div>

                            @if($msg->attachments->count() > 0)
                                <span class="text-indigo-400 font-medium">📎 {{ $msg->attachments->count() }} Attachment(s)</span>
                            @endif
                        </div>
                    </a>
                @empty
                    <div class="text-center py-12 bg-slate-950/20 rounded-xl border border-slate-800/50">
                        <p class="text-slate-500 text-xs">No communications found.</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination Links -->
            <div class="pt-4">
                {{ $messages->links() }}
            </div>
        </div>
    </div>

    <!-- Modal Popup for Compose Mail (Vanilla JS Powered) -->
    <div id="composeModal" 
         style="display: none;" 
         class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4">
        
        <div class="w-full max-w-2xl bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl overflow-hidden flex flex-col">
            
            <!-- Modal Header -->
            <div class="bg-slate-800/80 px-6 py-4 flex justify-between items-center border-b border-slate-700/80">
                <h3 class="text-sm font-bold text-white tracking-wide flex items-center gap-2">
                    <span>✏️</span> New Compose Message
                </h3>
                <button onclick="closeComposeModal()" type="button" class="text-slate-400 hover:text-white text-sm font-bold px-2 py-1 rounded-lg hover:bg-slate-700 transition">✕</button>
            </div>

            <!-- Modal Form -->
            <form action="{{ route('mail.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col" onsubmit="prepareFormSubmit()">
                @csrf
                
                <!-- Container for Hidden Receiver IDs -->
                <div id="hiddenReceiversContainer"></div>

                <div class="p-6 space-y-4 max-h-[75vh] overflow-y-auto">
                    
                    <!-- Searchable Multiple Recipients Box -->
                    <div class="space-y-1.5 relative">
                        <label class="block text-xs text-slate-400 font-medium">To Recipients:</label>
                        <div class="w-full bg-slate-950 border border-slate-700 rounded-xl p-2.5 flex flex-wrap items-center gap-1.5 focus-within:border-indigo-500">
                            
                            <!-- Selected Tags Container -->
                            <div id="selectedTagsContainer" class="flex flex-wrap items-center gap-1.5"></div>

                            <!-- Search Input -->
                            <input type="text" 
                                   id="userSearchInput" 
                                   onkeyup="filterUsers(this.value)" 
                                   placeholder="Type name or email to search users..." 
                                   class="bg-transparent border-0 text-white text-xs focus:ring-0 p-1 flex-1 placeholder-slate-600 min-w-[180px]" autocomplete="off">
                        </div>

                        <!-- Dropdown Search Results -->
                        <div id="userDropdownResults" 
                             class="absolute left-0 right-0 top-full mt-1 bg-slate-950 border border-slate-700 rounded-xl shadow-2xl z-50 max-h-40 overflow-y-auto hidden">
                        </div>
                    </div>

                    <!-- Subject Field -->
                    <div>
                        <label class="block text-xs text-slate-400 font-medium mb-1">Subject:</label>
                        <input type="text" name="subject" placeholder="Enter message subject..." class="w-full bg-slate-950 border border-slate-700 text-white text-xs rounded-xl p-3 placeholder-slate-600 focus:border-indigo-500 focus:ring-0" required>
                    </div>

                    <!-- Quill Rich Text Editor Container -->
                    <div>
                        <label class="block text-xs text-slate-400 font-medium mb-1">Message Body:</label>
                        <div class="bg-slate-950 border border-slate-700 rounded-xl overflow-hidden">
                            <div id="modal-editor" style="height: 160px; color: white; border: none; font-size: 13px;"></div>
                        </div>
                        <input type="hidden" name="body" id="quillBodyContent">
                    </div>

                    <!-- Attachments Field -->
                    <div>
                        <label class="block text-xs text-slate-400 font-medium mb-1">Attachments:</label>
                        <label class="cursor-pointer px-4 py-3 bg-slate-950 border border-slate-700 hover:border-indigo-500 text-slate-300 rounded-xl transition flex items-center justify-center gap-2 text-xs">
                            <span>📎 Click here to attach files (Multiple allowed)</span>
                            <input type="file" name="attachments[]" multiple class="hidden">
                        </label>
                    </div>

                </div>

                <!-- Modal Footer Buttons -->
                <div class="bg-slate-950 px-6 py-4 border-t border-slate-800 flex items-center justify-end gap-3">
                    <button onclick="closeComposeModal()" type="button" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-xl text-xs font-semibold transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-6 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-semibold shadow-lg shadow-indigo-600/20 transition">
                        Send Mail
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- 100% STABLE QUILL.JS CDN & SCRIPT SECTION      -->
<!-- ============================================== -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

<script>
    // Safe initialization block
    let modalQuill;
    const allUsersList = @json($users ?? []);
    let selectedUsersList = [];

    document.addEventListener("DOMContentLoaded", function() {
        // Init Editor cleanly
        if(document.getElementById('modal-editor')) {
            modalQuill = new Quill('#modal-editor', {
                theme: 'snow',
                placeholder: 'Type your message details here...',
                modules: {
                    toolbar: [
                        ['bold', 'italic', 'underline', 'strike'],
                        ['blockquote', 'code-block'],
                        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                        [{ 'color': [] }, { 'background': [] }],
                        ['clean']
                    ]
                }
            });
        }
    });

    function openComposeModal() {
        document.getElementById('composeModal').style.display = 'flex';
    }

    function closeComposeModal() {
        document.getElementById('composeModal').style.display = 'none';
    }

    function filterUsers(query) {
        const dropdown = document.getElementById('userDropdownResults');
        if (!query.trim()) {
            dropdown.classList.add('hidden');
            dropdown.innerHTML = '';
            return;
        }

        const filtered = allUsersList.filter(u => 
            (u.name.toLowerCase().includes(query.toLowerCase()) || 
             u.email.toLowerCase().includes(query.toLowerCase())) &&
            !selectedUsersList.some(sel => sel.id === u.id)
        );

        if (filtered.length === 0) {
            dropdown.classList.add('hidden');
            dropdown.innerHTML = '';
            return;
        }

        let html = '';
        filtered.forEach(user => {
            html += `<div onclick="addUser(${user.id})" class="px-4 py-2.5 text-xs text-slate-300 hover:bg-indigo-600 hover:text-white cursor-pointer flex justify-between items-center transition">
                <span class="font-medium">${user.name}</span>
                <span class="text-slate-500 text-[11px]">${user.email}</span>
            </div>`;
        });

        dropdown.innerHTML = html;
        dropdown.classList.remove('hidden');
    }

    function addUser(userId) {
        const user = allUsersList.find(u => u.id === userId);
        if (user && !selectedUsersList.some(u => u.id === userId)) {
            selectedUsersList.push(user);
            renderSelectedTags();
        }
        document.getElementById('userSearchInput').value = '';
        document.getElementById('userDropdownResults').classList.add('hidden');
    }

    function removeUser(userId) {
        selectedUsersList = selectedUsersList.filter(u => u.id !== userId);
        renderSelectedTags();
    }

    function renderSelectedTags() {
        const container = document.getElementById('selectedTagsContainer');
        let html = '';
        selectedUsersList.forEach(user => {
            html += `<span class="inline-flex items-center gap-1.5 bg-indigo-600/20 border border-indigo-500/40 text-indigo-300 px-2.5 py-1 rounded-lg text-xs font-medium">
                <span>${user.name}</span>
                <button type="button" onclick="removeUser(${user.id})" class="hover:text-white text-indigo-400 font-bold">×</button>
            </span>`;
        });
        container.innerHTML = html;
    }

    function prepareFormSubmit() {
        if (modalQuill) {
            document.getElementById('quillBodyContent').value = modalQuill.root.innerHTML;
        }

        const hiddenContainer = document.getElementById('hiddenReceiversContainer');
        hiddenContainer.innerHTML = '';
        selectedUsersList.forEach(user => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'receiver_ids[]';
            input.value = user.id;
            hiddenContainer.appendChild(input);
        });
    }
</script>
@endsection