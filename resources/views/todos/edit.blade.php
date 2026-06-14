@extends('layouts.guest')

@section('content')
<div class="max-w-2xl mx-auto py-12">
    <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl shadow">
        <h2 class="text-lg font-semibold mb-4">Edit Todo</h2>

        <form action="{{ route('todos.update', $todo->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm text-slate-600 dark:text-slate-300 mb-1">Title</label>
                <input type="text" name="title" value="{{ old('title', $todo->title) }}" class="w-full rounded border px-3 py-2">
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-slate-900 text-white rounded">Save</button>
                <a href="{{ route('todos.index') }}" class="text-slate-500">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
