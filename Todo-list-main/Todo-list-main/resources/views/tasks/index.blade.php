@extends('layouts.app')

@section('content')
    <h1 class="mb-4">My To-Do List</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row mb-3">
        <div class="col-md-4">
            <form action="{{ route('tasks.index') }}" method="GET" id="filterForm">
                <div class="input-group">
                    <label class="input-group-text" for="priorityFilter">Filter Priority:</label>
                    <select class="form-select" id="priorityFilter" name="priority" onchange="document.getElementById('filterForm').submit()">
                        <option value="all" {{ request('priority') == 'all' ? 'selected' : '' }}>All</option>
                        <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                        <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                    </select>
                </div>
            </form>
        </div>
        <div class="col-md-4">
            <form action="{{ route('tasks.index') }}" method="GET" id="statusFilterForm">
                <div class="input-group">
                    <label class="input-group-text" for="statusFilter">Filter Status:</label>
                    <select class="form-select" id="statusFilter" name="status" onchange="document.getElementById('statusFilterForm').submit()">
                        <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="not_completed" {{ request('status') == 'not_completed' ? 'selected' : '' }}>Not Completed</option>
                    </select>
                </div>
            </form>
        </div>
        <div class="col-md-4">
            <form action="{{ route('tasks.index') }}" method="GET" id="sortForm">
                <div class="input-group">
                    <label class="input-group-text" for="sortFilter">Sort By:</label>
                    <select class="form-select" id="sortFilter" name="sort_by" onchange="document.getElementById('sortForm').submit()">
                        <option value="latest" {{ request('sort_by') == 'latest' ? 'selected' : '' }}>Latest</option>
                        <option value="priority" {{ request('sort_by') == 'priority' ? 'selected' : '' }}>Priority</option>
                    </select>
                </div>
            </form>
        </div>
    </div>

    @if ($tasks->isEmpty())
        <p>No tasks found. <a href="{{ route('tasks.create') }}">Add one!</a></p>
    @else
        <div class="table-responsive" style="max-height: 400px; overflow-y: auto;"> {{-- Tambahkan scrollbar di sini --}}
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Priority</th>
                        <th>Completed</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tasks as $task)
                        <tr>
                            <td>{{ $task->title }}</td>
                            <td>{{ $task->description }}</td>
                            <td>
                                @if($task->priority == 'high')
                                    <span class="badge bg-danger">High</span>
                                @elseif($task->priority == 'medium')
                                    <span class="badge bg-warning text-dark">Medium</span>
                                @else
                                    <span class="badge bg-info text-dark">Low</span>
                                @endif
                            </td>
                            <td>
                                @if($task->is_completed)
                                    <span class="badge bg-success">Yes</span>
                                @else
                                    <span class="badge bg-secondary">No</span>
                                @endif
                            </td>
                            <td>
                                <a class="btn btn-sm btn-warning" href="{{ route('tasks.edit', $task->id) }}">Edit</a>
                                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
