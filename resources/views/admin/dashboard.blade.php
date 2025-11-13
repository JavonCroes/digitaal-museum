@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container" style="max-width: 1000px; margin: 2rem auto; padding: 0 1rem;">
    <h1 style="margin-bottom: 1rem;">Exposities beheren</h1>

    <div style="margin-bottom: 1rem;">
        <a href="{{ route('admin.expositions.create') }}" class="button">Nieuwe expositie</a>
    </div>

    @if($expositions->isEmpty())
        <p>Er zijn nog geen exposities.</p>
    @else
        <table style="width:100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="text-align:left; border-bottom:1px solid #ddd; padding: 8px;">Titel</th>
                    <th style="text-align:left; border-bottom:1px solid #ddd; padding: 8px;">Categorie</th>
                    <th style="text-align:left; border-bottom:1px solid #ddd; padding: 8px;">Jaar</th>
                    <th style="text-align:left; border-bottom:1px solid #ddd; padding: 8px;">Acties</th>
                </tr>
            </thead>
            <tbody>
                @foreach($expositions as $expo)
                    <tr>
                        <td style="border-bottom:1px solid #f0f0f0; padding: 8px;">{{ $expo->title }}</td>
                        <td style="border-bottom:1px solid #f0f0f0; padding: 8px;">{{ ucfirst($expo->category) }}</td>
                        <td style="border-bottom:1px solid #f0f0f0; padding: 8px;">{{ $expo->year }}</td>
                        <td style="border-bottom:1px solid #f0f0f0; padding: 8px;">
                            <a href="{{ route('admin.expositions.edit', $expo) }}" class="button" style="margin-right: 0.5rem;">Bewerken</a>
                            <form action="{{ route('admin.expositions.destroy', $expo) }}" method="POST" style="display:inline;" onsubmit="return confirm('Weet je zeker dat je deze expositie wilt verwijderen?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="button" style="background:#c62828; border-color:#c62828;">Verwijderen</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection

