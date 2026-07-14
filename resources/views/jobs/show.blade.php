@extends('layouts.app')

@section('title', $job->title . ' — Elevate Workforce Solutions')

@section('content')
<div class="container py-4">
    <div class="row g-4">

        {{-- ============================================================
             MAIN JOB DETAILS
             ============================================================ --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">

                    {{-- Job Header --}}
                    <div class="d-flex align-items-start mb-4">
                        <div class="company-avatar bg-primary text-white rounded me-4 d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:64px;height:64px;font-size:1.8rem;">
                            {{ strtoupper(substr($job->company->name, 0, 1)) }}
                        </div>
                        <div>
                            <h1 class="h3 fw-bold mb-1">{{ $job->title }}</h1>
                            <p class="text-muted mb-2">
                                <a href="#" class="text-decoration-none fw-semibold text-primary">
                                    {{ $job->company->name }}
                                </a>
                                &nbsp;·&nbsp;
                                <i class="bi bi-geo-alt me-1"></i>{{ $job->location }}
                            </p>
                            <div>
                                <span class="badge bg-primary me-1">{{ ucfirst(str_replace('-',' ',$job->type)) }}</span>
                                <span class="badge bg-secondary me-1">{{ $job->category }}</span>
                                @if(!$job->isOpen())
                                    <span class="badge bg-danger">Closed</span>
                                @else
                                    <span class="badge bg-success">Hiring</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <hr />

                    {{-- Description --}}
                    <h5 class="fw-bold mb-3"><i class="bi bi-file-text me-2 text-primary"></i>Job Description</h5>
                    <div class="text-muted mb-4" style="white-space: pre-wrap;">{{ $job->description }}</div>

                    {{-- Requirements --}}
                    <h5 class="fw-bold mb-3"><i class="bi bi-list-check me-2 text-primary"></i>Requirements</h5>
                    <div class="text-muted mb-4" style="white-space: pre-wrap;">{{ $job->requirements }}</div>

                    {{-- Application Form (Jobseeker only) --}}
                    @auth
                        @if(Auth::user()->isJobseeker())
                            <hr />
                            <h5 class="fw-bold mb-3"><i class="bi bi-send me-2 text-primary"></i>Apply for this Job</h5>

                            @if($hasApplied)
                                <div class="alert alert-success">
                                    <i class="bi bi-check-circle-fill me-2"></i>
                                    You have already applied for this position. Check your dashboard for the status.
                                </div>
                            @elseif(!$job->isOpen())
                                <div class="alert alert-warning">
                                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                    This job is no longer accepting applications.
                                </div>
                            @else
                                <form action="{{ route('jobs.apply', $job) }}" method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <div class="mb-3">
                                        <label for="resume" class="form-label fw-semibold">Resume / CV</label>
                                        <input type="file" class="form-control @error('resume') is-invalid @enderror"
                                               id="resume" name="resume" accept=".pdf,.doc,.docx" />
                                        <div class="form-text">Accepted formats: PDF, DOC, DOCX. Max 2MB.</div>
                                        @error('resume')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-4">
                                        <label for="cover_letter" class="form-label fw-semibold">Cover Letter (Optional)</label>
                                        <textarea class="form-control @error('cover_letter') is-invalid @enderror"
                                                  id="cover_letter" name="cover_letter" rows="5"
                                                  placeholder="Why are you the best candidate for this role?...">{{ old('cover_letter') }}</textarea>
                                        @error('cover_letter')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <button type="submit" class="btn btn-primary btn-lg fw-semibold">
                                        <i class="bi bi-send me-2"></i>Submit Application
                                    </button>
                                </form>
                            @endif
                        @endif
                    @else
                        <hr />
                        <div class="text-center py-3">
                            <p class="text-muted mb-3">You must be logged in to apply for this job.</p>
                            <a href="{{ route('login') }}" class="btn btn-primary me-2">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Login to Apply
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-outline-primary">
                                Create Account
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>

        {{-- ============================================================
             SIDEBAR INFO
             ============================================================ --}}
        <div class="col-lg-4">

            {{-- Job Meta Card --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-muted text-uppercase small mb-3">Job Overview</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="d-flex align-items-center mb-3">
                            <i class="bi bi-briefcase text-primary me-3 fs-5"></i>
                            <div>
                                <div class="small text-muted">Job Type</div>
                                <div class="fw-semibold">{{ ucfirst(str_replace('-',' ',$job->type)) }}</div>
                            </div>
                        </li>
                        <li class="d-flex align-items-center mb-3">
                            <i class="bi bi-geo-alt text-primary me-3 fs-5"></i>
                            <div>
                                <div class="small text-muted">Location</div>
                                <div class="fw-semibold">{{ $job->location }}</div>
                            </div>
                        </li>
                        @if($job->salary_range)
                        <li class="d-flex align-items-center mb-3">
                            <i class="bi bi-cash-stack text-primary me-3 fs-5"></i>
                            <div>
                                <div class="small text-muted">Salary</div>
                                <div class="fw-semibold">{{ $job->salary_range }}</div>
                            </div>
                        </li>
                        @endif
                        @if($job->deadline)
                        <li class="d-flex align-items-center mb-3">
                            <i class="bi bi-calendar text-primary me-3 fs-5"></i>
                            <div>
                                <div class="small text-muted">Apply By</div>
                                <div class="fw-semibold {{ $job->deadline->isPast() ? 'text-danger' : '' }}">
                                    {{ $job->deadline->format('M d, Y') }}
                                </div>
                            </div>
                        </li>
                        @endif
                        <li class="d-flex align-items-center mb-3">
                            <i class="bi bi-clock text-primary me-3 fs-5"></i>
                            <div>
                                <div class="small text-muted">Posted</div>
                                <div class="fw-semibold">{{ $job->created_at->format('M d, Y') }}</div>
                            </div>
                        </li>
                        <li class="d-flex align-items-center">
                            <i class="bi bi-people text-primary me-3 fs-5"></i>
                            <div>
                                <div class="small text-muted">Applicants</div>
                                <div class="fw-semibold">{{ $job->applicationCount() }}</div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Company Edit Controls --}}
            @auth
                @if(Auth::user()->isCompany() && Auth::user()->company && Auth::user()->company->id === $job->company_id)
                <div class="card border-warning border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3"><i class="bi bi-gear me-2"></i>Manage This Job</h6>
                        <div class="d-grid gap-2">
                            <a href="{{ route('jobs.edit', $job) }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-pencil me-1"></i>Edit Job
                            </a>
                            <form action="{{ route('jobs.destroy', $job) }}" method="POST"
                                  onsubmit="return confirm('Delete this job listing? This cannot be undone.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                    <i class="bi bi-trash me-1"></i>Delete Job
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endif
            @endauth
        </div>
    </div>
</div>
@endsection
