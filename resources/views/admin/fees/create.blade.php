<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<div class="container mt-4">
    <h2>Add Fees</h2>

    <form action="{{ route('fees.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Student</label>
            <select name="student_id" class="form-control" required>
                <option value="">-- Select Student --</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}">
                        {{$student->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Amount</label>
            <input type="number" name="amount" class="form-control" required>
        </div>
        
<div class="mb-3">
    <label>Semester</label>
    <input type="text" name="semester" class="form-control" required>
</div>
        
        <div class="mb-3">
    <label>Session</label>
    <input type="text" name="session" class="form-control" required>
</div>
       
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="submitted">Submitted</option>
                <option value="pending">Pending</option>
            </select>
        </div>

        <button class="btn btn-success">Save Fees</button>
        <a href="{{ route('fees.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
