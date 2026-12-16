<div class="row g-3">
    <div class="col-md-4">
        <label for="code" class="form-label fw-semibold">Subject Code *</label>
        <input type="text" name="code" id="code"
               value="{{ old('code', $subject->code ?? '') }}"
               class="form-control @error('code') is-invalid @enderror" placeholder="e.g. ENG101" required>
        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-8">
        <label for="name" class="form-label fw-semibold">Subject Name *</label>
        <input type="text" name="name" id="name"
               value="{{ old('name', $subject->name ?? '') }}"
               class="form-control @error('name') is-invalid @enderror" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="max_marks" class="form-label fw-semibold">Max Marks *</label>
        <input type="number" name="max_marks" id="max_marks" min="10" max="500"
               value="{{ old('max_marks', $subject->max_marks ?? 100) }}"
               class="form-control @error('max_marks') is-invalid @enderror" required>
        @error('max_marks')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="passing_marks" class="form-label fw-semibold">Passing Marks *</label>
        <input type="number" name="passing_marks" id="passing_marks" min="1" max="500"
               value="{{ old('passing_marks', $subject->passing_marks ?? 33) }}"
               class="form-control @error('passing_marks') is-invalid @enderror" required>
        @error('passing_marks')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 d-flex align-items-end">
        <div class="form-check mb-2">
            <input type="checkbox" class="form-check-input" name="is_active" id="is_active" value="1"
                   {{ old('is_active', $subject->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="is_active">Active in Marksheet</label>
        </div>
    </div>
</div>
