<h2>Liste des produits</h2>
<a href="{{ route('products.create') }}">Ajouter un produit</a>
<table border="1">
    <tr>
        <th>ID</th><th>Nom</th><th>Description</th><th>Prix</th><th>Stock</th><th>Actions</th>
    </tr>
    @foreach($products as $product)
    <tr>
        <td>{{ $product->id }}</td>
        <td>{{ $product->name }}</td>
        <td>{{ $product->description }}</td>
        <td>{{ $product->price }}</td>
        <td>{{ $product->stock }}</td>
        <td>
            <a href="{{ route('products.edit',$product->id) }}">Modifier</a>
            <form action="{{ route('products.destroy',$product->id) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit">Supprimer</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
