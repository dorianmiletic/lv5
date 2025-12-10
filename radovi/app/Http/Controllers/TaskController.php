<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    // Popis svih radova – studenti vide sve, nastavnici samo svoje
    public function index()
    {
        if (Auth::user()->isStudent()) {
            $tasks = Task::with('nastavnik')->get();
            return view('tasks.student_index', compact('tasks'));
        }

        if (Auth::user()->isNastavnik()) {
            $tasks = Auth::user()->tasks;
            return view('tasks.nastavnik_index', compact('tasks'));
        }

        return redirect()->route('dashboard');
    }

    // Forma za dodavanje rada (samo nastavnik)
    public function create()
    {
        if (!Auth::user()->isNastavnik()) abort(403);
        return view('tasks.create');
    }

    // Spremanje novog rada
    public function store(Request $request)
    {
        if (!Auth::user()->isNastavnik()) abort(403);

        $data = $request->validate([
            'naziv_hr'     => 'required|string|max:255',
            'naziv_en'     => 'required|string|max:255',
            'zadatak'      => 'required',
            'tip_studija'  => 'required|in:strucni,preddiplomski,diplomski',
        ]);

        $data['nastavnik_id'] = Auth::id();
        Task::create($data);

        return redirect()->route('tasks.index')->with('success', 'Rad uspješno dodan!');
    }

    // Prikaz prijava na određeni rad (samo vlasnik rada)
    public function applications(Task $task)
    {
        if ($task->nastavnik_id !== Auth::id()) abort(403);

        $applications = $task->applications()->with('student')->get();
        return view('tasks.applications', compact('task', 'applications'));
    }
}