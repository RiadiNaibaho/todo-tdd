<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index(Request $request)
    {
        $query = Todo::query();

        if ($request->has('start_date') && $request->has('end_date') && $request->start_date != '' && $request->end_date != '') {
            $query->whereBetween('completed_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

        $todos = $query->get();

        return view('todos.index', compact('todos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        Todo::create([
            'title' => $request->title,
            'is_completed' => false,
            'completed_at' => null
        ]);

        return redirect('/todos');
    }

    public function complete(Todo $todo)
    {
        $todo->update([
            'is_completed' => true,
            'completed_at' => now(),
        ]);

        return redirect('/todos');
    }

    public function destroy(Todo $todo)
    {
        // Perintah untuk menghapus data dari database
        $todo->delete();

        return redirect('/todos');
    }
}
