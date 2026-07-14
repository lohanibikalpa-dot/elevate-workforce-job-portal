@extends('layouts.app')

@section('title', 'My Applications — Elevate Workforce Solutions')

@section('content')
<div class="bg-light border-bottom py-4 mb-4">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h2 class="fw-bold mb-0">
                <i class="bi bi-person-circle me-2 text-primary"></i>My Dashboard
            </h2>
            <p class="text-muted mb-0">Welcome back, {{ $user->name }}</p>
        </div>
        <a href="{{ route('jobs.index') }}" class="btn btn-primary">
            <i class="bi bi-search me-2"></i>Browse Jobs
        </a>
    </div>
</div>

<div class="container">

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-4">
            <div class="card border-0 shadow-sm text-center p-3">
                <div class="fs-1 text-primary fw-bold">{{ $applications->total() }}</div>
                <div class="text-muted small">Total Applications</div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card border-0 shadow-sm text-center p-3">
                <div class="fs-1 text-success fw-bold">
                    {{ $applications->getCollection()->where('status','shortlisted')->count() }}
                </div>
                <div class="text-muted small">Shortlisted</div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card border-0 shadow-sm text-center p-3">
                <div class="fs-1 text-warning fw-bold">
                    {{ $applications->getCollection()->where('status','pending')->count() }}
                </div>
                <div class="text-muted small">Pending</div>
            </div>
        </div>
    </div>

    {{-- Applications List --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="mb-0 fw-bold"><i class="bi bi-send me-2"></i>My Job Applications</h5>
        </div>
        <div class="card-body p-0">
            @if($applications->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                    <p>You haven't applied to any jobs yet.</p>
                    <a href="{{ route('jobs.index') }}" class="btn btn-primary">Browse Jobs</a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Position</th>
                                <th>Company</th>
                                <th>Applied</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($applications as $app)
                            <tr>
                                <td class="fw-semibold">{{ $app->job->title }}</td>
                                <td class="text-muted">{{ $app->job->company->name }}</td>
                                <td class="text-muted small">{{ $app->created_at->format('M d, Y') }}</td>
                                <td class="text-center">
                                    <span class="badge bg-{{ $app->status_badge }} px-3 py-2">
                                        {{ ucfirst($app->status) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('jobs.show', $app->job) }}" class="btn btn-outline-primary btn-sm">
                                        View Job
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="p-3 border-top d-flex justify-content-center">
                    {{ $applications->links() }}
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
