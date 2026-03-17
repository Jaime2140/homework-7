<!DOCTYPE html>
<html>
<head>
    <title>Actividades de {{ $subject->name }}</title>
</head>
<body>
    <h1>Materia: {{ $subject->name }}</h1>
    <a href="{{ route('subjects.index') }}">← Volver a Materias</a>
    <hr>

    <h2>Calificaciones Registradas</h2>
    <a href="{{ route('activities.create', ['subject_id' => $subject->id]) }}">
        <strong>[+] Agregar Nueva Actividad</strong>
    </a>

    <table border="1" style="width: 100%; margin-top: 20px;">
        <thead>
            <tr>
                <th>Tipo</th>
                <th>Calificación</th>
                <th>Fecha</th>
                <th>Comentario</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($subject->activities as $activity)
            <tr>
                <td>{{ $activity->type }}</td>
                <td><strong>{{ $activity->score }}</strong></td>
                <td>{{ $activity->date }}</td>
                <td>{{ $activity->comment ?? 'Sin nota' }}</td>
                <td>
                    <a href="{{ route('activities.edit', $activity->id) }}">Editar</a>
                    
                    <form action="{{ route('activities.destroy', $activity->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('¿Borrar esta nota?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>