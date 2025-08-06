@extends('layout.base')
@section('content')
    <h1>Liste des produits</h1>
    <a href="{{ route('products.create')}}">
        Créer un produit
    </a>

    @if ($message = Session::get('success'))
        <p>
            {{ $message }}
        </p>
    @endif

    @foreach ($products as $product)
        <p>
            <b>Nom :</b> {{ $product->name }}<br />
            <b>Description :</b> {{ $product->description ? $product->description : "Non rempli." }}<br />
            <a href="{{ route('products.show', $product->id) }}">
                Détails
            </a> |
            <a href="{{ route('products.edit', $product->id) }}">
                Modifier
            </a> |
            <form action="{{ route('products.destroy', $product->id) }}" method="post" onsubmit="return confirm('Êtes-vous sûr(e) de vouloir supprimer cette produit ? Cette action sera irréversible !')">
                @csrf

                @method('DELETE')
                <button type="submit">
                    Supprimer
                </button>
            </form>
        </p>
        
    @endforeach
@endsection
