@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto space-y-4">
    
    <!-- Main WhatsApp Web Workspace Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-3 items-start">
        
        <!-- LEFT: WhatsApp Chats List -->
        <div class="bg-[#111b21] border border-[#222d34] rounded-xl p-2.5 shadow-xl flex flex-col h-[580px]">
            <div class="border-b border-[#222d34] pb-2 mb-2 px-1 flex justify-between items-center">
                <h3 class="text-xs font-bold text-[#e9edef] uppercase tracking-wider">Chats</h3>
            </div>
            <div class="flex-1 overflow-y-auto space-y-1 pr-1 custom-scrollbar" id="contacts-list">
                <div class="text-center py-10 text-[#8696a0] text-xs">Loading chats...</div>
            </div>
        </div>

        <!-- RIGHT: WhatsApp Active Chat Window -->
        <div class="lg:col-span-3 bg-[#111b21] border border-[#222d34] rounded-xl shadow-xl flex flex-col h-[580px] overflow-hidden">
            
            <!-- Chat Header -->
            <div class="px-4 py-3 bg-[#202c33] border-b border-[#222d34] flex items-center justify-between shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-[#00a884]/20 border border-[#00a884]/30 flex items-center justify-center text-[#00a884] font-bold text-xs" id="chat-user-initial">
                        <i class="fa fa-user"></i>
                    </div>
                    <div>
                        <h4 class="text-[#e9edef] text-xs font-bold" id="active-chat-name">Select a chat</h4>
                        <span class="text-[10px] text-[#8696a0]" id="chat-user-status">online</span>
                    </div>
                </div>
            </div>

            <!-- Messages Stream Area -->
            <div class="flex-1 p-5 overflow-y-auto space-y-3 custom-scrollbar flex flex-col relative" id="chat-messages-container" style="background-color: #0b141a; background-image: url('https://user-images.githubusercontent.com/15075759/28719144-86dc0f70-73b1-11e7-911d-60d70fcded21.png'); background-repeat: repeat; background-blend-mode: overlay;">
                <div class="m-auto text-center text-[#8696a0] text-xs bg-[#202c33]/80 backdrop-blur-sm px-4 py-2 rounded-xl border border-[#222d34] shadow-md">
                    <p>🔒 Messages are end-to-end encrypted.</p>
                </div>
            </div>

            <!-- Image/File Live Preview Area before sending -->
            <div id="file-name-display" class="hidden px-4 py-2.5 bg-[#202c33] border-t border-[#222d34] flex items-center justify-between shrink-0">
                <div class="flex items-center gap-3">
                    <img id="image-preview-thumb" src="" class="w-10 h-10 object-cover rounded-lg border border-[#374248] hidden" />
                    <span id="file-label-text" class="text-xs text-[#00a884] font-medium truncate">Attached File</span>
                </div>
                <button type="button" onclick="removeAttachment()" class="text-[#8696a0] hover:text-red-400 text-xs font-bold px-2">✕ Remove</button>
            </div>

            <!-- Message Input & Form -->
            <form id="chat-form" class="px-3 py-2.5 bg-[#202c33] border-t border-[#222d34] hidden flex items-center gap-2.5 shrink-0" enctype="multipart/form-data">
                <input type="hidden" id="receiver_id" name="receiver_id">
                
                <!-- Attachment Button -->
                <label class="p-2 text-[#8696a0] hover:text-[#e9edef] cursor-pointer transition shrink-0 rounded-lg hover:bg-[#2a3942]" title="Attach image or file">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                    <input type="file" id="attachment-file" name="attachments[]" class="hidden" accept="image/*,.pdf,.doc,.docx">
                </label>

                <!-- Text Input -->
                <input type="text" id="message-body" name="body" class="flex-1 bg-[#2a3942] border-0 rounded-lg px-3.5 py-2 text-xs text-[#e9edef] placeholder-[#8696a0] focus:outline-none" placeholder="Type a message">

                <!-- Send Button -->
                <button type="submit" class="bg-[#00a884] hover:bg-[#008f72] text-[#111b21] px-4 py-2 rounded-lg text-xs font-bold transition shrink-0 flex items-center gap-1 shadow-sm">
                    <span>Send ➤</span>
                </button>
            </form>

        </div>

    </div>
</div>

<!-- jQuery AJAX Functionality Script -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    let currentReceiverId = null;

    function loadConversations() {
        $.get('{{ route("chat.conversations") }}', function(response) {
            let html = '';
            if(response.status) {
                response.conversations.forEach(user => {
                    let activeClass = currentReceiverId == user.id ? 'bg-[#2a3942]' : 'hover:bg-[#202c33]/50';
                    html += `
                        <div onclick="selectUser(${user.id}, '${user.name}')" class="p-2.5 rounded-lg ${activeClass} cursor-pointer transition flex items-center gap-2.5 border-b border-[#222d34]/30">
                            <div class="w-8 h-8 rounded-full bg-[#2a3942] flex items-center justify-center text-[#00a884] font-bold text-xs shrink-0">
                                ${user.name.charAt(0).toUpperCase()}
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex justify-between items-center text-xs mb-0.5">
                                    <span class="font-bold text-[#e9edef] truncate">${user.name}</span>
                                </div>
                                <p class="text-[11px] text-[#8696a0] truncate">${user.last_message ?? 'Tap to chat'}</p>
                            </div>
                            ${user.unread_count > 0 ? '<span class="px-1.5 py-0.5 bg-[#00a884] text-[#111b21] text-[10px] font-bold rounded-full">'+user.unread_count+'</span>' : ''}
                        </div>
                    `;
                });
                $('#contacts-list').html(html);
            }
        });
    }

    function selectUser(userId, userName) {
        currentReceiverId = userId;
        $('#receiver_id').val(userId);
        $('#active-chat-name').text(userName);
        $('#chat-user-initial').text(userName.charAt(0).toUpperCase());
        $('#chat-user-status').text('online');
        $('#chat-form').removeClass('hidden');

        loadMessages(userId);
        loadConversations();
    }

    function loadMessages(userId) {
        $.get(`/chat/messages/${userId}`, function(response) {
            let html = '';
            if(response.status) {
                if(response.messages.length === 0) {
                    html = `<div class="m-auto text-center text-[#8696a0] text-xs bg-[#202c33]/80 px-4 py-2 rounded-xl shadow-md">No messages yet. Say hello! 👋</div>`;
                } else {
                    response.messages.forEach(msg => {
                        let isOutgoing = msg.sender_id == {{ Auth::id() }};
                        let bubbleStyle = isOutgoing ? 'ml-auto bg-[#005c4b] text-[#e9edef] rounded-tr-none' : 'mr-auto bg-[#202c33] text-[#e9edef] rounded-tl-none border border-[#222d34]';
                        
                        let attachmentsHtml = '';
                        if(msg.attachments && msg.attachments.length > 0) {
                            msg.attachments.forEach(att => {
                                let ext = att.file_path.split('.').pop().toLowerCase();
                                let isImage = ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext);

                                if(isImage) {
                                    attachmentsHtml += `
                                        <div class="mb-2">
                                            <a href="${att.file_path}" target="_blank">
                                                <img src="${att.file_path}" class="rounded-lg max-h-52 w-full object-cover hover:opacity-95 transition cursor-pointer border border-white/10" />
                                            </a>
                                        </div>
                                    `;
                                } else {
                                    attachmentsHtml += `
                                        <div class="mb-2 p-2 bg-[#111b21]/40 rounded-lg border border-white/10">
                                            <a href="${att.file_path}" target="_blank" class="text-[11px] text-[#53bdeb] hover:underline flex items-center gap-1.5 font-medium">
                                                📄 ${att.file_name}
                                            </a>
                                        </div>
                                    `;
                                }
                            });
                        }

                        let timeString = new Date(msg.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                        let tickColor = (msg.read_at != null) ? 'text-[#53bdeb]' : 'text-[#8696a0]';

                        html += `
                            <div class="max-w-[70%] p-2 rounded-lg text-xs shadow-md relative ${bubbleStyle}">
                                ${attachmentsHtml}
                                <div class="break-words px-1 pb-1">${msg.body ?? ''}</div>
                                <div class="text-[9px] text-[#8696a0] text-right mt-1 px-1 flex items-center justify-end gap-1">
                                    <span>${timeString}</span>
                                    ${isOutgoing ? `<span class="${tickColor} font-bold">✓✓</span>` : ''}
                                </div>
                            </div>
                        `;
                    });
                }
                $('#chat-messages-container').html(html);
                scrollToBottom();
            }
        });
    }

    $('#chat-form').on('submit', function(e) {
        e.preventDefault();
        let formData = new FormData(this);

        $.ajax({
            url: '{{ route("chat.send") }}',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if(response.status) {
                    $('#message-body').val('');
                    removeAttachment();
                    loadMessages(currentReceiverId);
                    loadConversations();
                }
            }
        });
    });

    $('#attachment-file').on('change', function() {
        let file = this.files[0];
        if(file) {
            $('#file-label-text').text(file.name);
            
            // Agar file image hai toh thumbnail preview dikhayein
            if(file.type.startsWith('image/')) {
                let reader = new FileReader();
                reader.onload = function(e) {
                    $('#image-preview-thumb').attr('src', e.target.result).removeClass('hidden');
                }
                reader.readAsDataURL(file);
            } else {
                $('#image-preview-thumb').addClass('hidden');
            }
            $('#file-name-display').removeClass('hidden');
        }
    });

    function removeAttachment() {
        $('#attachment-file').val('');
        $('#image-preview-thumb').addClass('hidden').attr('src', '');
        $('#file-name-display').addClass('hidden');
        $('#file-label-text').text('');
    }

    function scrollToBottom() {
        let container = $('#chat-messages-container');
        container.scrollTop(container[0].scrollHeight);
    }

    $(document).ready(function() {
        loadConversations();
        setInterval(loadConversations, 8000);
    });
</script>
@endsection