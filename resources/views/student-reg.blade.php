<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-4">

    <div class="bg-dark p-3">
        <h3 class="text-white">Student Registration Form</h3>
    </div>

    <div class="card mt-4">
        <div class="card-header bg-info">
            <h3>Registration</h3>
        </div>

        <div class="card-body">

            <form action="{{ url('/add-student') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Name:</label>
                    <input type="text" class="form-control" name="name" required>
                </div>

                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" class="form-control" name="email" required>
                </div>

                <div class="form-group">
                    <label>Phone:</label>
                    <input type="tel" class="form-control" name="phone" required>
                </div>

                <div class="form-group">
                    <label>Address:</label>
                    <textarea class="form-control" name="address" rows="3" required></textarea>
                </div>

                <div class="form-group">
                    <label>Gender:</label>
                    <select class="form-control" name="gender" required>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Department:</label>
                    <input type="text" class="form-control" name="department" required>
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" class="form-check-input" name="parttime" value="1">
                    <label class="form-check-label">Part-time Student</label>
                </div>

                <div class="form-group">
                    <label>Joined Date:</label>
                    <input type="date" class="form-control" name="joined_date" required>
                </div>

                <button type="submit" class="btn btn-dark">
                    Register Student
                </button>

            </form>

        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('students.index') }}" class="btn btn-primary">
            View Registered Students
        </a>
    </div>

</div>

</body>
</html>