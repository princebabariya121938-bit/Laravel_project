@extends('layouts.app')

@section('title', 'Faculty Workloads — Faculty Workload Management System')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Faculty Workload Directory</h1>
            <p class="page-subtitle">Track assigned courses, weekly teaching hours, and term allocations across departments.</p>
        </div>
        <a href="{{ route('workloads.create') }}" class="btn btn-primary">
            + Add Workload Record
        </a>
    </div>

    <section class="stats-grid" aria-label="Workload Summary">
        <div class="stat-card">
            <div class="stat-label">{{ $hasActiveFilters ? 'Matching Records' : 'Total Workload Records' }}</div>
            <div class="stat-value">{{ $summary['total_records'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Teaching Hours</div>
            <div class="stat-value">{{ rtrim(rtrim(number_format($summary['total_hours'], 2, '.', ''), '0'), '.') }} hrs</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Average Hours / Record</div>
            <div class="stat-value">{{ number_format($summary['average_hours'], 1) }} hrs</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Departments Covered</div>
            <div class="stat-value">{{ $summary['department_count'] }}</div>
        </div>
    </section>

    <section class="card" style="margin-bottom: 1.25rem;" aria-label="Search and Filter Workloads">
        <div class="card-body">
            <form method="GET" action="{{ route('workloads.index') }}" class="filter-grid">
                <div class="form-field">
                    <label for="filter_faculty_name" class="form-label">Faculty Name</label>
                    <input
                        type="search"
                        id="filter_faculty_name"
                        name="faculty_name"
                        class="form-control"
                        value="{{ $filters['faculty_name'] ?? '' }}"
                        placeholder="Search faculty name..."
                    >
                </div>

                <div class="form-field">
                    <label for="filter_department" class="form-label">Department</label>
                    <select id="filter_department" name="department" class="form-control">
                        <option value="">All Departments</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department }}" @selected(($filters['department'] ?? '') === $department)>
                                {{ $department }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-field">
                    <label for="filter_semester" class="form-label">Semester</label>
                    <select id="filter_semester" name="semester" class="form-control">
                        <option value="">All Semesters</option>
                        @foreach ($semesters as $semester)
                            <option value="{{ $semester }}" @selected(($filters['semester'] ?? '') === $semester)>
                                {{ $semester }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-field">
                    <label for="filter_academic_year" class="form-label">Academic Year</label>
                    <select id="filter_academic_year" name="academic_year" class="form-control">
                        <option value="">All Academic Years</option>
                        @foreach ($academicYears as $year)
                            <option value="{{ $year }}" @selected(($filters['academic_year'] ?? '') === $year)>
                                {{ $year }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-field" style="flex-direction: row; align-items: center; gap: 0.5rem;">
                    <button type="submit" class="btn btn-primary" style="flex: 1;">
                        Search / Filter
                    </button>
                    @if ($hasActiveFilters)
                        <a href="{{ route('workloads.index') }}" class="btn btn-secondary">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </section>

    <section class="card" aria-label="Faculty Workload Records">
        @if ($workloads->isEmpty())
            <div class="empty-state">
                @if ($hasActiveFilters)
                    <h3>No workload records match your filters</h3>
                    <p>Try adjusting the faculty name search or clearing one or more filter selections.</p>
                    <a href="{{ route('workloads.index') }}" class="btn btn-secondary">Clear All Filters</a>
                @else
                    <h3>No faculty workload records yet</h3>
                    <p>Start by adding the first faculty workload assignment.</p>
                    <a href="{{ route('workloads.create') }}" class="btn btn-primary">+ Add Workload Record</a>
                @endif
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Faculty</th>
                            <th>Department</th>
                            <th>Assigned Courses</th>
                            <th>Teaching Hours</th>
                            <th>Semester &amp; Year</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($workloads as $workload)
                            @php
                                $courses = $workload->courseItems();
                                $level = $workload->workloadLevel();
                            @endphp
                            <tr>
                                <td>
                                    <div class="faculty-name-cell">
                                        <a href="{{ route('workloads.show', $workload) }}">{{ $workload->faculty_name }}</a>
                                    </div>
                                    <div style="margin-top: 0.25rem;">
                                        <span class="badge badge-neutral mono-code">{{ $workload->employee_id }}</span>
                                    </div>
                                </td>
                                <td>{{ $workload->department }}</td>
                                <td>
                                    <div class="course-pills">
                                        @foreach (array_slice($courses, 0, 3) as $course)
                                            <span class="course-pill">{{ $course }}</span>
                                        @endforeach
                                        @if (count($courses) > 3)
                                            <span class="badge badge-neutral">+{{ count($courses) - 3 }} more</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div style="font-weight: 700; font-variant-numeric: tabular-nums;">
                                        {{ $workload->formattedTeachingHours() }} hrs/wk
                                    </div>
                                    <div style="margin-top: 0.25rem;">
                                        <span class="badge badge-{{ $level['variant'] }}">{{ $level['label'] }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-weight: 600;">{{ $workload->semester }}</div>
                                    <div class="form-hint">{{ $workload->academic_year }}</div>
                                </td>
                                <td>
                                    <div class="row-actions">
                                        <a href="{{ route('workloads.show', $workload) }}" class="btn btn-secondary btn-sm">View</a>
                                        <a href="{{ route('workloads.edit', $workload) }}" class="btn btn-secondary btn-sm">Edit</a>
                                        <form
                                            method="POST"
                                            action="{{ route('workloads.destroy', $workload) }}"
                                            data-confirm-delete
                                            data-confirm-name="{{ $workload->faculty_name }}"
                                            style="display: inline;"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger-outline btn-sm">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $workloads->links('vendor.pagination.clean') }}
        @endif
    </section>
@endsection
