
<div class="quiz-result">
    <h3>Resultaat</h3>
    <p><strong>{{ $user_name }}</strong>, je score: <strong>{{ $score }}/{{ $total }}</strong></p>

<details style="margin-top:12px;">
    <summary>Uitleg per vraag</summary>
    <ol>
        @foreach($details as $d)
            <li style="margin:8px 0;">
                <div>{{ $d['question'] }}</div>
                <div>Jouw antwoord: <strong>{{ $d['chosen'] ?? '—' }}</strong>,
                    Correct: <strong>{{ $d['correct'] }}</strong>
                    {!! $d['ok'] ? '<span style="color:green;">✔</span>' : '<span style="color:#c00;">✖</span>' !!}
                </div>
            </li>
        @endforeach
    </ol>
</details>

<div class="quiz-actions" style="margin-top:12px;">
    <button type="button" class="btn-ghost" data-close-quiz>Sluiten</button>
</div>
</div>

