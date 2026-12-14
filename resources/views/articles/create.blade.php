<x-layout title="Nuovo articolo">
    <h1 class="mb-4">Crea nuovo articolo</h1>

    <form action="{{ route('articles.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Titolo</label>
            <input type="text" name="title" id="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="body" class="form-label">Contenuto</label>
            <textarea name="body" id="body" class="form-control" rows="6" required></textarea>
        </div>

        <button type="submit" class="btn btn-success">Salva</button>
        <a href="{{ route('articles.index') }}" class="btn btn-secondary">Annulla</a>
    </form>
</x-layout>