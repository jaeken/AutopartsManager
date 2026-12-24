<div class="form-group">

    <label for="name">Category Name</label>

    <input type="text"
           id="name"
           name="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ $values['name'] ?? $category->name ?? '' }}"
           required
           maxlength="100">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="form-group">

    <label for="description">Description (optional)</label>

    <textarea id="description"
              name="description"
              class="form-control @error('description') is-invalid @enderror"
              rows="3"
              maxlength="500">{{ $values['description'] ?? $category->description ?? '' }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>
