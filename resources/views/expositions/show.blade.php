@extends('layouts.app')

@section('title', $exposition->title)

@section('head')
    <link rel="stylesheet" href="{{ asset('css/exposition.css') }}">
@endsection

@section('content')
    <div class="exposition-container">
        <h1>{{ $exposition->title }}</h1>

        @if ($exposition->year)
            <p class="year">{{ $exposition->year }}</p>
        @endif

        <img src="{{ asset($exposition->image) }}" alt="{{ $exposition->title }}">

        <div class="description">
            {{-- Oud veld (oude seeders) --}}
            @if(!empty($exposition->description))
                <p>{!! nl2br(e($exposition->description)) !!}</p>
            @endif

            {{-- Nieuwe velden --}}
            @if(!empty($exposition->summary))
                <h2>Samenvatting</h2>
                <p>{!! nl2br(e($exposition->summary)) !!}</p>
            @endif

            @if(!empty($exposition->content))
                <h2>Inhoud</h2>
                <p>{!! nl2br(e($exposition->content)) !!}</p>
            @endif
        </div>

        {{-- 📊 Resultaten / stats box --}}
        @if(isset($stats))
            <div class="results-card">
                <h3>📊 Laatste resultaten</h3>
                <div class="results-meta">
                    <span><strong>Totaal pogingen:</strong> {{ $stats['attempts'] }}</span>
                    <span><strong>Beste score:</strong> {{ $stats['best'] ?? 0 }}</span>
                    <span><strong>Gemiddelde:</strong> {{ $stats['avg'] ?? 0 }}</span>
                </div>

                @if(($recentScores ?? collect())->count())
                    <ul class="results-list">
                        @foreach($recentScores as $r)
                            <li>
                                <span class="u">{{ $r->user_name }}</span>
                                <span class="s">{{ $r->score }}</span>
                                <span class="t">{{ $r->created_at->diffForHumans() }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="results-empty">Nog geen resultaten. Wees de eerste!</p>
                @endif
            </div>
        @endif

        <div class="actions">
            <button
                type="button"
                id="openQuizBtn"
                class="btn-quiz"
                data-start="{{ route('quiz.start', $exposition->slug ?? $exposition->id) }}"
                data-submit="{{ route('quiz.submit', $exposition->slug ?? $exposition->id) }}"
            >Quiz starten</button>

            <div class="back-button">
                <a href="{{ url()->previous() }}">Terug</a>
            </div>
        </div>
    </div>

    @if(!empty($prev))
        <a href="{{ route('expositie.show', $prev->slug ?? $prev->id) }}"
           class="expo-nav prev" aria-label="Vorige expositie">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
    @endif

    @if(!empty($next))
        <a href="{{ route('expositie.show', $next->slug ?? $next->id) }}"
           class="expo-nav next" aria-label="Volgende expositie">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    @endif

    {{-- QUIZ MODAL --}}
    <div id="quizModal" class="modal hidden" aria-hidden="true">
        <div class="modal-backdrop" data-close-quiz></div>

        <div class="modal-center" role="dialog" aria-modal="true" aria-labelledby="quizTitle">
            <div class="modal-card">
                <div class="modal-header">
                    <h2 id="quizTitle">Quiz – {{ $exposition->title }}</h2>
                    <button type="button" class="modal-close" title="Sluiten" data-close-quiz>&times;</button>
                </div>

                <div id="quizModalBody" class="modal-body">
                    <div class="modal-loading">Laden…</div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const openBtn   = document.getElementById('openQuizBtn');
            const modal     = document.getElementById('quizModal');
            const modalBody = document.getElementById('quizModalBody');
            const csrf      = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            if (!openBtn || !modal || !modalBody) return;

            const startUrl  = openBtn.dataset.start;
            const submitUrl = openBtn.dataset.submit;

            function openModal() {
                modal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }
            function closeModal() {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }

            // Open + POST to start quiz
            openBtn.addEventListener('click', async () => {
                openModal();
                modalBody.innerHTML = '<div class="modal-loading">Laden…</div>';

                try {
                    const res = await fetch(startUrl, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'text/html' },
                        body: new URLSearchParams({ count: 10 })
                    });
                    modalBody.innerHTML = await res.text();
                } catch (e) {
                    modalBody.innerHTML = '<div class="modal-error">Kon de quiz niet laden. Probeer opnieuw.</div>';
                }
            });

            // Close modal (backdrop / X / Esc)
            modal.addEventListener('click', (e) => {
                if (e.target.matches('[data-close-quiz]')) closeModal();
            });
            document.addEventListener('keydown', (e) => {
                if (!modal.classList.contains('hidden') && e.key === 'Escape') closeModal();
            });

            // Submit inside modal
            modal.addEventListener('submit', async (e) => {
                const form = e.target;
                if (!form.matches('#quizForm')) return;
                e.preventDefault();

                modalBody.innerHTML = '<div class="modal-loading">Nakijken…</div>';
                try {
                    const res = await fetch(submitUrl, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'text/html' },
                        body: new FormData(form)
                    });
                    modalBody.innerHTML = await res.text();
                } catch (e) {
                    modalBody.innerHTML = '<div class="modal-error">Kon het resultaat niet tonen.</div>';
                }
            });
        });
    </script>
@endpush
