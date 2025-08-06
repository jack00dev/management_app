@extends('layout.base')
@section('content')
    <h1>Modifier un produit</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($message = Session::get('success'))
        <p>
            {{ $message }}
        </p>
    @endif

    <form action="{{ route('products.update', $product->id) }}" method="post">
        @csrf

        @method('PUT')
        <label for="name">Nom</label>
        <input type="text" placeholder="Saisir le nom de la catégorie ..." value="{{ $product->name }}" name="name" id="name" />
        <br /> <br />
        <label for="description">Description</label>
        <textarea name="description" id="description" cols="30" rows="10">{{ $product->description }}</textarea>
        <br /> <br />
        <label for="price">Prix</label>
        <input type="number" name="price" id="price" placeholder="Saisir le prix ..." value="{{ $product->price }}">
        <br /> <br />
        <label for="quantity">Quantité</label>
        <input type="number" name="quantity" id="quantity" placeholder="Saisir la quantité ..." value="{{ $product->quantity }}">
        <br /> <br />
        <label for="category_id">Catégorie</label>
        <select id="category_id" name="category_id" required>
            <option value="">Sélectionné une catégories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : "" }}>{{ $category->name }}</option>
            @endforeach
        </select>
        <br /> <br />
        <button type="submit">
            Mettre à jour
        </button>
    </form>
@endsection