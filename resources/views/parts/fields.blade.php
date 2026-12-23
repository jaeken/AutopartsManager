@php
    // Keep submitted values after validation, but never render an array in an input.
    $values = old();
    foreach ($values as $field => $value) {
        if (is_array($value) || is_null($value)) {
            $values[$field] = '';
        }
    }
@endphp

<div class="form-row">
    <div class="form-group col-md-8">
        <label for="name">Part name</label>
        <input type="text" id="name" name="name" maxlength="100" required
               class="form-control @error('name') is-invalid @enderror"
               value="{{ $values['name'] ?? $part->name ?? '' }}">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group col-md-4">
        <label for="sku">SKU</label>
        <input type="text" id="sku" name="sku" maxlength="50" required
               class="form-control @error('sku') is-invalid @enderror"
               value="{{ $values['sku'] ?? $part->sku ?? '' }}">
        @error('sku')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-6">
        <label for="category_id">Category</label>
        <select id="category_id" name="category_id" required
                class="form-control @error('category_id') is-invalid @enderror">
            <option value="">Select a category</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(($values['category_id'] ?? $part->category_id ?? '') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group col-md-6">
        <label for="supplier_id">Supplier</label>
        <select id="supplier_id" name="supplier_id" required
                class="form-control @error('supplier_id') is-invalid @enderror">
            <option value="">Select a supplier</option>
            @foreach($suppliers as $supplier)
                <option value="{{ $supplier->id }}" @selected(($values['supplier_id'] ?? $part->supplier_id ?? '') == $supplier->id)>
                    {{ $supplier->name }} ({{ $supplier->email }})
                </option>
            @endforeach
        </select>
        @error('supplier_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        @if($suppliers->isEmpty())
            <a href="{{ route('suppliers.create') }}">Add a supplier</a>
        @endif
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-4">
        <label for="price">Unit price (&euro;)</label>
        <input type="number" id="price" name="price" min="0" max="99999999.99" step="0.01" required
               class="form-control @error('price') is-invalid @enderror"
               value="{{ $values['price'] ?? $part->price ?? '' }}">
        @error('price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group col-md-4">
        <label for="quantity">Quantity</label>
        <input type="number" id="quantity" name="quantity" min="0" max="2147483647" step="1" required
               class="form-control @error('quantity') is-invalid @enderror"
               value="{{ $values['quantity'] ?? $part->quantity ?? 0 }}">
        @error('quantity')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group col-md-4">
        <label for="minimum_stock">Minimum stock</label>
        <input type="number" id="minimum_stock" name="minimum_stock" min="0" max="4294967295" step="1" required
               class="form-control @error('minimum_stock') is-invalid @enderror"
               value="{{ $values['minimum_stock'] ?? $part->minimum_stock ?? 5 }}">
        @error('minimum_stock')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
