<div class="mb-3">
    <label>Title</label>
    <input type="text" name="title" class="form-control" 
        value="{{ old('title', $task->title ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Description</label>
    <textarea name="description" class="form-control">{{ old('description', $task->description ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label>Status</label>
    <select name="status" class="form-select">
        @foreach(['pending', 'in progress', 'completed'] as $status)
            <option value="{{ $status }}" {{ old('status', $task->status ?? '') == $status ? 'selected' : '' }}>
                {{ ucfirst($status) }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Due Date</label>
    <input type="date" name="due_date" class="form-control" 
        value="{{ old('due_date', $task->due_date ?? '') }}">
</div>

<button type="submit" class="btn btn-success">{{ $task ? 'Update' : 'Create' }} Task</button>
<a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
