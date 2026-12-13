
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">

    <h2>Edit Student Details</h2>

    <form action="{{ url('/update-student/'.$student->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Name:</label>
            <input type="text" name="name" class="form-control"
                   value="{{ $student->name }}" required>
        </div>

        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" class="form-control"
                   value="{{ $student->email }}" required>
        </div>

        <div class="form-group">
            <label>Phone:</label>
            <input type="text" name="phone" class="form-control"
                   value="{{ $student->phone }}">
        </div>

        <div class="form-group">
            <label>Address:</label>
            <textarea name="address" class="form-control" required>{{ $student->address }}</textarea>
        </div>

        <div class="form-group">
            <label>Gender:</label>
            <select name="gender" class="form-control" required>
                <option value="Male" {{ $student->gender == 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ $student->gender == 'Female' ? 'selected' : '' }}>Female</option>
                <option value="Other" {{ $student->gender == 'Other' ? 'selected' : '' }}>Other</option>
            </select>
        </div>

        <div class="form-group">
            <label>Department:</label>
            <input type="text" name="department" class="form-control"
                   value="{{ $student->department }}" required>
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="parttime" value="1"
                   class="form-check-input" id="parttime"
                   {{ $student->parttime ? 'checked' : '' }}>
            <label class="form-check-label" for="parttime">
                Part-time Student
            </label>
        </div>

        <div class="form-group">
            <label>Joined Date:</label>
            <input type="date" name="joined_date" class="form-control"
                   value="{{ $student->joined_date }}" required>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('home') }}" class="btn btn-secondary">Cancel</a>

    </form>

</div>

</body>
</html>
