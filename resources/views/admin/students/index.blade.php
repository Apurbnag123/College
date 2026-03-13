<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">

    <h2 class="mb-4">All Student</h2>

    <div class="row mb-4">

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h6>Total Students</h6>
                    <h3>{{ $students->count() }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h6>Total Courses</h6>
                    <h3>{{ $courses->count() }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h6>Search Students</h6>
                    <p class="text-muted">Use filter below</p>
                </div>
            </div>
        </div>

    </div>


    <a href="{{route('admin.students.create')}}" class="btn btn-success mb-3">
        Add New Student
    </a>


    <form action="{{route('students.index')}}" method="get" class="row mb-4">

        <div class="col-md-4">
            <input type="text" name="search" value="{{request('search')}}" class="form-control" placeholder="Search by name">
        </div>

        <div class="col-md-4">
            <select name="course" class="form-select">

                <option value="">All Courses</option>

                @foreach($courses as $course)

                    <option value="{{ $course->id }}" {{ request('course') == $course->id ? 'selected' : '' }}>
                        {{ $course->course_name }}
                    </option>

                @endforeach

            </select>
        </div>

        <div class="col-md-4">

            <button type="submit" class="btn btn-primary">
                Search
            </button>

            <a href="{{ route('students.index')}}" class="btn btn-secondary">
                Reset
            </a>

        </div>

    </form>



    <div class="card shadow">
        <div class="card-body">

            <table class="table table-striped table-hover">

                <thead class="table-dark">

                <tr>
                    <th>ID</th>
                    <th>Admission No</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Course</th>
                    <th>Semester</th>
                    <th>Action</th>
                </tr>

                </thead>

                <tbody>

                @foreach($students as $student)

                    <tr>

                        <td>{{ $student->id }}</td>
                        <td>{{ $student->admission_no }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->course->course_name ?? 'N/A' }}</td>
                        <td>{{ $student->semester }}</td>

                        <td>

                            <a href="{{route('admin.students.edit', $student->id)}}" class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <a href="{{route('admin.students.delete', $student->id)}}" class="btn btn-sm btn-danger">
                                Delete
                            </a>

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>
    </div>

</div>
