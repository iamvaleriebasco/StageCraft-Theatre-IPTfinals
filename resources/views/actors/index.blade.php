@extends('layouts.app')

@section('title','Actors')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="display-5 fw-light text-white">Actors & Cast</h2>


    <a href="{{ route('actors.create') }}" class="btn btn-danger shadow-sm">
        <i class="fas fa-user-plus me-1"></i> + New Actor
    </a>
</div>

<div class="row g-4">
    @foreach($actors as $actor)
    <div class="col-md-6 col-lg-4">

        <div class="card shadow-lg h-100">
            <div class="card-body p-4 bg-white text-dark">


                <h5 class="card-title fw-bold text-dark mb-3">
                    {{ $actor->first_name }} {{ $actor->last_name }}
                </h5>


                <p class="mb-2 small">
                    <i class="fas fa-birthday-cake text-muted me-2"></i>
                    <strong>Birth Date:</strong> {{ $actor->birth_date ?? '—' }}
                </p>
                <p class="mb-2 small">
                    <i class="fas fa-phone text-muted me-2"></i>
                    <strong>Phone:</strong> {{ $actor->phone ?? '—' }}
                </p>
                <p class="mb-3 small">
                    <i class="fas fa-envelope text-muted me-2"></i>
                    <strong>Email:</strong> {{ $actor->email ?? '—' }}
                </p>

                <hr class="my-3">


                <strong class="small d-block mb-1">Bio:</strong>
                <p class="small text-secondary mb-0">
                    {{-- Safely limit the bio text --}}
                    {{ Str::limit($actor->bio, 120) }}
                </p>


                <div class="d-flex justify-content-between mt-4 pt-2 border-top">

                    <a href="{{ route('actors.show', $actor) }}" class="btn btn-outline-dark btn-sm">
                        <i class="fas fa-eye me-1"></i> View
                    </a>

                    <div class="d-flex">

                        <a href="{{ route('actors.edit', $actor) }}" class="btn btn-primary btn-sm me-2">
                            <i class="fas fa-edit me-1"></i> Edit
                        </a>


                        <form action="{{ route('actors.destroy', $actor) }}"
                            method="POST"
                            class="d-inline"
                            onsubmit="return confirm('Are you sure you want to delete this actor?');">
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

    {{ $actors->links('pagination::bootstrap-5') }}
</div>
@endsection
