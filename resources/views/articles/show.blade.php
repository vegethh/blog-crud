<x-layout title="{{ $article->title }}">
    <div class="mb-4">
        <a href="{{ route('articles.index') }}" class="btn btn-secondary btn-sm">← Torna alla lista</a>
    </div>

    <h1>{{ $article->title }}</h1>
    <p class="text-muted">Creato il {{ $article->created_at->format('d/m/Y H:i') }}</p>

    <div class="mt-4">
        {{ $article->body }}
    </div>

    <div class="mt-5">
        <a href="{{ route('articles.edit', $article) }}" class="btn btn-warning">Modifica</a>

        <form action="{{ route('articles.destroy', $article) }}" method="POST" class="d-inline" onsubmit="return confirm('Sei sicuro di voler eliminare questo articolo?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Elimina</button>
        </form>
    </div>
</x-layout>