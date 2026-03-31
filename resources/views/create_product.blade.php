<form action="/products/create" method="POST">
    <!-- CSRF (ako ubacuješ u Laravel Blade) -->
    @csrf

    <div>
        <label for="name">Naziv</label><br>
        <input type="text" id="name" name="name" maxlength="64" required>
    </div>

    <br>

    <div>
        <label for="description">Opis</label><br>
        <textarea id="description" name="description" rows="4" required></textarea>
    </div>

    <br>

    <div>
        <label for="price">Cena</label><br>
        <input type="number" id="price" name="price" required>
    </div>

    <br>

    <button type="submit">Sačuvaj</button>
</form>
