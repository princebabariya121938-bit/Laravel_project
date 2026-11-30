@extends('layouts.app')

@section('title', 'Add Faculty Workload — Faculty Workload Management System')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Add Faculty Workload</h1>
            <p class="page-subtitle">Record a faculty member's assigned courses and teaching hours for a semester.</p>
        </div>
        <a href="{{ route('workloads.index') }}" class="btn btn-secondary">
            &larr; Back to Directory
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('workloads.store') }}">
                @csrf
                @include('workloads._form', ['submitLabel' => 'Save Workload Record'])
            </form>
        </div>
    </div>
@endsection
