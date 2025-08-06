@extends('layout.base')
@section('content')
    <h1>Créer un produit</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="post">
        @csrf

        <label for="name">Nom</label>
        <input type="text" placeholder="Saisir le nom du produit ..." name="name" id="name" />
        <br /> <br />
        <label for="description">Description</label>
        <textarea name="description" id="description" cols="30" rows="5">{{ old('description') }}</textarea>
        <br /> <br />
        <label for="price">Prix</label>
        <input type="number" name="price" id="price" placeholder="Saisir le prix ...">
        <br /> <br />
        <label for="quantity">Quantité</label>
        <input type="number" name="quantity" id="quantity" placeholder="Saisir la quantité ...">
        <br /> <br />
        <label for="category_id">Catégorie</label>
        <select id="category_id" name="category_id" required>
            <option value="">Sélectionné une catégories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
        <br /> <br />
        <button type="submit">
            Soumettre
        </button>
    </form>
@endsection