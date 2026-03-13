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

        <h4 class="text-center mb-4">Welcome Admin</h4>

        <a href="{{route('admin.dashboard')}}" class="d-block mb-3">Home</a>

        <div class="accordion" id="menuAccordion">

            <!-- STUDENTS -->

            <div class="accordion-item bg-dark border-0" >

                <h2 class="accordion-header" >
                    <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#studentsMenu" >
                        Students
                    </button>
                </h2>

                <div id="studentsMenu" class="accordion-collapse collapse" >

                    <div class="accordion-body">

                        <a href="{{ route('admin.students.create') }}">Add Student</a>

                        <a href="{{ route('admin.students.index') }}">All Students</a>

                    </div>
                </div>
            </div>


            <!-- TEACHERS -->

            <div class="accordion-item bg-dark border-0">

                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#teachersMenu">
                        Teachers
                    </button>
                </h2>

                <div id="teachersMenu" class="accordion-collapse collapse">

                    <div class="accordion-body">

                        <a href="{{ route('admin.teachers.create') }}">Add Teacher</a>

                        <a href="{{ route('admin.teachers.index') }}">All Teachers</a>

                    </div>
                </div>
            </div>


            <!-- STAFF -->

            <div class="accordion-item bg-dark border-0">

                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#staffMenu">
                        Staff
                    </button>
                </h2>

                <div id="staffMenu" class="accordion-collapse collapse">

                    <div class="accordion-body">

                        <a href="{{ route('admin.staff.create') }}">Add Staff</a>

                        <a href="{{ route('admin.staff.index') }}">All Staff</a>

                    </div>
                </div>
            </div>


            <!-- FEES -->

            <div class="accordion-item bg-dark border-0">

                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#feesMenu">
                        Fees
                    </button>
                </h2>

                <div id="feesMenu" class="accordion-collapse collapse">

                    <div class="accordion-body">

{{--                        <a href="{{ route('admin.fees.index') }}">All Fees</a>--}}

                        <a href="#">Pending Fees</a>

                        <a href="#">Deposit Fees</a>

                        <a href="#">Fees Report</a>

                    </div>
                </div>
            </div>

        </div>

{{--        Update Profile--}}

        <a href="{{ route('profile.edit') }}" style="padding-left: 20px;">Update Profile</a>

        <!-- LOGOUT BUTTON -->

        <form method="POST" action="{{ route('logout') }}" class="mt-4">

            @csrf

            <button class="btn btn-danger w-100">
                Logout
            </button>

        </form>

    </div>


    <!-- CONTENT -->

    <div class="content">

        <h3 class="mb-4">Admin, Dashboard....</h3>

        <!-- FEES STATS -->

        <div class="row mb-4">

            <div class="col-md-3">

                <div class="card shadow text-center p-3" style="border-left: 5px solid #6a00ff;">

                    <h6>Total Fees</h6>

                    <h4 class="text-primary">₹ {{ $totalFees ?? 0 }}</h4>

                </div>

            </div>


            <div class="col-md-3">

                <div class="card shadow text-center p-3" style="border-left: 5px solid yellow;">

                    <h6>Pending Fees</h6>

                    <h4 class="text-danger">₹ {{ $pendingFees ?? 0 }}</h4>

                </div>

            </div>


            <div class="col-md-3">

                <div class="card shadow text-center p-3" style="border-left: 5px solid black;">

                    <h6>Deposited Fees</h6>

                    <h4 class="text-success">₹ {{ $depositFees ?? 0 }}</h4>

                </div>

            </div>


            <div class="col-md-3">

                <div class="card shadow text-center p-3" style="border-left: 5px solid blueviolet;">

                    <h6>Total Students</h6>

                    <h4>{{ $totalStudents ?? 0 }}</h4>

                </div>

            </div>

        </div>


        <!-- EXTRA STATS -->

        <div class="row mb-4">

            <div class="col-md-3">

                <div class="card shadow text-center p-3" style="border-left: 5px solid blue;">

                    <h6>All Teachers</h6>

                    <h4>{{ $totalTeachers ?? 0 }}</h4>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card shadow text-center p-3" style="border-left: 5px solid red;">

                    <h6>All Staff</h6>

                    <h4>{{ $totalStaff ?? 0 }}</h4>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card shadow text-center p-3" style="border-left: 5px solid greenyellow;">

                    <h6>All Courses</h6>

                    <h4>{{ $totalCourses ?? 0 }}</h4>

                </div>

            </div>

        </div>


        <!-- GRAPH -->

        <div class="row mt-5">


            <!-- PIE CHART -->

            <div class="col-md-3">

                <div class="card shadow"  style="height: 350px;">

                    <div class="card-body" style="border-right: 5px solid #6a00ff; border-radius: 10px;">

                        <h5 class="mb-3">Fees Status</h5>

                        <canvas id="feesPie"></canvas>

                    </div>

                </div>

            </div>

            <!-- BAR CHART -->

            <div class="col-md-6" style="margin-left: 300px;">

                <div class="card shadow">

                    <div class="card-body" style="border-right: 10px solid green; border-radius: 10px;">

                        <h5 class="mb-3">Fees Collection</h5>

                        <canvas id="feesChart"></canvas>

                    </div>

                </div>

            </div>

        </div>


    </div>


</div>


<script>

    new Chart(document.getElementById('feesChart'),{

        type:'bar',

        data:{
            labels:['Jan','Feb','Mar','Apr','May','Jun'],

            datasets:[{

                label:'Fees Collection',

                data:[12000,15000,10000,20000,17000,25000],

                backgroundColor:'#e91e63'

            }]
        }

    })

</script>


    <script>

        new Chart(document.getElementById('feesPie'),{

        type:'pie',

        data:{
        labels:['Deposited','Pending'],

        datasets:[{

        data:[
        {{ $depositFees ?? 10000 }},
        {{ $pendingFees ?? 8600 }}
        ],

        backgroundColor:[
        '#28a745',
        '#dc3545'
        ]

    }]

    },

        options:{
        responsive:true
    }

    });

</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
