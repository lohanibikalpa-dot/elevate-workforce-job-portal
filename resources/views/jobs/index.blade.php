@extends('layouts.app')

@section('title', 'Browse Jobs — Elevate Workforce Solutions')

@section('content')
<div class="bg-light border-bottom py-4 mb-4">
    <div class="container">
        <h2 class="fw-bold mb-1">Browse Job Listings</h2>
        <p class="text-muted mb-0">{{ $jobs->total() }} jobs found</p>
    </div>
</div>

<div class="container">
    <div class="row g-4">

        {{-- ============================================================
             SIDEBAR FILTERS
             ============================================================ --}}
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm sticky-top" style="top: 80px;">
                <div class="card-body p-3">
                    <h6 class="fw-bold mb-3"><i class="bi bi-funnel me-2"></i>Filter Jobs</h6>

                    <form action="{{ route('jobs.index') }}" method="GET" id="filterForm">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Keyword</label>
                            <input type="text" class="form-control form-control-sm"
                                   name="search" value="{{ request('search') }}"
                                   placeholder="Title or keyword..." />
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Job Type</label>
                            <select class="form-select form-select-sm" name="type" onchange="this.form.submit()">
                                <option value="">All Types</option>
                                @foreach(['full-time','part-time','contract','internship','remote'] as $type)
                                    <option value="{{ $type }}" {{ request('type') === $type ? 'selected' : '' }}>
                                        {{ ucfirst(str_replace('-',' ',$type)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Category</label>
                            <select class="form-select form-select-sm" name="category" onchange="this.form.submit()">
                                <option value="">All Categories</option>
                                @foreach(['Technology','Finance','Healthcare','Education','Marketing','Engineering','Design','Sales','HR','Other'] as $cat)
                                    <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>
                                        {{ $cat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Location</label>
                            <input type="text" class="form-control form-control-sm"
                                   name="location" value="{{ request('location') }}"
                                   placeholder="e.g. Kathmandu..." />
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="bi bi-search me-1"></i>Search
                            </button>
                            <a href="{{ route('jobs.index') }}" class="btn btn-outline-secondary btn-sm">
                                Clear Filters
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- ============================================================
             JOB LISTINGS
             ============================================================ --}}
        <div class="col-lg-9">
            @if($jobs->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-search fs-1 text-muted d-block mb-3"></i>
                    <h5 class="text-muted">No jobs found matching your criteria.</h5>
                    <a href="{{ route('jobs.index') }}" class="btn btn-outline-primary mt-2">Clear Filters</a>
                </div>
            @else
                <div class="d-flex flex-column gap-3">
                    @foreach($jobs as $job)
                    <div class="card border-0 shadow-sm job-card">
                        <div class="card-body p-4">
                            <div class="row align-items-start">
                                <div class="col-auto">
                                    <div class="company-avatar bg-primary text-white rounded d-flex align-items-center justify-content-center"
                                         style="width:52px;height:52px;font-size:1.4rem;">
                                        {{ strtoupper(substr($job->company->name, 0, 1)) }}
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="d-flex flex-wrap justify-content-between align-items-start">
                                        <div>
                                            <h5 class="mb-1 fw-bold">
                                                <a href="{{ route('jobs.show', $job) }}" class="text-decoration-none text-dark">
                                                    {{ $job->title }}
                                                </a>
                                            </h5>
                                            <p class="text-muted mb-2">
                                                <i class="bi bi-building me-1"></i>{{ $job->company->name }}
                                                &nbsp;·&nbsp;
                                                <i class="bi bi-geo-alt me-1"></i>{{ $job->location }}
                                            </p>
                                        </div>
                                        <div class="text-end">
                                            @if($job->salary_range)
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                                {{ $job->salary_range }}
                                            </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="mb-2">
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle me-1">
                                            {{ ucfirst(str_replace('-',' ',$job->type)) }}
                                        </span>
                                        <span class="badge bg-light text-secondary border me-1">
                                            {{ $job->category }}
                                        </span>
                                        @if($job->deadline)
                                        <span class="badge {{ $job->deadline->isPast() ? 'bg-danger-subtle text-danger' : 'bg-warning-subtle text-warning' }} border">
                                            <i class="bi bi-calendar me-1"></i>Deadline: {{ $job->deadline->format('M d, Y') }}
                                        </span>
                                        @endif
                                    </div>

                                    <p class="text-muted small mb-0">{{ Str::limit($job->description, 150) }}</p>
                                </div>
                                <div class="col-auto d-flex flex-column gap-2 align-items-end">
                                    <a href="{{ route('jobs.show', $job) }}" class="btn btn-outline-primary btn-sm">
                                        View Details
                                    </a>
                                    <small class="text-muted">{{ $job->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- ============================================================
                     PAGINATION — Bootstrap 5 styled
                     ============================================================ --}}
                <div class="mt-4 d-flex justify-content-center">
                    {{ $jobs->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
