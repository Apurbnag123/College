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
        width:220px;
        background:#111;
        color:white;
        padding:20px;
    }

    .sidebar h4{
        text-align:center;
        margin-bottom:30px;
    }

    .sidebar a{
        display:block;
        color:white;
        padding:10px;
        text-decoration:none;
        border-radius:5px;
    }

    .sidebar a:hover{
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

    .profile-img{
        width:120px;
        height:120px;
        border-radius:50%;
        object-fit:cover;
    }

</style>


<div class="wrapper">

    <!-- SIDEBAR -->

    <div class="sidebar">

        <h4>Student</h4>

        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('profile.edit') }}">Profile</a>
        <a href="#fees">Fees</a>
        <a href="#results">Results</a>
        <a href="#attendance">Attendance</a>

        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf
            <button class="btn btn-danger w-100">Logout</button>
        </form>

    </div>


    <!-- CONTENT -->

    <div class="content">

        <h3 class="mb-4">Student Dashboard</h3>

        <div class="row">

            <!-- PROFILE -->

            <div class="col-md-4">

                <div class="card shadow text-center p-4">

                    <img src="https://via.placeholder.com/120" class="profile-img mb-3">

                    <h4>{{ $student->name }}</h4>

                    <p class="text-muted">Student ID: {{ $student->id }}</p>

                    <hr>

                    <p><b>Course:</b> {{ $student->course->course_name ?? 'N/A' }}</p>

                    <p><b>Email:</b> {{ $student->email }}</p>

                    <p><b>Phone:</b> {{ $student->phone }}</p>

                    <p><b>Session:</b> {{ $student->session }}</p>

                </div>

            </div>


            <!-- FEES INFO -->

            <div class="col-md-8">

                <div class="row mb-4">

                    <div class="col-md-4">

                        <div class="card shadow text-center p-3">

                            <h6>Total Fees</h6>

                            <h4>₹ {{ $totalFees ?? 0 }}</h4>

                        </div>

                    </div>


                    <div class="col-md-4">

                        <div class="card shadow text-center p-3">

                            <h6>Paid Fees</h6>

                            <h4 class="text-success">₹ {{ $paidFees ?? 0 }}</h4>

                        </div>

                    </div>


                    <div class="col-md-4">

                        <div class="card shadow text-center p-3">

                            <h6>Pending Fees</h6>

                            <h4 class="text-danger">₹ {{ $pendingFees ?? 0 }}</h4>

                        </div>

                    </div>

                </div>


                <!-- FEES TABLE -->

                <div class="card shadow">

                    <div class="card-header bg-dark text-white">

                        Fees Details

                    </div>

                    <div class="card-body p-0">

                        <table class="table table-striped mb-0">

                            <thead>

                            <tr>
                                <th>#</th>
                                <th>Semester</th>
                                <th>Session</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>

                            </thead>

                            <tbody>

                            @foreach($fees as $key => $fee)

                                <tr>

                                    <td>{{ $key+1 }}</td>

                                    <td>{{ $fee->semester }}</td>

                                    <td>{{ $fee->session }}</td>

                                    <td>₹ {{ $fee->amount }}</td>

                                    <td>

                                        @if($fee->status == 'submitted')

                                            <span class="badge bg-success">Paid</span>

                                        @else

                                            <span class="badge bg-danger">Pending</span>

                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>
                <br>

                <!-- CHART -->

                <div class="card shadow p-2 mb-4" style="height: 450px; width: 400px;">

                    <h5>Fees Status</h5>

                    <canvas id="feesChart" height="10"></canvas>

                </div>

            </div>

        </div>

    </div>

</div>


<script>

    new Chart(document.getElementById('feesChart'),{

        type:'pie',

        data:{
            labels:['Paid','Pending'],

            datasets:[{

                data:[
                    {{ $paidFees ?? 0 }},
                    {{ $pendingFees ?? 0 }}
                ],

                backgroundColor:[
                    '#28a745',
                    '#dc3545'
                ]

            }]

        }

    })

</script>
