@extends('layouts.app')

@section('title', 'Edit Workload: ' . $workload->faculty_name . ' — Faculty Workload Management System')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit Faculty Workload</h1>
            <p class="page-subtitle">
                Updating record for <strong>{{ $workload->faculty_name }}</strong>
                (<span class="mono-code">{{ $workload->employee_id }}</span>)
            </p>
        </div>
        <a href="{{ route('workloads.show', $workload) }}" class="btn btn-secondary">
            &larr; View Details
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('workloads.update', $workload) }}">
                @csrf
                @method('PUT')
                @include('workloads._form', ['workload' => $workload, 'submitLabel' => 'Update Workload Record'])
            </form>
        </div>
    </div>
@endsection
