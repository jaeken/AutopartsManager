@if($part->quantity == 0)
    <span class="badge">Out of stock</span>
@elseif($part->quantity < $part->minimum_stock)
    <span class="badge">Low stock</span>
@else
    In stock
@endif
