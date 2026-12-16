<form action="{{ $action }}" method="POST" class="d-inline" onsubmit="return confirm('{{ $confirm ?? 'Bạn có chắc muốn xóa?' }}')">
    @csrf
    @method('DELETE')
    <button class="btn btn-sm btn-outline-danger" title="Xóa"><i class="bi bi-trash"></i>{{ isset($label) ? ' '.$label : '' }}</button>
</form>
