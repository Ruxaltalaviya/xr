@extends('master')
@section('content')

  @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

  @endif

  <div class="container mt-4">
    <div class="d-flex justify-content-end mb-3">
      <a href="{{ route('student.create') }}" class="btn btn-primary">Add Student</a>
    </div>
    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle" id="search-results">
        <thead class="table-dark">
          <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>age</th>
            <th>course</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <!-- Loop students -->
          @foreach($students as $student)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td>{{ $student->name }}</td>
              <td>{{ $student->email }}</td>
              <td>{{ $student->age }}</td>
              <td>{{ $student->course }}</td>
              <td>
                <a href="{{ route('student.edit', $student->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('student.delete', $student->id) }}" method="POST" class="d-inline">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm"
                    onclick="return confirm('Are you sure you want to delete this student?');">
                    Delete
                  </button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
  <div class="d-flex justify-content-center">
    {{ $students->links() }}
</div>


@endsection