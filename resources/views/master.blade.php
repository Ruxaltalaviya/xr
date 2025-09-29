<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My App')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light px-4">
        <a class="navbar-brand" href="#">Welcome, {{ auth()->user()->name ?? 'Guest' }}!</a>
        <div class="collapse navbar-collapse">
            <form class="d-flex ms-auto me-3" role="search" onsubmit="return false;" autocomplete="off">
                <input id="search" class="form-control me-2" type="text" placeholder="Search students...">
            </form>


            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger">Logout</button>
                </form>
            @endauth
        </div>
    </nav>

    <!-- Page Content -->
    <div class="container mt-4">
        @yield('content')
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#search').on('keyup', function () {
                let query = $(this).val();

                if (query.length > 0) {
                    $.ajax({
                        url: "{{ route('students.search') }}",
                        type: "GET",
                        data: { query: query },
                        success: function (data) {
                            let results = '';
                            if (data.length > 0) {
                                data.forEach((student, index) => {
                                    results += `
                                <tr>
                                    <td>${index + 1}</td>
                                    <td>${student.name}</td>
                                    <td>${student.email}</td>
                                    <td>${student.age}</td>
                                    <td>${student.course}</td>
                                    <td>
                                        <a href="/student/edit/${student.id}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="/student/delete/${student.id}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure you want to delete this student?');">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            `;
                                });
                            } else {
                                results = `<tr><td colspan="6" class="text-center">No results found</td></tr>`;
                            }
                            $('#search-results tbody').html(results); // ✅ Only update tbody
                        }
                    });
                } else {
                    // If input is cleared, reload full page
                    location.reload();
                }
            });
        });

    </script>

</body>

</html>