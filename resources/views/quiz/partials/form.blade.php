
<form id="quizForm" class="quiz-form">
  <p class="quiz-intro">
Beantwoord de vragen en klik op <strong>Inleveren</strong>.
</p>

@foreach ($questions as $q)
    <fieldset class="quiz-q">
        <legend>Vraag {{ $loop->iteration }}</legend>
        <div class="q-text">{{ $q->question }}</div>

        <div class="q-options">
            <label>
                <input type="radio" name="answers[{{ $q->id }}]" value="A">
                {{ $q->option_a }}
            </label>
            <label>
                <input type="radio" name="answers[{{ $q->id }}]" value="B">
                {{ $q->option_b }}
            </label>
            <label>
                <input type="radio" name="answers[{{ $q->id }}]" value="C">
                {{ $q->option_c }}
            </label>
            <label>
                <input type="radio" name="answers[{{ $q->id }}]" value="D">
                {{ $q->option_d }}
            </label>
        </div>
    </fieldset>
@endforeach

<div class="quiz-actions">
    <button type="submit" class="btn-primary">Inleveren</button>
    <button type="button" class="btn-ghost" data-close-quiz>Sluiten</button>
</div>
</form>
