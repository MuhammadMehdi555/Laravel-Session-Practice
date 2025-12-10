<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f1f3f5;
        }
        .box {
            max-width: 550px;
            margin: 8vh auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
    </style>
</head>
<body>
        <x-success/>
<div class="box">
    <h2 class="text-center mb-4">Welcome to {{$user->name}}</h2>



    <div class="mb-4">
        <label class="form-label"><strong>Your Email:</strong></label>
        <p class="form-control">{{$user->email}}</p> <!-- Static text -->
    </div>

    <div class="d-flex justify-content-end">
        <a href="logout" class="btn btn-danger">Logout</a>
    </div>
</div>

</body>
</html>
