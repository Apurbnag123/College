<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<h2>Add Course</h2>
<form action="{{route('admin.courses.store')}}" method="post">
@csrf
    <input type="text" name="course_name" placeholder="Course Name"><br><br>
    <input type="text" name="course_code" placeholder="Course_code"><br><br>
    <input type="number" name="duration_years" placeholder="Duration"><br><br>
    <button type="submit">Add course</button>
</form>