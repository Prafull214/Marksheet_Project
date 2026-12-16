<div class="row g-3">
    <div class="col-md-4">
        <label for="roll_number" class="form-label fw-semibold">Roll Number *</label>
        <input type="text" name="roll_number" id="roll_number"
               value="{{ old('roll_number', $student->roll_number ?? '') }}"
               class="form-control @error('roll_number') is-invalid @enderror" required>
        @error('roll_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-8">
        <label for="name" class="form-label fw-semibold">Student Full Name *</label>
        <input type="text" name="name" id="name"
               value="{{ old('name', $student->name ?? '') }}"
               class="form-control @error('name') is-invalid @enderror" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="father_name" class="form-label fw-semibold">Father's Name *</label>
        <input type="text" name="father_name" id="father_name"
               value="{{ old('father_name', $student->father_name ?? '') }}"
               class="form-control @error('father_name') is-invalid @enderror" required>
        @error('father_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="mother_name" class="form-label fw-semibold">Mother's Name *</label>
        <input type="text" name="mother_name" id="mother_name"
               value="{{ old('mother_name', $student->mother_name ?? '') }}"
               class="form-control @error('mother_name') is-invalid @enderror" required>
        @error('mother_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="dob" class="form-label fw-semibold">Date of Birth *</label>
        <input type="date" name="dob" id="dob"
               value="{{ old('dob', isset($student) ? $student->dob->format('Y-m-d') : '') }}"
               class="form-control @error('dob') is-invalid @enderror" required>
        @error('dob')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="gender" class="form-label fw-semibold">Gender *</label>
        <select name="gender" id="gender" class="form-select @error('gender') is-invalid @enderror" required>
            @foreach(['Male', 'Female', 'Other'] as $gender)
                <option value="{{ $gender }}" {{ old('gender', $student->gender ?? 'Male') === $gender ? 'selected' : '' }}>
                    {{ $gender }}
                </option>
            @endforeach
        </select>
        @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="status" class="form-label fw-semibold">Status *</label>
        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
            <option value="active" {{ old('status', $student->status ?? 'active') === 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ old('status', $student->status ?? 'active') === 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="class_name" class="form-label fw-semibold">Class *</label>
        <input type="text" name="class_name" id="class_name"
               value="{{ old('class_name', $student->class_name ?? '10th') }}"
               class="form-control @error('class_name') is-invalid @enderror" required>
        @error('class_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="section" class="form-label fw-semibold">Section *</label>
        <input type="text" name="section" id="section"
               value="{{ old('section', $student->section ?? 'A') }}"
               class="form-control @error('section') is-invalid @enderror" required>
        @error('section')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
