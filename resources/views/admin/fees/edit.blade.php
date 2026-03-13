<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<h2>Edit Fee</h2>

<form action="{{ route('fees.update', $fee->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div>
        <label>Student</label>
        <select name="student_id" required>
            @foreach($students as $student)
                <option value="{{ $student->id }}"
                    {{ $student->id == $fee->student_id ? 'selected' : '' }}>
                    {{ $student->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label>Amount</label>
        <input type="number" name="amount" value="{{ $fee->amount }}" required>
    </div>

    <div>
        <label>Semester</label>
        <input type="text" name="semester" value="{{ $fee->semester }}" required>
    </div>

    <div>
        <label>Session</label>
        <input type="text" name="session" value="{{ $fee->session }}" required>
    </div>

    <div>
        <label>Status</label>
        <select name="status" required>
            <option value="pending" {{ $fee->status == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="submitted" {{ $fee->status == 'submitted' ? 'selected' : '' }}>Submitted</option>
        </select>
    </div>

    <button type="submit">Update</button>
</form>

