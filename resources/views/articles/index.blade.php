<x-layout title="Articoli">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Tutti gli articoli</h1>
        <a href="{{ route('articles.create') }}" class="btn btn-success">Nuovo articolo</a>
    </div>

    @forelse ($articles as $article)
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">{{ $article->title }}</h5>
                <p class="card-text">{{ Str::limit($article->body, 150) }}</p>
                <a href="{{ route('articles.show', $article) }}" class="btn btn-primary btn-sm">Leggi</a>
            </div>
        </div>
    @empty
        <p>Nessun articolo presente.</p>
    @endforelse
</x-layout>