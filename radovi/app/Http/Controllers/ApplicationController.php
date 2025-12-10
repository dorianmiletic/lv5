<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    // Student se prijavljuje na rad
   public function store(Request $request)
{
    if (!Auth::user()->isStudent()) {
        abort(403);
    }

    $request->validate([
        'task_id' => 'required|exists:tasks,id'
    ]);

    // OVO JE KLJUČNA LINIJA – sprječava duplu prijavu
    $exists = Application::where('student_id', Auth::id())
                         ->where('task_id', $request->task_id)
                         ->exists();

    if ($exists) {
        return back()->with('info', 'Već ste se prijavili na ovaj rad.');
    }

    Application::create([
        'student_id' => Auth::id(),
        'task_id'    => $request->task_id,
        'status'     => 'pending'
    ]);

    return back()->with('success', 'Uspješno ste se prijavili na rad!');
}
    // Nastavnik prihvaća ili odbija prijavu
    public function update(Request $request, Application $application)
    {
        // provjera da je nastavnik vlasnik rada
        if ($application->task->nastavnik_id !== Auth::id()) abort(403);

        $request->validate([
            'status' => 'required|in:accepted,rejected'
        ]);

        $application->update(['status' => $request->status]);

        // ako je prihvaćen, automatski odbaci ostale prijave za taj rad
        if ($request->status === 'accepted') {
            Application::where('task_id', $application->task_id)
                       ->where('id', '!=', $application->id)
                       ->update(['status' => 'rejected']);
        }

        return back()->with('success', 'Status prijave ažuriran.');
    }
}