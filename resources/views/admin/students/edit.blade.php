<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<h2>Edit Student</h2>
<form action="{{ route('admin.students.update', $student->id)}}" method="post">
@csrf
    <input type="text" name="admission_no" value="{{$student->admission_no}}"><br><br>
    <input type="text" name="name" value="{{$student->name}}"><br><br>
    <input type="email" name="email" value="{{$student->email}}"><br><br>
    <input type="text" name="course" value="{{$student->course}}"><br><br>
    <input type="text" name="semester" value="{{$student->semester}}"><br><br>
    <button type="submit">Update Student</button>
</form>