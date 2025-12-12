@extends('layouts.admin-layout')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Categories</h1>
    <a href="{{ route('categories.create') }}" class="btn btn-primary">Add Category</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<table class="table table-bordered table-striped">
  <thead>
    <tr>
      <th>Name</th>
      <th>Meals Count</th>
      <th>Actions</th>
    </tr>
  </thead>

  <tbody>
    @forelse($categories as $category)
    <tr>
      <td>{{ $category->name }}</td>
      <td>{{ $category->meals()->count() }}</td>
      <td>
        <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning btn-sm">Edit</a>
        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
        </form>
      </td>
    </tr>
    @empty
    <tr>
        <td colspan="3" class="text-center">No categories found.</td>
    </tr>
    @endforelse
  </tbody>

</table>

@endsection

