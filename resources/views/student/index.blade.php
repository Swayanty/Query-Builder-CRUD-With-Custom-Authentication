<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Students List</title>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" crossorigin="anonymous">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="#">Student Management</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" 
          aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <a href="{{ route('student.create') }}" class="btn btn-warning mr-2">Add Student</a>
      </li>
      <li class="nav-item">
        <a href="{{ route('logout') }}" class="btn btn-danger">Logout</a>
      </li>
    </ul>
  </div>
</nav>

<div class="container mt-4">
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <h1 class="mb-3">All Students</h1>

  <table class="table table-bordered">
    <thead class="table-dark">
      <tr>
        <th>#</th>
        <th>Name</th>
        <th>Age</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Address</th>
        <th>Courses</th>
        <th>Interests</th>
        <th>Image</th>
        <th colspan="2">Actions</th>
      </tr>
    </thead>
    <tbody>
      @php $index = 1; @endphp
      @foreach($students as $student)
        <tr>
          <td>{{ $index++ }}</td>
          <td>{{ $student->name }}</td>
          <td>{{ $student->age }}</td>
          <td>{{ $student->email }}</td>
          <td>{{ $student->phone }}</td>
          <td>
            <span class="short-text">{{ Str::limit($student->address, 20) }}</span>
            <span class="full-text d-none">{{ $student->address }}</span>
            @if(strlen($student->address) > 20)
                <a href="javascript:void(0);" class="show-more">Show More</a>
            @endif
          </td>
          <td>{{ implode(', ', json_decode($student->courses)) }}</td>
          <td>{{ implode(', ', json_decode($student->interests)) }}</td>
          <td>
            @if($student->image)
              <img src="{{ asset('uploads/'.$student->image) }}" width="80" height="80">
            @else
              N/A
            @endif
          </td>
          <td>
            <a href="{{ route('student.edit', $student->slug) }}" class="btn btn-warning btn-sm">Edit</a>
          </td>
          <td>
            <a href="{{ route('student.delete', $student->slug) }}" class="btn btn-danger btn-sm"
               onclick="return confirm('Are you sure to delete?')">Delete</a>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <div class="d-flex justify-content-center">
    {{ $students->links('pagination::bootstrap-5') }}
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.show-more').forEach(function(link) {
        link.addEventListener('click', function() {
            const td = this.parentElement;
            td.querySelector('.short-text').classList.toggle('d-none');
            td.querySelector('.full-text').classList.toggle('d-none');

            this.innerText = this.innerText === 'Show More' ? 'Show Less' : 'Show More';
        });
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
