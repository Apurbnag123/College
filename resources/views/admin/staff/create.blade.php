
    <div class="container">
        <h2>Add Staff</h2>

        <form action="{{ route('admin.staff.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Staff Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Designation</label>
                <select name="designation" class="form-control">
                    <option value="Accountant">Accountant</option>
                    <option value="Computer Operator">Computer Operator</option>
                    <option value="Clerk">Clerk</option>
                    <option value="Office Assistant">Office Assistant</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Add Staff</button>

            <a href="{{ route('admin.staff.index') }}" class="btn btn-secondary">
                Back
            </a>

        </form>
    </div>

