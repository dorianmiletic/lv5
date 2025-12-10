@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto sm:px-6 lg:px-8 py-12">
    <div class="bg-white shadow-xl rounded-lg p-8">
        <h1 class="text-2xl font-bold mb-6">Prijave na rad: <span class="text-indigo-600">{{ $task->naziv_hr }}</span></h1>

        @if($applications->count() == 0)
            <p class="text-gray-500 text-center py-8">Nema prijava za ovaj rad.</p>
        @else
            <div class="space-y-4">
                @foreach($applications as $app)
                    <div class="border rounded-lg p-5 flex justify-between items-center {{ $app->status == 'accepted' ? 'bg-green-50 border-green-300' : '' }}">
                        <div>
                            <p class="font-medium">{{ $app->student->name }}</p>
                            <p class="text-sm text-gray-500">{{ $app->student->email }}</p>
                            <span class="inline-block mt-2 px-3 py-1 text-xs rounded-full
                                {{ $app->status == 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                   ($app->status == 'accepted' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800') }}">
                                {{ ucfirst($app->status) }}
                            </span>
                        </div>

                        @if($app->status === 'pending')
                            <div class="flex gap-3">
                                <form method="POST" action="{{ route('applications.update', $app) }}" class="inline">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="accepted">
                                    <button class="px-4 py-2 bg-green-600 text-white text-sm rounded hover:bg-green-700">Prihvati</button>
                                </form>

                                <form method="POST" action="{{ route('applications.update', $app) }}" class="inline">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="rejected">
                                    <button class="px-4 py-2 bg-red-600 text-white text-sm rounded hover:bg-red-700">Odbij</button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <div class="mt-8">
            <a href="{{ route('tasks.index') }}" class="text-indigo-600 hover:underline">← Natrag na moje radove</a>
        </div>
    </div>
</div>
@endsection