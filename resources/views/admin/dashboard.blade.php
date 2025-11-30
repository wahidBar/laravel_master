@extends('admin.layouts.main')

@section('content')
<div class="admin-box">
    <h3 class="mb-3">Admin Dashboard</h3>

    <p>Welcome, <strong>{{ auth()->user()->name }}</strong>.</p>
</div>
@endsection

