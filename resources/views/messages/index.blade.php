@extends(Auth::user()->role == 2 ? 'photographer' : 'page')

@push('styles')
<link href="{{ asset('css/messenger.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container">
    <div class="chat-container">
        <!-- Sidebar -->
        <div class="chat-sidebar">
            <div class="chat-sidebar-header">
                Tin nhắn
            </div>
            @forelse($conversations as $conv)
            @php
            $otherParty = Auth::user()->role == 2 ? $conv->customer->name : $conv->photographer->user->name;
            @endphp
            <div class="conversation-item" data-id="{{ $conv->id }}" data-title="{{ $otherParty }} - {{ $conv->booking->title }}">
                <div class="conversation-name">{{ $otherParty }}</div>
                <div class="conversation-booking">{{ $conv->booking->title }}</div>
            </div>
            @empty
            <div style="padding: 20px; text-align: center; color: #999;">Không có cuộc trò chuyện nào.</div>
            @endforelse
        </div>

        <!-- Main Chat Area -->
        <div class="chat-main" id="chat-main" style="display: none;">
            <div class="chat-header" id="chat-header-title">
                Đang tải...
            </div>
            <div class="chat-messages" id="chat-messages">
                <!-- Messages will be loaded here -->
            </div>
            <div class="chat-input">
                <input type="text" id="message-input" placeholder="Nhập tin nhắn..." onkeypress="handleEnter(event)">
                <button onclick="sendMessage()"><i class="fa-solid fa-paper-plane"></i> Gửi</button>
            </div>
        </div>

        <div class="chat-main" id="chat-empty">
            <div class="empty-chat">
                Chọn một cuộc trò chuyện để bắt đầu
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let currentConversationId = null;
    let pollInterval = null;

    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.conversation-item').forEach(item => {
            item.addEventListener('click', function() {
                loadConversation(this.dataset.id, this.dataset.title);
            });
        });
    });

    function loadConversation(id, title) {
        currentConversationId = id;
        document.getElementById('chat-empty').style.display = 'none';
        document.getElementById('chat-main').style.display = 'flex';
        document.getElementById('chat-header-title').innerText = title;

        // Highlight active conversation
        document.querySelectorAll('.conversation-item').forEach(el => el.classList.remove('active'));
        document.querySelector(`.conversation-item[data-id="${id}"]`).classList.add('active');

        fetchMessages();

        // Setup polling
        if (pollInterval) clearInterval(pollInterval);
        pollInterval = setInterval(fetchMessages, 5000);
    }

    function fetchMessages() {
        if (!currentConversationId) return;

        fetch(`/messages/${currentConversationId}`)
            .then(response => response.json())
            .then(data => {
                const messagesContainer = document.getElementById('chat-messages');
                messagesContainer.innerHTML = '';

                const authId = "{{ Auth::id() }}";
                data.messages.forEach(msg => {
                    const isSent = msg.sender_id == authId;
                    const msgDiv = document.createElement('div');
                    msgDiv.className = `message ${isSent ? 'sent' : ''}`;
                    msgDiv.innerHTML = `<div class="message-content">${escapeHtml(msg.message)}</div>`;
                    messagesContainer.appendChild(msgDiv);
                });

                messagesContainer.scrollTop = messagesContainer.scrollHeight;
            });
    }

    function sendMessage() {
        const input = document.getElementById('message-input');
        const text = input.value.trim();

        if (!text || !currentConversationId) return;

        input.value = '';

        fetch(`/messages/${currentConversationId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    message: text
                })
            })
            .then(response => response.json())
            .then(data => {
                fetchMessages();
            });
    }

    function handleEnter(e) {
        if (e.key === 'Enter') {
            sendMessage();
        }
    }

    function escapeHtml(unsafe) {
        return unsafe
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }
</script>
@endpush