<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <a class="navbar-brand" href="#">DailyDo</a>
        <form action="{{ route('logout') }}" method="POST" class="d-flex">
            @csrf
            <button type="submit" class="btn btn-outline-danger">Logout</button>
        </form>
    </div>
</nav>

<div class="container mt-5">
    <h1>Welcome, {{ auth()->user()->first_name }}!</h1>
    <p>You are now logged in. This is your simple dashboard.</p>

    <div class="card mt-4">
        <div class="card-body">
            <h5 class="card-title">Your Info</h5>
            <p class="card-text"><strong>Name:</strong> {{ auth()->user()->name }}</p>
            <p class="card-text"><strong>Email:</strong> {{ auth()->user()->email }}</p>
        </div>
    </div>
</div>
</body>
</html>
