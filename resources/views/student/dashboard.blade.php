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
        <h4 class="text-center mb-4">Welcome Student</h4>

        <a href="{{ route('dashboard') }}" class="d-block mb-3">Home</a>

        <div class="accordion" id="studentMenu">
            <div class="accordion-item bg-dark border-0">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#studentProfileMenu">
                        Profile
                    </button>
                </h2>

                <div id="studentProfileMenu" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        <a href="{{ route('profile.edit') }}">Update Profile</a>
                    </div>
                </div>
            </div>

            <div class="accordion-item bg-dark border-0">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#studentFeesMenu">
                        Fees
                    </button>
                </h2>

                <div id="studentFeesMenu" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        <a href="#fees">View Fees</a>
                    </div>
                </div>
            </div>

            <div class="accordion-item bg-dark border-0">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#studentAcademicMenu">
                        Academic
                    </button>
                </h2>

                <div id="studentAcademicMenu" class="accordion-collapse collapse">
                    <div class="accordion-body">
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
        <h3 class="mb-4">Student Dashboard</h3>

        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card shadow text-center p-3" style="border-left: 5px solid #6a00ff;">
                    <h6>Total Fees</h6>
                    <h4 class="text-primary">₹ {{ $totalFees ?? 0 }}</h4>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow text-center p-3" style="border-left: 5px solid yellow;">
                    <h6>Pending Fees</h6>
                    <h4 class="text-danger">₹ {{ $pendingFees ?? 0 }}</h4>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow text-center p-3" style="border-left: 5px solid black;">
                    <h6>Paid Fees</h6>
                    <h4 class="text-success">₹ {{ $paidFees ?? 0 }}</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Profile Details</h5>
                        <p><strong>Name:</strong> {{ $student->name }}</p>
                        <p><strong>Email:</strong> {{ $student->email }}</p>
                        <p><strong>Phone:</strong> {{ $student->phone ?? 'N/A' }}</p>
                        <p><strong>Course:</strong> {{ $course->name ?? 'N/A' }}</p>
                        <p><strong>Semester:</strong> {{ $student->semester ?? 'N/A' }}</p>
                        <p><strong>Session:</strong> {{ $student->session ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6" id="fees">
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Fee Details</h5>
                        @if($fees->count() > 0)
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Semester</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Paid Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($fees as $fee)
                                        <tr>
                                            <td>{{ $fee->semester }}</td>
                                            <td>₹ {{ $fee->amount }}</td>
                                            <td>{{ ucfirst($fee->status) }}</td>
                                            <td>{{ $fee->payment_date ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <p>No fee records found.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="row" id="attendance">
            <div class="col-md-12">
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Attendance</h5>
                        <p>This section can show attendance data (coming soon).</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row" id="results">
            <div class="col-md-12">
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Results</h5>
                        <p>This section can show result/grades data (coming soon).</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>