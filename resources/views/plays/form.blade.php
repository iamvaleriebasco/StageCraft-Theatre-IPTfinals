@csrf
    <div class="mb-3">
    <label class="form-label">Title</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $play->title ?? '') }}" required>
    </div>

    <div class="mb-3">
    <label class="form-label">Author</label>
    <input type="text" name="author" class="form-control" value="{{ old('author', $play->author ?? '') }}">
    </div>

    <div class="mb-3">
    <label class="form-label">Genre</label>
    <input type="text" name="genre" class="form-control" value="{{ old('genre', $play->genre ?? '') }}">
    </div>

    <div class="mb-3">
    <label class="form-label">Duration (minutes)</label>
    <input type="number" name="duration_minutes" class="form-control" value="{{ old('duration_minutes', $play->duration_minutes ?? 90) }}" required>
    </div>

    <div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control">{{ old('description', $play->description ?? '') }}</textarea>
    </div>

    <button class="btn btn-primary">Save</button>
