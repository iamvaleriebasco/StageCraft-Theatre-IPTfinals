@extends('layouts.app')

@section('title','Performances')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="display-5 fw-light text-white">Upcoming Performances</h2>
    <a href="{{ route('performances.create') }}" class="btn btn-danger shadow-sm">
        <i class="fas fa-calendar-plus me-1"></i> + New Performance
    </a>
</div>

<div class="row g-4">
    @foreach($performances as $performance)
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-lg h-100">
            <div class="card-body p-4 bg-white text-dark">

                <h5 class="card-title fw-bold text-dark mb-3">
                    {{ $performance->play->title ?? '—' }}
                </h5>

                <p class="mb-2 small">
                    <i class="fas fa-calendar-alt text-muted me-2"></i>
                    <strong>Date & Time:</strong>
                    <span class="fw-semibold">
                        {{ $performance->starts_at ? \Carbon\Carbon::parse($performance->starts_at)->format('F j, Y, g:i A') : '—' }}
                    </span>
                </p>

                <p class="mb-2 small">
                    <i class="fas fa-map-marker-alt text-muted me-2"></i>
                    <strong>Venue:</strong> {{ $performance->venue ?? '—' }}
                </p>
                <p class="mb-2 small">
                    <i class="fas fa-chair text-muted me-2"></i>
                    <strong>Seats:</strong> {{ $performance->available_seats }}
                </p>
                <p class="mb-3 small">
                    <i class="fas fa-ticket-alt text-muted me-2"></i>
                    <strong>Ticket Price:</strong> ${{ number_format($performance->ticket_price, 2) }}
                </p>

                <hr class="my-3">

                <strong class="small d-block mb-2">Cast:</strong>
                <div class="d-flex flex-wrap gap-1 mb-2">
                    @foreach($performance->actors as $actor)
                        <span class="badge bg-secondary">
                            {{ $actor->first_name }} {{ $actor->last_name }}
                            ({{ $actor->pivot->role_name ?? '—' }})
                        </span>
                    @endforeach
                </div>

                <div class="d-flex justify-content-between mt-4 pt-2 border-top">
                    <a href="{{ route('performances.show', $performance) }}"
                    class="btn btn-outline-dark btn-sm">
                        <i class="fas fa-eye me-1"></i> View
                    </a>

                    <div class="d-flex">
                        <a href="{{ route('performances.edit', $performance) }}"
                        class="btn btn-primary btn-sm me-2">
                            <i class="fas fa-edit me-1"></i> Edit
                        </a>

                        <form action="{{ route('performances.destroy', $performance) }}"
                            method="POST"
                            class="d-inline"
                            onsubmit="return confirm('Are you sure you want to delete this performance?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-secondary btn-sm">
                                <i class="fas fa-trash-alt me-1"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
    @endforeach
</div>


<div class="mt-4">
    {{ $performances->links('pagination::bootstrap-5') }}
</div>
@endsection
