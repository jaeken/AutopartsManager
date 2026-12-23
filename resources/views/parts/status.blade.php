@if($part->quantity == 0)
    <span class="badge">Out of stock</span>
@elseif($part->reorderQuantity() > 0)
    <span class="badge">Low stock</span>
@else
    In stock
@endif
