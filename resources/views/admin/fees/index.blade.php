<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<h2>Fees Details</h2>

<div class="container mt-4">
    <h2>Fees List</h2>

    <a href="{{ route('fees.create') }}" class="btn btn-primary mb-3">
        Add Fees
    </a>

    <table class="table" border="1" cellpadding="10">
        <thead>
            <tr>
                <th>#</th>
                <th>Student</th>
                <th>Amount</th>
                <th>Semester</th>
                <th>Session</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($fees as $key => $fee)
            <tr>
                <td>{{ $key+1 }}</td>
                <td>{{ $fee->student->name ?? 'N/A' }}</td>
                <td>{{ $fee->amount }}</td>
                <td>{{ $fee->semester }}</td>
                <td>{{ $fee->session }}</td>
                <td>{{ $fee->status }}</td>
                <td>
                    <a href="{{ route('fees.edit', $fee->id) }}" class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('fees.destroy', $fee->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">No Fees Found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
