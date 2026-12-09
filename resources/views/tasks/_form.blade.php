@csrf

<div class="form-group">
    <label for="title">Task Title <span class="text-danger">*</span></label>
    <input type="text"
           id="title"
           name="title"
           class="form-control @error('title') is-invalid @enderror"
           @error('title') aria-invalid="true" aria-describedby="title-error" @enderror
           value="{{ old('title', $task->title) }}"
           maxlength="255"
           required
           autofocus>
    @error('title')
        <div class="invalid-feedback" id="title-error">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="description">Task Description <span class="text-muted small">(optional)</span></label>
    <textarea id="description"
              name="description"
              rows="4"
              maxlength="2000"
              @error('description') aria-invalid="true" aria-describedby="description-error" @enderror
              class="form-control @error('description') is-invalid @enderror">{{ old('description', $task->description) }}</textarea>
    @error('description')
        <div class="invalid-feedback" id="description-error">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="status">Task Status <span class="text-danger">*</span></label>
    <select id="status"
            name="status"
            class="custom-select @error('status') is-invalid @enderror"
            @error('status') aria-invalid="true" aria-describedby="status-error" @enderror
            required>
        @foreach (\App\Models\Task::STATUSES as $status)
            <option value="{{ $status }}" @selected(old('status', $task->status) === $status)>{{ ucfirst($status) }}</option>
        @endforeach
    </select>
    @error('status')
        <div class="invalid-feedback" id="status-error">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex mt-4">
    <button type="submit" class="btn btn-primary mr-2">{{ $submitLabel }}</button>
    <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
