<form action="{{ route('parts.index') }}" method="GET" class="panel p-3 mb-3">
    <div class="form-row">
        <div class="form-group col-md-4">
            <label for="search">Part name or SKU</label>
            <input id="search" name="search" type="search" class="form-control"
                   value="{{ $filters['search'] ?? '' }}" maxlength="100">
        </div>
        <div class="form-group col-md-4">
            <label for="category">Category</label>
            <select id="category" name="category" class="form-control">
                <option value="">All categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(($filters['category'] ?? '') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group col-md-4">
            <label for="supplier">Supplier</label>
            <select id="supplier" name="supplier" class="form-control">
                <option value="">All suppliers</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" @selected(($filters['supplier'] ?? '') == $supplier->id)>
                        {{ $supplier->name }} ({{ $supplier->email }})
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="form-row align-items-end">
        <div class="col-md-3 mb-3 mb-md-0">
            <label for="stock">Stock status</label>
            <select id="stock" name="stock" class="form-control">
                <option value="">All stock levels</option>
                <option value="in" @selected(($filters['stock'] ?? '') === 'in')>In stock</option>
                <option value="low" @selected(($filters['stock'] ?? '') === 'low')>Low stock</option>
                <option value="out" @selected(($filters['stock'] ?? '') === 'out')>Out of stock</option>
                <option value="reorder" @selected(($filters['stock'] ?? '') === 'reorder')>Needs reorder</option>
            </select>
        </div>
        <div class="col-md-3 mb-3 mb-md-0">
            <label for="sort">Sort by</label>
            <select id="sort" name="sort" class="form-control">
                <option value="name" @selected($sort === 'name')>Part name</option>
                <option value="sku" @selected($sort === 'sku')>SKU</option>
                <option value="price" @selected($sort === 'price')>Price</option>
                <option value="quantity" @selected($sort === 'quantity')>Quantity</option>
            </select>
        </div>
        <div class="col-md-3 mb-3 mb-md-0">
            <label for="direction">Order</label>
            <select id="direction" name="direction" class="form-control">
                <option value="asc" @selected($direction === 'asc')>Ascending</option>
                <option value="desc" @selected($direction === 'desc')>Descending</option>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-dark">Apply</button>
            <a class="btn btn-outline-secondary" href="{{ route('parts.index') }}">Reset</a>
        </div>
    </div>
</form>
