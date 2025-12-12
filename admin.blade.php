<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Admin</title>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <nav class="col-md-3 bg-light sidebar py-4 text-center">
            <h4 class="text-center">Restaurant Admin</h4>

            <ul class="nav flex-column px-3 text-center">
                <li class="nav-item"><a href="" class="nav-link">Dashboard</a></li>
                <li class="nav-item"><a href="" class="nav-link">Categories</a></li>
                <li class="nav-item"><a href="" class="nav-link">Meals</a></li>
            </ul>
            <form action="" method="post">
                @csrf      
                      <button class="btn btn-danger mt-3">LogOut</button>

            </form>

        </nav>

        <!-- Main Content -->
        <main class="col-md-9 py-4">
            @yield('content')
        </main>

    </div><!-- row -->
</div><!-- container-fluid -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
