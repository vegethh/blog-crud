<x-layout title="Modifica articolo">
    <h1 class="mb-4">Modifica articolo</h1>

    <form action="{{ route('articles.update', $article) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Titolo</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ $article->title }}" required>
        </div>

        <div class="mb-3">
            <label for="body" class="form-label">Contenuto</label>
            <textarea name="body" id="body" class="form-control" rows="6" required>{{ $article->body }}</textarea>
        </div>

        <button type="submit" class="btn btn-warning">Aggiorna</button>
        <a href="{{ route('articles.show', $article) }}" class="btn btn-secondary">Annulla</a>
    </form>
</x-layout>