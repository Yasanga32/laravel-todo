<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index()
    {
        $todos = Todo::latest()->get();
        return view('todos.index', compact('todos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
        ]);

        Todo::create([
            'title' => $request->title,
        ]);

        return redirect()->back()->with('success', 'Todo created successfully!');
    }

    public function update(Request $request, Todo $todo)
    {
        if ($request->has('is_completed')) {
            $todo->update([
                'is_completed' => $request->is_completed,
            ]);
        } else {
            $request->validate([
                'title' => 'required|max:255',
            ]);
            $todo->update([
                'title' => $request->title,
            ]);
        }

        return redirect()->back()->with('success', 'Todo updated successfully!');
    }

    public function destroy(Todo $todo)
    {
        $todo->delete();
        return redirect()->back()->with('success', 'Todo deleted successfully!');
    }
}
