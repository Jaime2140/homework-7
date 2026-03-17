<h1>Nueva Calificación para la Materia</h1>

<form action="{{ route('activities.store') }}" method="POST">
    @csrf
    <input type="hidden" name="subject_id" value="{{ request('subject_id') }}">

    <p>
        <label>Tipo de Actividad:</label><br>
        <select name="type" required>
            <option value="Tarea">Tarea</option>
            <option value="Actividad">Actividad</option>
            <option value="Examen Rápido">Examen Rápido</option>
            <option value="Parcial">Parcial</option>
        </select>
    </p>

    <p>
        <label>Calificación:</label><br>
        <input type="number" step="0.01" name="score" required min="0" max="10">
    </p>

    <p>
        <label>Fecha:</label><br>
        <input type="date" name="date" required value="{{ date('Y-m-d') }}">
    </p>

    <p>
        <label>Comentario (Opcional):</label><br>
        <textarea name="comment" rows="3"></textarea>
    </p>

    <button type="submit">Guardar Calificación</button>
</form>