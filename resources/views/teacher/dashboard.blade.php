<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    body{
        background:#f4f6f9;
        margin:0;
    }

    .wrapper{
        display:flex;
        min-height:100vh;
    }

    /* SIDEBAR */
    .sidebar{
        width:250px;
        background: darkslateblue;
        color:white;
        padding:20px;
    }

    .sidebar a{
        color:white;
        text-decoration:none;
    }

    .sidebar .accordion-button{
        background:darkslateblue;
        color:white;
        border:none;
        box-shadow:none;
    }

    .sidebar .accordion-button:not(.collapsed){
        background:#e91e63;
    }

    .sidebar .accordion-body{
        background:#222;
    }

    .sidebar .accordion-body a{
        display:block;
        padding:8px 10px;
    }

    .sidebar .accordion-body a:hover{
        background:#e91e63;
    }

    /* CONTENT */
    .content{
        flex:1;
        padding:30px;
    }

    .card{
        border:none;
        border-radius:10px;
    }
</style>

<div class="wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h4 class="text-center mb-4">Welcome Teacher</h4>

        <a href="{{ route('dashboard') }}" class="d-block mb-3">Home</a>

        <div class="accordion" id="teacherMenu">
            <div class="accordion-item bg-dark border-0">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#teacherProfileMenu">
                        Profile
                    </button>
                </h2>

                <div id="teacherProfileMenu" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        <a href="{{ route('profile.edit') }}">Update Profile</a>
                    </div>
                </div>
            </div>

            <div class="accordion-item bg-dark border-0">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#teacherAcademicMenu">
                        Academic
                    </button>
                </h2>

                <div id="teacherAcademicMenu" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        <a href="#courses">My Courses</a>
                        <a href="#attendance">Attendance</a>
                        <a href="#results">Results</a>
                    </div>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf
            <button class="btn btn-danger w-100">Logout</button>
        </form>
    </div>

    <!-- CONTENT -->
    <div class="content">
        <h3 class="mb-4">Teacher Dashboard</h3>

        <div class="row">
            <div class="col-md-6">
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Profile Details</h5>
                        <p><strong>Name:</strong> {{ $teacher->name }}</p>
                        <p><strong>Email:</strong> {{ $teacher->email }}</p>
                        <p><strong>Phone:</strong> {{ $teacher->phone ?? 'N/A' }}</p>
                        <p><strong>Department:</strong> {{ $teacher->department ?? 'N/A' }}</p>
                        <p><strong>Designation:</strong> {{ $teacher->designation ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6" id="courses">
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Courses</h5>
                        <p>Course assignment data is not available yet. This section can show the subjects or classes you teach.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row" id="attendance">
            <div class="col-md-12">
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Attendance</h5>
                        <p>This section can show your attendance tracking (coming soon).</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row" id="results">
            <div class="col-md-12">
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Results</h5>
                        <p>This section can show exam results or grades (coming soon).</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>