@csrf

<div class="form-group">
    <label for="title">Task Title *</label>
    <input type="text" name="title" id="title"
        class="form-control @error('title') is-invalid @enderror"
        value="{{ old('title', $task->title ?? '') }}"
        maxlength="255" required>

    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="description">Description</label>
    <textarea name="description" id="description"
        class="form-control @error('description') is-invalid @enderror"
        rows="5" maxlength="5000">{{ old('description', $task->description ?? '') }}</textarea>

    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="status">Status *</label>

    <select name="status" id="status"
        class="form-control @error('status') is-invalid @enderror" required>

        <option value="pending"
            {{ old('status', $task->status ?? 'pending') === 'pending' ? 'selected' : '' }}>
            Pending
        </option>

        <option value="completed"
            {{ old('status', $task->status ?? 'pending') === 'completed' ? 'selected' : '' }}>
            Completed
        </option>
    </select>

    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<hr>

<a href="{{ route('tasks.index') }}"
   class="btn btn-secondary">Cancel</a>

<button type="submit" class="btn btn-primary">
    {{ $buttonText }}
</button>