<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Students</title>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-4">

    <div class="bg-dark p-3">
        <h3 class="text-white">Registered Students</h3>
    </div>

    <div class="mt-4">

        @if(session('message'))
            <div class="alert alert-success">
                {{ session('message') }}
            </div>
        @endif

        <a href="{{ route('home') }}" class="btn btn-success mb-3">
            + Add New Student
        </a>

        <div class="card">

            <div class="card-header bg-info">
                <h4>Student List</h4>
            </div>

            <div class="card-body">

                <table class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Joined Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($students as $student)

                            <tr>
                                <td>{{ $student->id }}</td>

                                <td>{{ $student->name }}</td>

                                <td>{{ $student->email }}</td>

                                <td>{{ $student->joined_date }}</td>

                                <td>
                                    <a href="{{ url('/edit-student/'.$student->id) }}"
                                       class="btn btn-primary btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ url('/delete-student/'.$student->id) }}"
                                          method="POST"
                                          style="display:inline;">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure?')">
                                            Delete
                                        </button>

                                    </form>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center">
                                    No Students Registered Yet!
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>
        </div>

    </div>

</div>

</body>
</html>