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
        <h4 class="text-center mb-4">Welcome Staff</h4>

        <a href="{{ route('dashboard') }}" class="d-block mb-3">Home</a>

        <div class="accordion" id="staffMenu">
            <div class="accordion-item bg-dark border-0">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#staffProfileMenu">
                        Profile
                    </button>
                </h2>

                <div id="staffProfileMenu" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        <a href="{{ route('profile.edit') }}">Update Profile</a>
                    </div>
                </div>
            </div>

            <div class="accordion-item bg-dark border-0">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#staffTasksMenu">
                        Tasks
                    </button>
                </h2>

                <div id="staffTasksMenu" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        <a href="#tasks">My Tasks</a>
                        <a href="#schedule">Schedule</a>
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
        <h3 class="mb-4">Staff Dashboard</h3>

        <div class="row">
            <div class="col-md-6">
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Profile Details</h5>
                        <p><strong>Name:</strong> {{ $staff->name }}</p>
                        <p><strong>Email:</strong> {{ $staff->email }}</p>
                        <p><strong>Phone:</strong> {{ $staff->phone ?? 'N/A' }}</p>
                        <p><strong>Designation:</strong> {{ $staff->designation ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6" id="tasks">
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Tasks</h5>
                        <p>This section can show your assigned tasks (coming soon).</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row" id="schedule">
            <div class="col-md-12">
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Schedule</h5>
                        <p>This section can show your schedule or shifts (coming soon).</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>