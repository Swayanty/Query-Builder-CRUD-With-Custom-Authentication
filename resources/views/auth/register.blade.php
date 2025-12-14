<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Register</title>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" crossorigin="anonymous">
</head>
<body>
<div class="container mt-5">

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<h2>Register</h2>

<form method="POST" action="{{ route('register.submit') }}">
    @csrf
  <div class="form-row">
    <div class="form-group col-md-6">
      <label for="inputName">Name</label>
      <input type="text" name="name" class="form-control" id="inputName" placeholder="Enter your name" required>
    </div>
    <div class="form-group col-md-6">
      <label for="inputEmail">Email</label>
      <input type="email" name="email" class="form-control" id="inputEmail" placeholder="Enter your email" required>
    </div>
  </div>

  <div class="form-row">
    <div class="form-group col-md-6">
      <label for="inputPassword">Password</label>
      <input type="password" name="password" class="form-control" id="inputPassword" placeholder="Enter password" required>
    </div>
    <div class="form-group col-md-6">
      <label for="inputPasswordConfirm">Confirm Password</label>
      <input type="password" name="password_confirmation" class="form-control" id="inputPasswordConfirm" placeholder="Confirm password" required>
    </div>
  </div>

  <button type="submit" class="btn btn-primary">Register</button>
</form>

<p class="mt-3">Already have an account? <a href="{{ route('login') }}">Login</a></p>

</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
