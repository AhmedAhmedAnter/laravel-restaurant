<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Restaurant</title>
<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.
min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">🍽️ Restaurant</a>
        <div class="ms-auto">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary me-2">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">Login</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Create Account</a>
            @endauth
        </div>
    </div>
</nav>

<div class="container">
<h2 class="text-center my-4">Our Menu</h2>
<div class="text-center mb-4">
@foreach($categories as $category)
<a href="{{ route('category.filter', $category->id) }}" class="btn
btn-outline-dark m-1">
{{ $category->name }}
</a>
@endforeach

<a href="{{ route('home') }}" class="btn btn-outline-secondary m-
1">Show All</a>

</div>
<div class="row">
@forelse($meals as $meal)
<div class="col-md-4 mb-4">
<div class="card h-100">
@if($meal->image)

<img src="{{ asset('storage/' . $meal->image) }}" class="card-
img-top" alt="{{ $meal->name }}">

@endif

<div class="card-body">
<h5 class="card-title">{{ $meal->name }}</h5>
<p class="card-text">{{ Str::limit($meal->description, 100)
}}</p>
<p class="fw-bold">${{ number_format($meal->price, 2)
}}</p>
<p class="text-muted">Category: {{ $meal->category->name
}}</p>
</div>
</div><!-- card -->
</div> <!-- col -->
@empty
<p class="text-center">No meals available for this category.</p>
@endforelse
</div><!-- row -->
</div> <!-- container -->
</body>
</html>