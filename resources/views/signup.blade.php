<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
        }
        .card {
            max-width: 420px;
            margin: 7vh auto;
            border-radius: 12px;
        }
    </style>
</head>
<body>
     <x-success/>
<div class="card shadow-sm">
    <div class="card-body p-4">
        <h4 class="text-center mb-3">Create Account</h4>

        <form method="post" action="signup-submit">
            @csrf
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" value="{{old('name')}}" placeholder="Enter your name">
                <x-validate field='name'/>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" value="{{old('email')}}" placeholder="example@gmail.com">
                <x-validate field='email'/>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter password">
                <x-validate field='password'/>
            </div>

            <div class="d-grid mt-3">
                <button class="btn btn-primary" type="submit">Sign Up</button>
            </div>

            <p class="text-center mt-3 mb-0">
                Already have an account? <a href="{{route('login')}}">Login</a>
            </p>
        </form>
    </div>
</div>

</body>
</html>
