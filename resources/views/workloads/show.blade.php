@extends('layouts.app')

@section('title', $workload->faculty_name . ' — Workload Details')

@section('content')
    @php
        $courses = $workload->courseItems();
        $level = $workload->workloadLevel();
    @endphp

    <div class="page-header">
        <div>
            <div style="display: flex; align-items: center; gap: 0.6rem; flex-wrap: wrap; margin-bottom: 0.35rem;">
                <span class="badge badge-neutral mono-code">{{ $workload->employee_id }}</span>
                <span class="badge badge-{{ $level['variant'] }}">{{ $level['label'] }}</span>
            </div>
            <h1 class="page-title">{{ $workload->faculty_name }}</h1>
            <p class="page-subtitle">{{ $workload->department }} &middot; {{ $workload->semester }} {{ $workload->academic_year }}</p>
        </div>

        <div class="nav-actions">
            <a href="{{ route('workloads.index') }}" class="btn btn-secondary">&larr; Back to List</a>
            <a href="{{ route('workloads.edit', $workload) }}" class="btn btn-primary">Edit Record</a>
            <form
                method="POST"
                action="{{ route('workloads.destroy', $workload) }}"
                data-confirm-delete
                data-confirm-name="{{ $workload->faculty_name }}"
                style="display: inline;"
            >
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger-outline">Delete</button>
            </form>
        </div>
    </div>

    <div class="card" style="margin-bottom: 1.25rem;">
        <div class="card-body">
            <div class="detail-grid">
                <div class="detail-item">
                    <div class="detail-label">Faculty Name</div>
                    <div class="detail-value">{{ $workload->faculty_name }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Employee ID</div>
                    <div class="detail-value mono-code">{{ $workload->employee_id }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Department</div>
                    <div class="detail-value">{{ $workload->department }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Teaching Hours</div>
                    <div class="detail-value" style="font-variant-numeric: tabular-nums;">
                        {{ $workload->formattedTeachingHours() }} hours / week
                    </div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Semester</div>
                    <div class="detail-value">{{ $workload->semester }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Academic Year</div>
                    <div class="detail-value">{{ $workload->academic_year }}</div>
                </div>
            </div>

            <div style="margin-top: 1.35rem; padding-top: 1.25rem; border-top: 1px solid var(--border-color);">
                <div class="detail-label" style="margin-bottom: 0.65rem;">Assigned Courses ({{ count($courses) }})</div>
                @if (count($courses) > 0)
                    <div class="course-pills" style="gap: 0.5rem;">
                        @foreach ($courses as $course)
                            <span class="course-pill" style="font-size: 0.9rem; padding: 0.35rem 0.7rem;">
                                {{ $course }}
                            </span>
                        @endforeach
                    </div>
                @else
                    <p style="margin: 0;">{{ $workload->assigned_courses }}</p>
                @endif
            </div>

            <div style="margin-top: 1.35rem; padding-top: 1rem; border-top: 1px solid var(--border-color); display: flex; justify-content: space-between; flex-wrap: wrap; gap: 0.75rem;" class="form-hint">
                <span>Created: {{ $workload->created_at?->format('M d, Y h:i A') }}</span>
                <span>Last Updated: {{ $workload->updated_at?->format('M d, Y h:i A') }}</span>
            </div>
        </div>
    </div>
@endsection
