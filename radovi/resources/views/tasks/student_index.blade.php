@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Dostupni završni i diplomski radovi</h1>

    {{-- Poruke --}}
    @if(session('success'))
        <div class="mb-6 p-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg flex items-center">
            {{ session('success') }}
        </div>
    @endif

    @if(session('info'))
        <div class="mb-6 p-4 bg-blue-100 border border-blue-400 text-blue-700 rounded-lg flex items-center">
            {{ session('info') }}
        </div>
    @endif

    <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
        @forelse($tasks as $task)
            <div class="bg-white shadow-lg rounded-xl p-7 hover:shadow-2xl transition duration-300">
                <h2 class="text-2xl font-bold text-indigo-700 mb-2">{{ $task->naziv_hr }}</h2>
                <p class="text-gray-600 mb-4 italic">{{ $task->naziv_en }}</p>

                <div class="text-sm text-gray-600 space-y-1 mb-6">
                    <p><strong>Tip studija:</strong> {{ ucfirst($task->tip_studija) }}</p>
                    <p><strong>Mentor:</strong> {{ $task->nastavnik->name }}</p>
                    <p><strong>Broj prijava:</strong> {{ $task->applications->count() }}</p>
                </div>

                {{-- Provjera statusa prijave za trenutnog studenta --}}
                @php
                    $application = $task->applications->where('student_id', Auth::id())->first();
                @endphp

                <div class="mt-6 pt-4 border-t border-gray-200">
                    @if($application)
                        @if($application->status === 'pending')
                            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                Prijavljeni ste (čeka se odobrenje)
                            </span>
                        @elseif($application->status === 'accepted')
                            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                Prihvaćeni – čestitamo!
                            </span>
                        @elseif($application->status === 'rejected')
                            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                Odbijeni
                            </span>
                        @endif
                    @else
                        <form method="POST" action="{{ route('applications.store') }}" class="inline">
                            @csrf
                            <input type="hidden" name="task_id" value="{{ $task->id }}">
                            <button type="submit"
                                    class="w-full px-5 py-3 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition shadow-md">
                                Prijavi se na ovaj rad
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-16">
                <p class="text-xl text-gray-500">Trenutno nema dostupnih završnih ili diplomskih radova.</p>
                <p class="text-gray-400 mt-2">Provjerite kasnije ili kontaktirajte mentore.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection