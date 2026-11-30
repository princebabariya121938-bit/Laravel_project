@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <p class="alert-title">Please fix the following validation errors before saving:</p>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-grid">
    <div class="form-field">
        <label for="faculty_name" class="form-label">
            Faculty Name <span class="required-mark" aria-hidden="true">*</span>
        </label>
        <input
            type="text"
            id="faculty_name"
            name="faculty_name"
            class="form-control @error('faculty_name') is-invalid @enderror"
            value="{{ old('faculty_name', $workload->faculty_name ?? '') }}"
            placeholder="e.g., Dr. Aarav Mehta"
            required
            minlength="2"
            maxlength="150"
            @error('faculty_name') aria-invalid="true" aria-describedby="faculty_name_error" @enderror
        >
        @error('faculty_name')
            <span id="faculty_name_error" class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-field">
        <label for="employee_id" class="form-label">
            Employee ID <span class="required-mark" aria-hidden="true">*</span>
        </label>
        <input
            type="text"
            id="employee_id"
            name="employee_id"
            class="form-control mono-code @error('employee_id') is-invalid @enderror"
            value="{{ old('employee_id', $workload->employee_id ?? '') }}"
            placeholder="e.g., FAC-1001"
            required
            minlength="2"
            maxlength="50"
            pattern="[A-Za-z0-9\-_]+"
            @error('employee_id') aria-invalid="true" aria-describedby="employee_id_error" @enderror
        >
        <span class="form-hint">Use letters, numbers, hyphens, or underscores.</span>
        @error('employee_id')
            <span id="employee_id_error" class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-field">
        <label for="department" class="form-label">
            Department <span class="required-mark" aria-hidden="true">*</span>
        </label>
        <input
            type="text"
            id="department"
            name="department"
            list="department-options"
            class="form-control @error('department') is-invalid @enderror"
            value="{{ old('department', $workload->department ?? '') }}"
            placeholder="e.g., Computer Science"
            required
            minlength="2"
            maxlength="120"
            @error('department') aria-invalid="true" aria-describedby="department_error" @enderror
        >
        <datalist id="department-options">
            @foreach ($suggestedDepartments as $dept)
                <option value="{{ $dept }}">
            @endforeach
        </datalist>
        @error('department')
            <span id="department_error" class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-field">
        <label for="teaching_hours" class="form-label">
            Teaching Hours (Weekly) <span class="required-mark" aria-hidden="true">*</span>
        </label>
        <input
            type="number"
            id="teaching_hours"
            name="teaching_hours"
            class="form-control @error('teaching_hours') is-invalid @enderror"
            value="{{ old('teaching_hours', isset($workload) ? $workload->formattedTeachingHours() : '') }}"
            placeholder="e.g., 14.5"
            required
            min="0.5"
            max="100"
            step="0.5"
            @error('teaching_hours') aria-invalid="true" aria-describedby="teaching_hours_error" @enderror
        >
        <span class="form-hint">Enter hours between 0.5 and 100 (supports 0.5 increments).</span>
        @error('teaching_hours')
            <span id="teaching_hours_error" class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-field">
        <label for="semester" class="form-label">
            Semester <span class="required-mark" aria-hidden="true">*</span>
        </label>
        <input
            type="text"
            id="semester"
            name="semester"
            list="semester-options"
            class="form-control @error('semester') is-invalid @enderror"
            value="{{ old('semester', $workload->semester ?? '') }}"
            placeholder="e.g., Fall, Spring, Semester 1"
            required
            minlength="2"
            maxlength="50"
            @error('semester') aria-invalid="true" aria-describedby="semester_error" @enderror
        >
        <datalist id="semester-options">
            @foreach ($suggestedSemesters as $sem)
                <option value="{{ $sem }}">
            @endforeach
        </datalist>
        @error('semester')
            <span id="semester_error" class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-field">
        <label for="academic_year" class="form-label">
            Academic Year <span class="required-mark" aria-hidden="true">*</span>
        </label>
        <input
            type="text"
            id="academic_year"
            name="academic_year"
            class="form-control @error('academic_year') is-invalid @enderror"
            value="{{ old('academic_year', $workload->academic_year ?? '') }}"
            placeholder="e.g., 2026-2027"
            required
            maxlength="20"
            pattern="\d{4}(-\d{2,4})?"
            @error('academic_year') aria-invalid="true" aria-describedby="academic_year_error" @enderror
        >
        <span class="form-hint">Format: YYYY-YYYY (e.g., 2026-2027) or YYYY.</span>
        @error('academic_year')
            <span id="academic_year_error" class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-field full-width">
        <label for="assigned_courses" class="form-label">
            Assigned Courses <span class="required-mark" aria-hidden="true">*</span>
        </label>
        <textarea
            id="assigned_courses"
            name="assigned_courses"
            rows="4"
            class="form-control @error('assigned_courses') is-invalid @enderror"
            placeholder="e.g., CS101 - Data Structures, CS302 - Operating Systems, CS408 - Compiler Design"
            required
            minlength="2"
            maxlength="2000"
            @error('assigned_courses') aria-invalid="true" aria-describedby="assigned_courses_error" @enderror
        >{{ old('assigned_courses', $workload->assigned_courses ?? '') }}</textarea>
        <span class="form-hint">Separate multiple courses with commas or new lines.</span>
        @error('assigned_courses')
            <span id="assigned_courses_error" class="field-error">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="form-actions">
    <a href="{{ isset($workload) ? route('workloads.show', $workload) : route('workloads.index') }}" class="btn btn-secondary">
        Cancel
    </a>
    <button type="submit" class="btn btn-primary">
        {{ $submitLabel }}
    </button>
</div>
