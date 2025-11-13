@extends('layouts.app')

@section('title', 'Expositie bewerken')

@section('content')
<div class="container" style="max-width: 800px; margin: 2rem auto; padding: 0 1rem;">
    <h1 style="margin-bottom: 1rem;">Expositie bewerken</h1>

    @if ($errors->any())
        <div style="background:#ffe6e6; border:1px solid #ffb3b3; padding:10px; margin-bottom:1rem;">
            <ul style="margin:0; padding-left: 1.2rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.expositions.update', $exposition) }}">
        @csrf
        @method('PUT')
        <div style="margin-bottom: 1rem;">
            <label for="title">Titel</label>
            <input id="title" name="title" type="text" value="{{ old('title', $exposition->title) }}" required style="width:100%; padding:8px;">
        </div>
        <div style="margin-bottom: 1rem;">
            <label for="category">Categorie</label>
            <select id="category" name="category" required style="width:100%; padding:8px;">
                <option value="geschiedenis" {{ old('category', $exposition->category)=='geschiedenis' ? 'selected' : '' }}>Geschiedenis</option>
                <option value="figuren" {{ old('category', $exposition->category)=='figuren' ? 'selected' : '' }}>Figuren</option>
                <option value="gevechten" {{ old('category', $exposition->category)=='gevechten' ? 'selected' : '' }}>Gevechten</option>
            </select>
        </div>
        <div style="margin-bottom: 1rem;">
            <label for="year">Jaar</label>
            <input id="year" name="year" type="text" value="{{ old('year', $exposition->year) }}" style="width:100%; padding:8px;">
        </div>
        <div style="margin-bottom: 1rem;">
            <label for="image">Afbeeldingspad</label>
            <input id="image" name="image" type="text" value="{{ old('image', $exposition->image) }}" style="width:100%; padding:8px;">
        </div>
        <div style="margin-bottom: 1rem;">
            <label for="description">Beschrijving</label>
            <textarea id="description" name="description" rows="6" style="width:100%; padding:8px;">{{ old('description', $exposition->description) }}</textarea>
        </div>

        <div>
            <button type="submit" class="button">Opslaan</button>
            <a href="{{ route('admin.expositions.index') }}" class="button" style="margin-left: .5rem; background:#777; border-color:#777;">Annuleren</a>
        </div>
    </form>
</div>
@endsection

