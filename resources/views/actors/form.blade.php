    @csrf
    <div class="mb-3">
    <label class="form-label">First Name</label>
    <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $actor->first_name ?? '') }}" required>
    </div>

    <div class="mb-3">
    <label class="form-label">Last Name</label>
    <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $actor->last_name ?? '') }}">
    </div>

    <div class="mb-3">
    <label class="form-label">Birth Date</label>
    <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date', isset($actor->birth_date) ? $actor->birth_date->format('Y-m-d') : '') }}">
    </div>

    <div class="mb-3">
    <label class="form-label">Phone</label>
    <input type="text" name="phone" class="form-control" value="{{ old('phone', $actor->phone ?? '') }}">
    </div>

    <div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" value="{{ old('email', $actor->email ?? '') }}">
    </div>

    <div class="mb-3">
    <label class="form-label">Bio</label>
    <textarea name="bio" class="form-control">{{ old('bio', $actor->bio ?? '') }}</textarea>
    </div>

    <button class="btn btn-primary">Save</button>
