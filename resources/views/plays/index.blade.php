@extends('layouts.app')

@section('title','Plays')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="display-5 fw-light text-white">Plays</h2>


    <a href="{{ route('plays.create') }}" class="btn btn-danger shadow-sm">
        <i class="fas fa-plus me-1"></i> + New Play
    </a>
</div>

<div class="row g-4">
    @foreach($plays as $play)

        <div class="col-md-6 col-lg-4">

            <div class="card shadow-lg h-100">
                <div class="card-body p-4 bg-white text-dark">


                    <h5 class="card-title fw-bold text-dark mb-3">
                        {{ $play->title }}
                    </h5>


                    <p class="mb-2 small">
                        <i class="fas fa-user-edit text-muted me-2"></i>
                        <strong>Author:</strong> {{ $play->author ?? '—' }}
                    </p>
                    <p class="mb-3 small">
                        <i class="fas fa-tags text-muted me-2"></i>
                        <strong>Genre:</strong> {{ $play->genre ?? '—' }}
                    </p>

                    <hr class="my-3">


                    <strong class="small d-block mb-1">Synopsis:</strong>
                    <p class="small text-secondary mb-0">
                        {{ Str::limit($play->description, 120) }}
                    </p>


                    <div class="d-flex justify-content-between mt-4 pt-2 border-top">

                        <a href="{{ route('plays.show', $play) }}" class="btn btn-outline-dark btn-sm">
                            <i class="fas fa-eye me-1"></i> View
                        </a>

                        <div class="d-flex">

                            <a href="{{ route('plays.edit', $play) }}" class="btn btn-primary btn-sm me-2">
                                <i class="fas fa-edit me-1"></i> Edit
                            </a>


                            <form action="{{ route('plays.destroy', $play) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Are you sure you want to delete this play?');">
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
    {{ $plays->links('pagination::bootstrap-5') }}
</div>
@endsection
