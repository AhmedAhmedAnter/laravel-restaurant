@extends('layouts.admin-layout')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Meals</h1>
    <a href="{{ route('meals.create') }}" class="btn btn-primary">Add Meal</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
  <thead>
    <tr>
      <th>Image</th>
      <th>Name</th>
      <th>Category</th>
      <th>Description</th>
      <th>Price</th>
      <th>Actions</th>
    </tr>
  </thead>

  <tbody>
    @forelse($meals as $meal)
    <tr>
      <td>
        @if($meal->image)
          <img src="{{ asset('storage/' . $meal->image) }}" alt="{{ $meal->name }}" 
               style="width: 60px; height: 60px; object-fit: cover;">
        @else
          <span class="text-muted">No image</span>
        @endif
      </td>
      <td>{{ $meal->name }}</td>
      <td>{{ $meal->category->name ?? 'N/A' }}</td>
      <td>{{ Str::limit($meal->description, 50) }}</td>
      <td>${{ number_format($meal->price, 2) }}</td>
      <td>
        <a href="{{ route('meals.edit', $meal->id) }}" class="btn btn-warning btn-sm">Edit</a>
        <form action="{{ route('meals.destroy', $meal->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
        </form>
      </td>
    </tr>
    @empty
    <tr>
        <td colspan="6" class="text-center">No meals found.</td>
    </tr>
    @endforelse
  </tbody>

</table>

@endsection
