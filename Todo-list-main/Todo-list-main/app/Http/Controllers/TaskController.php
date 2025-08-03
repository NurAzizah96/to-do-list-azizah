<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $tasks = Task::query();

        // Filter berdasarkan prioritas
        if ($request->has('priority') && $request->input('priority') !== 'all') {
            $tasks->where('priority', $request->input('priority'));
        }

        // Filter berdasarkan status penyelesaian
        if ($request->has('status') && $request->input('status') !== 'all') {
            $tasks->where('is_completed', $request->input('status') === 'completed' ? true : false);
        }

        // Urutkan berdasarkan prioritas (opsional, bisa ditambahkan lebih banyak opsi)
        if ($request->has('sort_by') && $request->input('sort_by') === 'priority') {
            $tasks->orderByRaw("CASE priority WHEN 'high' THEN 1 WHEN 'medium' THEN 2 WHEN 'low' THEN 3 END");
        } else {
            // Default sorting, misalnya berdasarkan tanggal pembuatan terbaru
            $tasks->latest();
        }

        $tasks = $tasks->get();

        return view('tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'priority' => 'required|in:low,medium,high' // Validasi priority
        ]);
        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'is_completed' => $request->has('is_completed'),
            'priority' => $request->priority, // Simpan priority
        ]);
        return redirect()->route('tasks.index')
            ->with('success', 'Task Berhasil di tambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $task = Task::find($id);
        return view('tasks.edit', compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'priority' => 'required|in:low,medium,high' // Validasi priority
        ]);
        $tasks = Task::find($id);
        $tasks->update([
            'title' => $request->title,
            'description' => $request->description,
            'is_completed' => $request->has('is_completed'),
            'priority' => $request->priority, // Update priority
        ]);
        return redirect()->route('tasks.index')
            ->with('success', 'Task Berhasil di edit');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tasks = Task::find($id);
        if ($tasks) {
            $tasks->delete();
            return redirect()->route('tasks.index')
                ->with('success', 'Task Berhasil dihapus');
        } else {
            return redirect()->route('tasks.index')
                ->with('error', 'Task tidak ditemukan');
        }
    }
}
