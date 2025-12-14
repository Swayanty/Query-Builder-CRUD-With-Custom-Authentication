<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Add Student</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" crossorigin="anonymous">
  <style>
    .is-invalid { border: 1px solid red; }
  </style>
</head>
<body>

<div class="container mt-5">
  <h1>Add Student</h1>

  <form action="{{ route('student.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="form-group">
      <label>Name</label>
      <input type="text" name="name" class="form-control {{ $errors->first('name') ? 'is-invalid' : '' }}" value="{{ old('name') }}">
      @error('name')<div class="text-danger">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
      <label>Age</label>
      <input type="number" name="age" class="form-control {{ $errors->first('age') ? 'is-invalid' : '' }}" value="{{ old('age') }}">
      @error('age')<div class="text-danger">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" class="form-control {{ $errors->first('email') ? 'is-invalid' : '' }}" value="{{ old('email') }}">
      @error('email')<div class="text-danger">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
      <label>Phone</label>
      <input type="text" name="phone" class="form-control {{ $errors->first('phone') ? 'is-invalid' : '' }}" value="{{ old('phone') }}">
      @error('phone')<div class="text-danger">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
      <label>Address</label>
      <input type="text" name="address" class="form-control {{ $errors->first('address') ? 'is-invalid' : '' }}" value="{{ old('address') }}">
      @error('address')<div class="text-danger">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
      <label>Courses</label><br>
      @php $allCourses = ['PHP','Laravel','MySQL','JavaScript','HTML','CSS']; @endphp
      @foreach($allCourses as $course)
        <label><input type="checkbox" name="courses[]" value="{{ $course }}"> {{ $course }}</label>
      @endforeach
      @error('courses')<div class="text-danger">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
      <label>Interests</label><br>
      @php $allInterests = ['Music','Travel','Coding','Sports','Reading']; @endphp
      @foreach($allInterests as $interest)
        <label><input type="checkbox" name="interests[]" value="{{ $interest }}"> {{ $interest }}</label>
      @endforeach
      @error('interests')<div class="text-danger">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
      <label>Image</label>
      <input type="file" name="image" class="form-control {{ $errors->first('image') ? 'is-invalid' : '' }}">
      @error('image')<div class="text-danger">{{ $message }}</div>@enderror
    </div>

    <button type="submit" class="btn btn-primary">Submit</button>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
