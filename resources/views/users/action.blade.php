<div style="display: flex; gap: 5px;">
    <a href="{{ route('users.edit', $id) }}" class="btn btn-sm btn-primary">Editar</a>
    <form action="{{ route('users.destroy', $id) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" id="btn-line-eliminar" class="btn btn-sm btn-danger">Borrar</button>
    </form>
</div>
