<h2>Ajouter un produit</h2>

<form action="{{ route('products.store') }}" method="POST">
    @csrf
    Nom : <input type="text" name="name"><br>
    Description : <input type="text" name="description"><br>
    Prix : <input type="number" name="price" step="0.01"><br>
    Stock : <input type="number" name="stock"><br>

    Catégorie :
    <select name="category_id">
        @foreach($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
    </select><br>

    <button type="submit">Enregistrer</button>
</form>
Et dans Pr