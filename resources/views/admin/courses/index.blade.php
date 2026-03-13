<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<h2>All Courses</h2>
<a href="{{route('admin.courses.create')}}">Add New Course</a>
<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Course Name</th>
    <th>Course Code</th>
    <th>Duration</th>
    </tr>
    @foreach($courses as $course)
    <tr>
    <td>{{ $course->id  }}</td>
        <td>{{ $course->course_name }}</td>
        <td>{{ $course->course_code }}</td>
        <td>{{ $course->duration_years }} Years</td>
    </tr>
    @endforeach
</table>