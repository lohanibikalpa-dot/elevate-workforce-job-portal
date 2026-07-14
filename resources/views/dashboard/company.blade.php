@extends('layouts.app')

@section('title', 'Company Dashboard — Elevate Workforce Solutions')

@section('content')
<div class="bg-light border-bottom py-4 mb-4">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h2 class="fw-bold mb-0">
                <i class="bi bi-building me-2 text-primary"></i>
                {{ $company ? $company->name : 'Company Dashboard' }}
            </h2>
            <p class="text-muted mb-0">Welcome back, {{ $user->name }}</p>
        </div>
        <a href="{{ route('jobs.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Post New Job
        </a>
    </div>
</div>

<div class="container">

    {{-- ============================================================
         STATS ROW
         ============================================================ --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <div class="fs-1 text-primary fw-bold">{{ $jobs->count() }}</div>
                <div class="text-muted small">Total Jobs Posted</div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <div class="fs-1 text-success fw-bold">
                    {{ $jobs->where('status','active')->count() }}
                </div>
                <div class="text-muted small">Active Listings</div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <div class="fs-1 text-warning fw-bold">{{ $recentApplications->count() }}</div>
                <div class="text-muted small">Recent Applications</div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <div class="fs-1 text-info fw-bold">
                    {{ $jobs->sum('applications_count') }}
                </div>
                <div class="text-muted small">Total Applicants</div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- ============================================================
             JOB LISTINGS TABLE
             ============================================================ --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-briefcase me-2"></i>Your Job Listings</h5>
                </div>
                <div class="card-body p-0">
                    @if($jobs->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-briefcase fs-1 d-block mb-2"></i>
                            No jobs posted yet.
                            <a href="{{ route('jobs.create') }}">Post your first job!</a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Job Title</th>
                                        <th class="text-center">Apps</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($jobs as $job)
                                    <tr>
                                        <td>
                                            <a href="{{ route('jobs.show', $job) }}" class="text-decoration-none fw-semibold">
                                                {{ $job->title }}
                                            </a>
                                            <div class="small text-muted">{{ $job->location }} · {{ ucfirst(str_replace('-',' ',$job->type)) }}</div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-primary rounded-pill">{{ $job->applications_count }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge {{ $job->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                                {{ ucfirst($job->status) }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('jobs.edit', $job) }}" class="btn btn-outline-primary" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('jobs.destroy', $job) }}" method="POST"
                                                      onsubmit="return confirm('Delete this job?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger" title="Delete">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ============================================================
             RECENT APPLICATIONS
             ============================================================ --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-people me-2"></i>Recent Applications</h5>
                </div>
                <div class="card-body p-0">
                    @if($recentApplications->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            No applications yet.
                        </div>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach($recentApplications as $app)
                            <li class="list-group-item px-3 py-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="fw-semibold">{{ $app->user->name }}</div>
                                        <div class="small text-muted">Applied for: <strong>{{ $app->job->title }}</strong></div>
                                        <div class="small text-muted">{{ $app->created_at->diffForHumans() }}</div>
                                    </div>
                                    <div class="ms-2 d-flex flex-column align-items-end gap-1">
                                        <span class="badge bg-{{ $app->status_badge }}">
                                            {{ ucfirst($app->status) }}
                                        </span>
                                        {{-- Quick status update form --}}
                                        <form action="{{ route('applications.updateStatus', $app) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <select name="status" class="form-select form-select-sm" style="width:auto;"
                                                    onchange="this.form.submit()">
                                                @foreach(['pending','reviewed','shortlisted','rejected'] as $s)
                                                    <option value="{{ $s }}" {{ $app->status === $s ? 'selected' : '' }}>
                                                        {{ ucfirst($s) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </form>
                                    </div>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
