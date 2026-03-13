<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>


<div class="container-fluid">
<div class="row">
<h2 style="#">Add Student</h2>
<form action="{{route('admin.students.store')}}" method="POST">
@csrf
    <input type="text" name="admission_no" placeholder="Admission_no"><br><br>
    <input type="text" name="roll_no" placeholder="Roll_no"><br><br>
    <input type="text" name="name" placeholder="Name"><br><br>
    <input type="text" name="email" placeholder="Email_ID"><br><br>
    <input type="text" name="phone" placeholder="Phone_no"><br><br>
    <input type="text" name="father_name" placeholder="Father_name"><br><br>
    <input type="text" name="mother_name" placeholder="Mother_name"><br><br>
    <input type="date" name="dob" placeholder="DATE OF BIRTH"><br><br>
    <input type="text" name="gender" placeholder="Gender"><br><br>
   <label>Course</label>
 <select name="course_id">
 <option value="">Select Course</option>
  @foreach($courses as $course)
  <option value="{{ $course->id }}">{{ $course->course_name }}</option>
  @endforeach
 </select><br><br>
    <input type="text" name="semester" placeholder="Semester"><br><br>
    <input type="text" name="session" placeholder="Session"><br><br>
   <textarea name="address" placeholder="Address"></textarea><br><br>
    <button type="submit">Add Student</button>

</form>
 </div>
 </div>