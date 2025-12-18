<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index()
    {
        $todos = Todo::latest()->get();
        return view('home', compact('todos'));
    }

    public function postTodo(Request $request)
    {
        $image = null;

        if ($request->hasFile('picture')) {
            $image = time().'_'.$request->picture->getClientOriginalName();
            $request->picture->move(public_path('pictures'), $image);
        }

        Todo::create([
            'name'     => $request->name,
            'price'    => $request->price,
            'picture'  => $image,
        ]);

        return redirect('/');
    }

    public function updateStatus($id)
    {
        $todo = Todo::findOrFail($id);

        $todo->update([
            'completed' => !$todo->completed,
        ]);

        return redirect('/');
    }

    public function edit($id)
    {
        $todo = Todo::findOrFail($id);
        return view('update', compact('todo'));
    }

    public function updateTodo(Request $request, $id)
    {
        $todo = Todo::findOrFail($id);
        $image = $todo->picture;

        if ($request->hasFile('picture')) {

            if ($todo->picture && file_exists('pictures/'.$todo->picture)) {
                unlink('pictures/'.$todo->picture);
            }

            $image = time().'_'.$request->picture->getClientOriginalName();
            $request->picture->move(public_path('pictures'), $image);
        }

        $todo->update([
            'name'    => $request->name,
            'price'   => $request->price,
            'picture' => $image
        ]);

        return redirect('/');
    }

    public function deleteTodo($id)
    {
        $todo = Todo::findOrFail($id);

        if ($todo->picture && file_exists('pictures/'.$todo->picture)) {
            unlink('pictures/'.$todo->picture);
        }

        $todo->delete();

        return redirect('/');
    }
}
