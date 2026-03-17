<!DOCTYPE html>
<html>
<head>
    <title>Mis Materias</title>
</head>
<body>
    <h1>Mis Materias</h1>
    
    <div style="margin-bottom: 20px; padding: 15px; background: #f4f4f4;">
        <h3>Registrar nueva materia</h3>
        <form action="{{ route('subjects.store') }}" method="POST">
            @csrf
            <input type="text" name="name" placeholder="Nombre de la materia (ej: Base de Datos)" required>
            <button type="submit">Agregar Materia</button>
        </form>
    </div>

    <hr>

    <h2>Listado de Materias</h2>
    <table border="1" style="width: 50%; text-align: left;">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($subjects as $subject)
            <tr>
                <td>
                    <a href="{{ route('subjects.show', $subject->id) }}" style="font-weight: bold;">
                        {{ $subject->name }}
                    </a>
                </td>
                <td>
                    <form action="{{ route('subjects.destroy', $subject->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('¿Eliminar materia y todas sus notas?')">Borrar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="2">No has registrado materias aún.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>