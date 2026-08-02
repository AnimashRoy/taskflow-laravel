<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;

class TodoController extends Controller
{
    public function index()
    {
        $todos = Todo::all();
        return view('todos.index', compact('todos'));
    }

    public function create()
    {
        return view('todos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'details' => 'required',
        ]);

        $todo = new Todo();
        $todo->title = $request->title;
        $todo->details = $request->details;
        $todo->completed = false;
        $todo->save();

        return redirect()->route('todos.index');
    }

    public function show($id)
    {
        $todo = Todo::find($id);
        return view('todos.show', compact('todo'));
    }

    public function edit($id)
    {
        $todo = Todo::find($id);
        return view('todos.edit', compact('todo'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'details' => 'required',
        ]);

        $todo = Todo::find($id);
        $todo->title = $request->title;
        $todo->details = $request->details;
        $todo->completed = false;
        $todo->save();

        return redirect()->route('todos.index');
    }

    public function destroy($id)
    {
        $todo = Todo::find($id)->delete();
        return redirect()->route('todos.index');
    }

    public function completed($id)
    {
        $todo = Todo::find($id);
        $todo->completed = true;
        $todo->save();

        return redirect()->route('todos.index');
    }
}
