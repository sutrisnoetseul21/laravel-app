<div class="btn-group btn-group-sm" role="group">
    <a href="{{ route($routePrefix.'.edit', $item->id) }}" class="btn btn-warning" title="Edit">
        <i class="bi bi-pencil-fill"></i>
    </a>
    <form action="{{ route($routePrefix.'.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus item ini?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger" title="Hapus">
            <i class="bi bi-trash-fill"></i>
        </button>
    </form>
</div>