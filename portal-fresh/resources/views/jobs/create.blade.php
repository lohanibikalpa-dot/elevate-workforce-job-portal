@extends('layouts.app')

@section('title', 'Post a New Job — Elevate Workforce Solutions')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white py-3">
                    <h4 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Post a New Job</h4>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('jobs.store') }}" method="POST">
                        @csrf

                        <div class="row g-3">
                            <div class="col-12">
                                <label for="title" class="form-label fw-semibold">Job Title *</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror"
                                       id="title" name="title" value="{{ old('title') }}"
                                       placeholder="e.g. Senior Software Engineer" required />
                                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="type" class="form-label fw-semibold">Job Type *</label>
                                <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                    <option value="">— Select Type —</option>
                                    @foreach(['full-time','part-time','contract','internship','remote'] as $t)
                                        <option value="{{ $t }}" {{ old('type') === $t ? 'selected' : '' }}>
                                            {{ ucfirst(str_replace('-',' ',$t)) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="category" class="form-label fw-semibold">Category *</label>
                                <select class="form-select @error('category') is-invalid @enderror" id="category" name="category" required>
                                    <option value="">— Select Category —</option>
                                    @foreach(['Technology','Finance','Healthcare','Education','Marketing','Engineering','Design','Sales','HR','Other'] as $cat)
                                        <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                    @endforeach
                                </select>
                                @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="location" class="form-label fw-semibold">Location *</label>
                                <input type="text" class="form-control @error('location') is-invalid @enderror"
                                       id="location" name="location" value="{{ old('location') }}"
                                       placeholder="e.g. Kathmandu, Nepal" required />
                                @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="salary_range" class="form-label fw-semibold">Salary Range</label>
                                <input type="text" class="form-control @error('salary_range') is-invalid @enderror"
                                       id="salary_range" name="salary_range" value="{{ old('salary_range') }}"
                                       placeholder="e.g. NPR 50,000 – 80,000/month" />
                                @error('salary_range') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="deadline" class="form-label fw-semibold">Application Deadline</label>
                                <input type="date" class="form-control @error('deadline') is-invalid @enderror"
                                       id="deadline" name="deadline" value="{{ old('deadline') }}"
                                       min="{{ now()->addDay()->format('Y-m-d') }}" />
                                @error('deadline') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label for="description" class="form-label fw-semibold">Job Description *</label>
                                <textarea class="form-control @error('description') is-invalid @enderror"
                                          id="description" name="description" rows="6"
                                          placeholder="Describe the role, responsibilities, and what makes this a great opportunity...">{{ old('description') }}</textarea>
                                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label for="requirements" class="form-label fw-semibold">Requirements *</label>
                                <textarea class="form-control @error('requirements') is-invalid @enderror"
                                          id="requirements" name="requirements" rows="5"
                                          placeholder="List qualifications, skills, experience required...">{{ old('requirements') }}</textarea>
                                @error('requirements') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12 d-flex gap-2">
                                <button type="submit" class="btn btn-primary btn-lg fw-semibold">
                                    <i class="bi bi-send me-2"></i>Publish Job
                                </button>
                                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-lg">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
