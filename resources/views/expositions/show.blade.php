@extends('layouts.app')

@section('title', $exposition->title)

@section('head')
    <link rel="stylesheet" href="{{ asset('css/exposition.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ai-chat.css') }}">
@endsection

@section('content')
<div class="exposition-container">
    <h1>{{ $exposition->title }}</h1>

    @if ($exposition->year)
        <p class="year">{{ $exposition->year }}</p>
    @endif

    <img src="{{ asset($exposition->image) }}" alt="{{ $exposition->title }}">

    <div class="description">
        <p>{{ $exposition->description }}</p>
    </div>

    <div class="back-button">
        <a href="{{ url()->previous() }}">Terug</a>
    </div>
</div>
    
    <!-- AI-Gids chatbox -->
    <div id="ai-chat" class="ai-chat" aria-live="polite" aria-label="AI-Gids chatvenster">
        <div class="ai-chat__header">
            <span>AI‑Gids</span>
            <button type="button" id="ai-chat-toggle" class="ai-chat__toggle" aria-label="Minimaliseer chat">—</button>
        </div>
        <div id="ai-chat-body" class="ai-chat__body">
            <div class="ai-message ai-message--bot">Stel je vraag over "{{ $exposition->title }}".</div>
        </div>
        <form id="ai-chat-form" class="ai-chat__form" autocomplete="off">
            <input type="hidden" id="ai-exposition-id" value="{{ $exposition->id }}">
            <input id="ai-input" type="text" class="ai-chat__input" placeholder="Je vraag..." required maxlength="1000">
            <button type="submit" class="ai-chat__send">Stuur</button>
        </form>
    </div>

    <script>
    (function() {
        const chatBody = document.getElementById('ai-chat-body');
        const form = document.getElementById('ai-chat-form');
        const input = document.getElementById('ai-input');
        const expoId = document.getElementById('ai-exposition-id').value;
        const toggleBtn = document.getElementById('ai-chat-toggle');
        const chat = document.getElementById('ai-chat');

        function appendMessage(text, sender) {
            const el = document.createElement('div');
            el.className = 'ai-message ' + (sender === 'user' ? 'ai-message--user' : 'ai-message--bot');
            el.textContent = text;
            chatBody.appendChild(el);
            chatBody.scrollTop = chatBody.scrollHeight;
        }

        toggleBtn.addEventListener('click', function() {
            chat.classList.toggle('ai-chat--min');
        });

        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            const q = input.value.trim();
            if (!q) return;
            appendMessage(q, 'user');
            input.value = '';

            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            try {
                const res = await fetch('{{ url('/ai/ask') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ exposition_id: expoId, question: q })
                });
                const data = await res.json();
                if (!res.ok || data.error) {
                    appendMessage('Sorry, de AI‑gids is even niet beschikbaar.', 'bot');
                } else {
                    appendMessage(data.answer, 'bot');
                }
            } catch (err) {
                appendMessage('Er ging iets mis met het verzenden van je vraag.', 'bot');
            }
        });
    })();
    </script>
@endsection
