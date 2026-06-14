<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTodoRequest;
use App\Http\Requests\UpdateTodoRequest;
use App\Models\Todo;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();
        // dd($user);

        $filter = request('filter', 'all');

        $todos = $user->todos()
            ->when($filter === 'active', function ($q) {
                $q->where('is_completed', 0);
            })
            ->when($filter === 'completed', function ($q) {
                $q->where('is_completed', 1);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $remaining = $user->todos()->where('is_completed', 0)->count();

        return view('welcome', [
            'todos' => $todos,
            'user' => $user,
            'filter' => $filter,
            'remaining' => $remaining,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // return view('todos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTodoRequest $request)
    {
     
        $user = auth()->user();

        Todo::create([
            'title' => $request->title,
          'user_id' => auth()->user()->id
        ]);

        return redirect()->route('todos.index')->with('success', 'Todo created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Todo $todo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Todo $todo)
    {
        if ($todo->user_id !== auth()->id()) {
            abort(403);
        }

        return view('todos.edit', ['todo' => $todo]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTodoRequest $request, Todo $todo)
    {
        if ($todo->user_id !== auth()->id()) {
            abort(403);
        }

        $data = $request->validated();

        $todo->update([
            'is_completed' => $data['is_completed'] ?? 0,
            'title' => $data['title'] ?? $todo->title,
        ]);

        return redirect()->route('todos.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Todo $todo)
    {
        if ($todo->user_id !== auth()->id()) {
            abort(403);
        }

        $todo->delete();

        return redirect()->route('todos.index')->with('success', 'Todo deleted successfully');
    }
}
