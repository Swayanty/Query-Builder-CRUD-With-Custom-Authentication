<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Edit Student</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" crossorigin="anonymous">
  <style>
    .is-invalid { border: 1px solid red; }
  </style>
</head>
<body>

<div class="container mt-5">
  <h1>Edit Student</h1>

  <form action="{{ route('student.update', $student->slug) }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="form-group">
      <label>Name</label>
      <input type="text" name="name" class="form-control" value="{{ old('name', $student->name) }}">
    </div>

    <div class="form-group">
      <label>Age</label>
      <input type="number" name="age" class="form-control" value="{{ old('age', $student->age) }}">
    </div>

    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" class="form-control" value="{{ old('email', $student->email) }}">
    </div>

    <div class="form-group">
      <label>Phone</label>
      <input type="text" name="phone" class="form-control" value="{{ old('phone', $student->phone) }}">
    </div>

    <div class="form-group">
      <label>Address</label>
      <input type="text" name="address" class="form-control" value="{{ old('address', $student->address) }}">
    </div>

    <div class="form-group">
      <label>Courses</label><br>
      @php $studentCourses = json_decode($student->courses) ?? []; @endphp
      @foreach(['PHP','Laravel','MySQL','JavaScript','HTML','CSS'] as $course)
        <label><input type="checkbox" name="courses[]" value="{{ $course }}" {{ in_array($course, $studentCourses) ? 'checked' : '' }}> {{ $course }}</label>
      @endforeach
    </div>

    <div class="form-group">
      <label>Interests</label><br>
      @php $studentInterests = json_decode($student->interests) ?? []; @endphp
      @foreach(['Music','Travel','Coding','Sports','Reading'] as $interest)
        <label><input type="checkbox" name="interests[]" value="{{ $interest }}" {{ in_array($interest, $studentInterests) ? 'checked' : '' }}> {{ $interest }}</label>
      @endforeach
    </div>

    <div class="form-group">
      <label>Image</label>
      <input type="file" name="image" class="form-control">
      @if($student->image)
        <img src="{{ asset('uploads/'.$student->image) }}" width="80" height="80" class="mt-2">
      @endif
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
