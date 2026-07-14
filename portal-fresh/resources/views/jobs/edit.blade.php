@extends('layouts.app')

@section('title', 'Edit Job — ' . $job->title)

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-warning text-dark py-3">
                    <h4 class="mb-0"><i class="bi bi-pencil me-2"></i>Edit Job Listing</h4>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('jobs.update', $job) }}" method="POST">
                        @csrf @method('PUT')

                        <div class="row g-3">
                            <div class="col-12">
                                <label for="title" class="form-label fw-semibold">Job Title *</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror"
                                       id="title" name="title" value="{{ old('title', $job->title) }}" required />
                                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="type" class="form-label fw-semibold">Job Type *</label>
                                <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                    @foreach(['full-time','part-time','contract','internship','remote'] as $t)
                                        <option value="{{ $t }}" {{ old('type', $job->type) === $t ? 'selected' : '' }}>
                                            {{ ucfirst(str_replace('-',' ',$t)) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="category" class="form-label fw-semibold">Category *</label>
                                <select class="form-select @error('category') is-invalid @enderror" id="category" name="category" required>
                                    @foreach(['Technology','Finance','Healthcare','Education','Marketing','Engineering','Design','Sales','HR','Other'] as $cat)
                                        <option value="{{ $cat }}" {{ old('category', $job->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                    @endforeach
                                </select>
                                @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="location" class="form-label fw-semibold">Location *</label>
                                <input type="text" class="form-control @error('location') is-invalid @enderror"
                                       id="location" name="location" value="{{ old('location', $job->location) }}" required />
                                @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="salary_range" class="form-label fw-semibold">Salary Range</label>
                                <input type="text" class="form-control @error('salary_range') is-invalid @enderror"
                                       id="salary_range" name="salary_range" value="{{ old('salary_range', $job->salary_range) }}" />
                                @error('salary_range') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="status" class="form-label fw-semibold">Status *</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="active" {{ old('status', $job->status) === 'active' ? 'selected' : '' }}>Active (Hiring)</option>
                                    <option value="closed" {{ old('status', $job->status) === 'closed' ? 'selected' : '' }}>Closed</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="deadline" class="form-label fw-semibold">Application Deadline</label>
                                <input type="date" class="form-control @error('deadline') is-invalid @enderror"
                                       id="deadline" name="deadline"
                                       value="{{ old('deadline', $job->deadline ? $job->deadline->format('Y-m-d') : '') }}" />
                                @error('deadline') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label for="description" class="form-label fw-semibold">Job Description *</label>
                                <textarea class="form-control @error('description') is-invalid @enderror"
                                          id="description" name="description" rows="6">{{ old('description', $job->description) }}</textarea>
                                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label for="requirements" class="form-label fw-semibold">Requirements *</label>
                                <textarea class="form-control @error('requirements') is-invalid @enderror"
                                          id="requirements" name="requirements" rows="5">{{ old('requirements', $job->requirements) }}</textarea>
                                @error('requirements') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12 d-flex gap-2">
                                <button type="submit" class="btn btn-warning btn-lg fw-semibold">
                                    <i class="bi bi-save me-2"></i>Save Changes
                                </button>
                                <a href="{{ route('jobs.show', $job) }}" class="btn btn-outline-secondary btn-lg">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
