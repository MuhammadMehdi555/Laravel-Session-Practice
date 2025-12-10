<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
        }
        .card {
            max-width: 420px;
            margin: 8vh auto;
            border-radius: 12px;
        }
    </style>
</head>
<body>
<x-success/>
<div class="card shadow-sm">
    <div class="card-body p-4">
        <h4 class="text-center mb-3">Login</h4>

        <form method="post" action="login-submit">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" value="{{old('email')}}" name="email" class="form-control" placeholder="example@gmail.com">
                <x-validate field="email"/>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter password">
                <x-validate field="password"/>

            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-success">Login</button>
            </div>

            <p class="text-center mt-3 mb-0">
                Don't have an account? <a href="{{route('signup')}}">Sign Up</a>
            </p>
        </form>
    </div>
</div>

</body>
</html>
