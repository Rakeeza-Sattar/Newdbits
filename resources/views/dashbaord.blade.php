
@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
</div>

<div class="row">
    <div class="col-xl-3 col-md-6">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="small text-white-50">Total Tenants</div>
                        <div class="h3">{{ $stats['tenants'] }}</div>
                    </div>
                    <i class="bi bi-building" style="font-size: 2rem;"></i>
                </div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="{{ route('tenants.index') }}">View Details</a>
                <div class="small text-white"><i class="bi bi-angle-right"></i></div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card bg-warning text-white mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="small text-white-50">Total Customers</div>
                        <div class="h3">{{ $stats['customers'] }}</div>
                    </div>
                    <i class="bi bi-people" style="font-size: 2rem;"></i>
                </div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="{{ route('customers.index') }}">View Details</a>
                <div class="small text-white"><i class="bi bi-angle-right"></i></div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card bg-success text-white mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="small text-white-50">Total Items</div>
                        <div class="h3">{{ $stats['items'] }}</div>
                    </div>
                    <i class="bi bi-box" style="font-size: 2rem;"></i>
                </div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="{{ route('items.index') }}">View Details</a>
                <div class="small text-white"><i class="bi bi-angle-right"></i></div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card bg-danger text-white mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="small text-white-50">Total Users</div>
                        <div class="h3">{{ $stats['users'] }}</div>
                    </div>
                    <i class="bi bi-person-gear" style="font-size: 2rem;"></i>
                </div>
            </div>
            @role('super-admin')
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="{{ route('users.index') }}">View Details</a>
                <div class="small text-white"><i class="bi bi-angle-right"></i></div>
            </div>
            @endrole
        </div>
    </div>
</div>
@endsection
