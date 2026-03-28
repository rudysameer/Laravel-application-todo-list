@extends('layouts.app')

@section('content')

<style>
    .form-card {
        background: #fff;
        border-radius: 8px;
        padding: 24px;
        margin-bottom: 32px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.08);
    }

    .form-card input,
    .form-card textarea {
        width: 100%;
        padding: 10px 12px;
        margin-bottom: 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 15px;
        font-family: sans-serif;
    }

    .form-card textarea { height: 80px; resize: vertical; }

    .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        cursor: pointer;
    }

    .btn-primary { background: #4f46e5; color: #fff; }
    .btn-success { background: #16a34a; color: #fff; }
    .btn-danger  { background: #dc2626; color: #fff; }

    .task-list { display: flex; flex-direction: column; gap: 12px; }

    .task-card {
        background: #fff;
        border-radius: 8px;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 1px 4px rgba(0,0,0,0.08);
    }

    .task-card.done { opacity: 0.55; }

    .task-title {
        font-size: 16px;
        font-weight: 500;
    }

    .task-card.done .task-title { text-decoration: line-through; }

    .task-desc {
        font-size: 13px;
        color: #666;
        margin-top: 4px;
    }

    .actions { display: flex; gap: 8px; }

    .empty {
        text-align: center;
        color: #999;
        font-size: 15px;
        padding: 40px 0;
    }
</style>

{{-- Create form --}}
<div class="form-card">
    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf
        <input
            type="text"
            name="title"
            placeholder="Task title"
            value="{{ old('title') }}"
            required
        />
        @error('title')
            <p style="color:red; font-size:13px; margin-bottom:8px;">{{ $message }}</p>
        @enderror

        <textarea name="description" placeholder="Description (optional)">{{ old('description') }}</textarea>

        <button class="btn btn-primary" type="submit">Add Task</button>
    </form>
</div>

{{-- Task list --}}
<div class="task-list">
    @forelse($tasks as $task)
        <div class="task-card {{ $task->is_completed ? 'done' : '' }}">
            <div>
                <div class="task-title">{{ $task->title }}</div>
                @if($task->description)
                    <div class="task-desc">{{ $task->description }}</div>
                @endif
            </div>

            <div class="actions">
                {{-- Toggle complete --}}
                <form action="{{ route('tasks.toggle', $task) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-success" type="submit">
                        {{ $task->is_completed ? 'Undo' : 'Done' }}
                    </button>
                </form>

                {{-- Delete --}}
                <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger" type="submit">Delete</button>
                </form>
            </div>
        </div>
    @empty
        <p class="empty">No tasks yet. Add one above.</p>
    @endforelse
</div>

@endsection