<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

use function Laravel\Prompts\alert;

class TodoController extends Controller
{
    private $todos = [];
    private $nextId = 1;

    private function getTodos()
    {
        $todos = session('todos', []);

        if (empty($todos)) {
            $todos = [
                1 => new Todo([
                    'id' => uniqid(),
                    'title' => 'Learn Laravel MVC',
                    'description' => 'Understand Model, View, Controller pattern',
                    'completed' => false,
                    'created_at' => now()
                ]),
                2 => new Todo([
                    'id' => uniqid(),
                    'title' => 'Build Todo App',
                    'description' => 'Create a simple todo application',
                    'completed' => false,
                    'created_at' => now()
                ])
            ];
            session(['todos' => $todos]);
        }

        return $todos;
    }

    private function saveTodos($todos)
    {
        session(['todos' => $todos]);
    }


    public function index()
    {
        $todos = $this->getTodos();
        return view('todos.index', [
            'todos' => $todos
        ]);
    }

    public function create()
    {
        return view('todos.create');
    }

    public function show($id)
    {
        $todos = $this->getTodos();
        $todoId = $todos[$id] ?? null;

        if (!$todoId) {
            abort(404, 'Todo not found');
        }

        return view('todos.show', [
            'todo' => $todoId
        ]);
    }

    public function edit($id)
    {
        $todos = $this->getTodos();
        $todoId = $todos[$id] ?? null;

        if (!$todoId) {
            abort(404, 'Todo not found');
        }

        return view('todos.edit', [
            'todo' => $todoId
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        $todos = $this->getTodos();

        $todo = new Todo([
            'id' => uniqid(),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'completed' => false,
            'created_at' => now()
        ]);

        $todos[$todo->id] = $todo;
        $this->saveTodos($todos);

        return redirect()->route('todos.index')
            ->with('success', 'Todo created successfully!');
    }

    public function update(Request $request, $id)
    {
        $todos = $this->getTodos();
        $todo = $todos[$id] ?? null;

        if (!$todo) {
            abort(404, 'Todo not found');
        }

        $todos = $this->getTodos();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'completed' => 'nullable|boolean'
        ]);

        $todo->title = $validated['title'];
        $todo->description = $validated['description'] ?? null;
        $todo->completed = isset($validated['completed']) ? (bool)$validated['completed'] : $todo->completed ;

        $todos[$id] = $todo;
        $this->saveTodos($todos);

        return redirect()->route('todos.index')
            ->with('success', 'Todo Updated Successfully!');
    }

    public function toggle($id) 
    {
        $todos = $this->getTodos();
        $todo = $todos[$id] ?? null;

        if (!$todo) {
            abort(404, 'Todo not found');
        }

        $todo->completed = !$todo->completed;

        $todos[$id] = $todo;

        $this->saveTodos($todos);

        return redirect()->route('todos.index')
            ->with('success', 'Todo status updated');
    }

    public function destroy($id)
    {
        $todos = $this->getTodos();

        if (!isset($todos[$id])) {
            abort(404, 'Todo not found');
        }

        unset($todos[$id]);
        $this->saveTodos($todos);

        return redirect()->route('todos.index')
            ->with('success', 'Todo deleted successfully');
    }
}