@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-12">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Moji završni/diplomski radovi</h1>
        <a href="{{ route('tasks.create') }}" class="px-5 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
            + Dodaj novi rad
        </a>
    </div>

    @if($tasks->count() == 0)
        <p class="text-gray-500 text-center py-12">Još niste dodali nijedan rad.</p>
    @endif

    <div class="grid gap-6 md:grid-cols-2">
        @foreach($tasks as $task)
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-xl font-semibold">{{ $task->naziv_hr }}</h3>
                <p class="text-gray-600 text-sm">{{ $task->naziv_en }}</p>

                <div class="mt-4 text-sm text-gray-500">
                    <span class="inline-block px-3 py-1 rounded-full bg-blue-100 text-blue-800">
                        {{ ucfirst($task->tip_studija) }}
                    </span>
                    <span class="ml-3">Prijave: {{ $task->applications->count() }}</span>
                </div>

                <div class="mt-6">
                    <a href="{{ route('tasks.applications', $task) }}"
                       class="text-indigo-600 hover:underline font-medium">
                        Pregledaj prijave →
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection