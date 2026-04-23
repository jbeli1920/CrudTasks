
    @extends('layouts.app')
    @section('title', 'Accueil')
    @section('content')

<h1>Nos Services</h1>
@foreach ($services as $service)
<div class="service">
    <h3>{{ $service['nom'] }}</h3>
    <p><strong>Prix :</strong> {{ $service['prix'] }}</p>
</div>
@endforeach
@endsection
