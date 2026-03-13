
    <div class="container">
        <h3>Staff List</h3>

        <a href="{{ route('admin.staff.create') }}" class="btn btn-primary mb-3">
            Add Staff
        </a>

        <table class="table table-bordered">

            <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Designation</th>
                <th>Action</th>
            </tr>
            </thead>

            <tbody>

            @foreach($staffs as $staff)

                <tr>

                    <td>{{ $staff->id }}</td>
                    <td>{{ $staff->name }}</td>
                    <td>{{ $staff->email }}</td>
                    <td>{{ $staff->phone }}</td>
                    <td>{{ $staff->designation }}</td>

                    <td>

                        <a href="{{ route('admin.staff.edit',$staff->id) }}" class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('admin.staff.destroy',$staff->id) }}" method="POST" style="display:inline">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

            @endforeach

            </tbody>

        </table>

    </div>

