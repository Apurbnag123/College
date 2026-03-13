

    <div class="container">

        <h3>Edit Staff</h3>

        <form action="{{ route('admin.staff.update',$staff->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" value="{{ $staff->name }}" class="form-control">
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" value="{{ $staff->email }}" class="form-control">
            </div>

            <div class="mb-3">
                <label>Phone</label>
                <input type="text" name="phone" value="{{ $staff->phone }}" class="form-control">
            </div>

            <button class="btn btn-primary">
                Update Staff
            </button>

        </form>

    </div>

