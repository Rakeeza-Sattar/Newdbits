
@extends('layouts.admin')

@section('title', 'Tenants')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Tenants</h1>
    <a href="{{ route('tenants.create') }}" class="btn btn-primary">Add New Tenant</a>
</div>

<div class="table-responsive">
    <table class="table table-striped table-sm">
        <thead>
            <tr>
                <th>ID</th>
                <th>Business Name</th>
                <th>Province</th>
                <th>NTC/CNIC</th>
                <th>Business Type</th>
                <th>City</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tenants as $tenant)
            <tr>
                <td>{{ $tenant->id }}</td>
                <td>{{ $tenant->business_name }}</td>
                <td>{{ $tenant->province }}</td>
                <td>{{ $tenant->ntc_cnic }}</td>
                <td>{{ $tenant->business_type }}</td>
                <td>{{ $tenant->business_city }}</td>
                <td>
                    <a href="{{ route('tenants.show', $tenant) }}" class="btn btn-sm btn-info">View</a>
                    <a href="{{ route('tenants.edit', $tenant) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('tenants.destroy', $tenant) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{ $tenants->links() }}
@endsection
