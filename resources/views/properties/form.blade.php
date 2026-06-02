<label>Titre</label>
<input type="text" name="title" value="{{ old('title', $property->title ?? '') }}" required>

<label>Description</label>
<textarea name="description" rows="4">{{ old('description', $property->description ?? '') }}</textarea>

<label>Ville</label>
<input type="text" name="city" value="{{ old('city', $property->city ?? '') }}" required>

<label>Adresse</label>
<input type="text" name="address" value="{{ old('address', $property->address ?? '') }}">

<label>Prix</label>
<input type="number" step="0.01" name="price" value="{{ old('price', $property->price ?? '') }}" required>

<label>Surface en m²</label>
<input type="number" name="surface" value="{{ old('surface', $property->surface ?? '') }}" required>

<label>Nombre de pièces</label>
<input type="number" name="rooms" value="{{ old('rooms', $property->rooms ?? '') }}" required>

<label>Type</label>
<select name="type" required>
    @php($type = old('type', $property->type ?? ''))
    <option value="appartement" @selected($type === 'appartement')>Appartement</option>
    <option value="maison" @selected($type === 'maison')>Maison</option>
    <option value="terrain" @selected($type === 'terrain')>Terrain</option>
    <option value="local" @selected($type === 'local')>Local professionnel</option>
</select>

<label>Statut</label>
<select name="status" required>
    @php($status = old('status', $property->status ?? 'disponible'))
    <option value="disponible" @selected($status === 'disponible')>Disponible</option>
    <option value="reserve" @selected($status === 'reserve')>Réservé</option>
    <option value="vendu" @selected($status === 'vendu')>Vendu</option>
</select>

<label>URL image</label>
<input type="text" name="image_url" value="{{ old('image_url', $property->image_url ?? '') }}" placeholder="https://...">
