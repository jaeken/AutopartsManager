<form action="{{ route('parts.destroy', $part->id) }}" method="POST" class="d-inline"
      onsubmit="return confirm('Delete this part from inventory?');">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger btn-sm" aria-label="Delete {{ $part->sku }}">Delete</button>
</form>
