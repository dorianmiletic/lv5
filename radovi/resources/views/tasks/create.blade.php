@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto sm:px-6 lg:px-8 py-12">
    <div class="bg-white shadow-xl sm:rounded-lg p-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-8">Dodaj novi završni/diplomski rad</h1>

        <form method="POST" action="{{ route('tasks.store') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Naziv rada (HR)</label>
                    <input type="text" name="naziv_hr" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" value="{{ old('naziv_hr') }}">
                    @error('naziv_hr') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Naziv rada (EN)</label>
                    <input type="text" name="naziv_en" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" value="{{ old('naziv_en') }}">
                    @error('naziv_en') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700">Zadatak rada</label>
                <textarea name="zadatak" rows="6" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('zadatak') }}</textarea>
                @error('zadatak') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700">Tip studija</label>
                <select name="tip_studija" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Odaberi tip...</option>
                    <option value="strucni" {{ old('tip_studija') == 'strucni' ? 'selected' : '' }}>Stručni studij</option>
                    <option value="preddiplomski" {{ old('tip_studija') == 'preddiplomski' ? 'selected' : '' }}>Preddiplomski studij</option>
                    <option value="diplomski" {{ old('tip_studija') == 'diplomski' ? 'selected' : '' }}>Diplomski studij</option>
                </select>
            </div>

            <div class="mt-8 flex justify-end gap-4">
                <a href="{{ route('tasks.index') }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Odustani</a>
                <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Dodaj rad</button>
            </div>
        </form>
    </div>
</div>
@endsection