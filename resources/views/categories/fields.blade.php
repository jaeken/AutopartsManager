<div class="form-group">

    <label for="name">Category Name</label>

    <input type="text"
           id="name"
           name="name"
           class="form-control"
           value="{{ old('name', $category->name ?? '') }}"
           required
           maxlength="100">

</div>

<div class="form-group">

    <label for="description">Description (optional)</label>

    <textarea id="description"
              name="description"
              class="form-control"
              rows="3"
              maxlength="500">{{ old('description', $category->description ?? '') }}</textarea>

</div>