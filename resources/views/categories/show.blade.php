@extends('layout.base')
@section('content')
    <h1>Détails de la catégorie</h1>

    <b>Nom :</b> {{ $category->name }}<br />
    <b>Description :</b> {{ $category->description ? $category->description : 'Non rempli.' }}<br />
    @foreach ($category->products as $product)
        <p>
            <b>Nom :</b> {{ $product->name }}<br />
            <b>Description :</b> {{ $product->description ? $product->description : "Non rempli." }}<br />
            <a href="{{ route('products.show', $product->id) }}">
                Détails
            </a> |
            <a href="{{ route('products.edit', $product->id) }}">
                Modifier
            </a> |
        <form action="{{ route('products.destroy', $product->id) }}" method="post"
            onsubmit="return confirm('Êtes-vous sûr(e) de vouloir supprimer cette produit ? Cette action sera irréversible !')">
            @csrf

            @method('DELETE')
            <button type="submit">
                Supprimer
            </button>
        </form>
        </p>

    @endforeach
@endsection