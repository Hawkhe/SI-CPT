<div class="btn-group">
    <a href="{{ route('tipos-proyecto.show', $tipo->id) }}" class="btn btn-sm btn-primary">
        <i class="fa fa-eye"></i> Ver
    </a>

    <a href="{{ route('tipos-proyecto.edit', $tipo->id) }}" class="btn btn-sm btn-success">
        <i class="fa fa-edit"></i> Editar
    </a>

    <form action="{{ route('tipos-proyecto.destroy', $tipo->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')

        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de eliminar este registro?')">
            <i class="fa fa-trash"></i> Eliminar
        </button>
    </form>
</div>
