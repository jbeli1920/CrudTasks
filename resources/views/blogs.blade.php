
    @extends('layouts.app')
    @section('title', 'Accueil')
    @section('content')
<h1>Nos blogs</h1>

@foreach ($articles as $article)
<div class="blog">
    <h3>{{ $article['nomarticle'] }}</h3>
    <p><strong>Prix :</strong> {{ $article['prix'] }}</p>
</div>
@endforeach
@endsection

