@extends('layout.base')

@section('content')
    <h1>Profil de l'utilisateur</h1>
    <h2>{{ Auth::user()->name }}</h2><br />
    <h2>{{ Auth::user()->email }}</h2><br /> <br />

    <h2>Catégories :</h2>
    @foreach (Auth::user()->categories as $category)
        <p>
            <b>Nom :</b> {{ $category->name }}<br />
            <b>Description :</b> {{ $category->description ? $category->description : "Non rempli." }}<br />
            <a href="{{ route('categories.show', $category->id) }}">
                Détails
            </a> |
            <a href="{{ route('categories.edit', $category->id) }}">
                Modifier
            </a> |
            <form action="{{ route('categories.destroy', $category->id) }}" method="post" onsubmit="return confirm('Êtes-vous sûr(e) de vouloir supprimer cette catégorie ? Cette action sera irréversible !')">
                @csrf

                @method('DELETE')
                <button type="submit">
                    Supprimer
                </button>
            </form>
        </p>
        
    @endforeach
     <br /> <br />
    <h2>Produits :</h2>
     @foreach (Auth::user()->products as $product)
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