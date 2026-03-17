<h1>Editar Actividad</h1>

<form action="{{ route('activities.update', $activity->id) }}" method="POST">
    @csrf
    @method('PUT')

    <p>
        <label>Tipo:</label><br>
        <select name="type" required>
            <option value="Tarea" {{ $activity->type == 'Tarea' ? 'selected' : '' }}>Tarea</option>
            <option value="Actividad" {{ $activity->type == 'Actividad' ? 'selected' : '' }}>Actividad</option>
            <option value="Examen Rápido" {{ $activity->type == 'Examen Rápido' ? 'selected' : '' }}>Examen Rápido</option>
            <option value="Parcial" {{ $activity->type == 'Parcial' ? 'selected' : '' }}>Parcial</option>
        </select>
    </p>

    <p>
        <label>Calificación:</label><br>
        <input type="number" step="0.01" name="score" value="{{ $activity->score }}" required>
    </p>

    <p>
        <label>Fecha:</label><br>
        <input type="date" name="date" value="{{ $activity->date }}" required>
    </p>

    <p>
        <label>Comentario:</label><br>
        <textarea name="comment">{{ $activity->comment }}</textarea>
    </p>

    <button type="submit">Actualizar</button>
</form>