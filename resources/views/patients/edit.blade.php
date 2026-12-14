@extends('layouts.app')

@section('content')

    {{-- Page Header --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('patients.index') }}"
           class="text-gray-400 hover:text-gray-600 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Patient</h1>
            <p class="text-sm text-gray-500 mt-1">Update the details for <span class="font-medium text-gray-700">{{ $patient->name }}</span></p>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 max-w-2xl">
        <form action="{{ route('patients.update', $patient) }}" method="POST" class="p-6 space-y-5">
            @csrf
            @method('PUT')

            {{-- Name --}}
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" id="name" name="name"
                       value="{{ old('name', $patient->name) }}"
                       placeholder="e.g. Jane Smith"
                       class="w-full rounded-lg border px-3 py-2 text-sm shadow-sm transition
                              focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                              {{ $errors->has('name') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
                @error('name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Age --}}
            <div>
                <label for="age" class="block text-sm font-medium text-gray-700 mb-1">Age</label>
                <input type="number" id="age" name="age"
                       value="{{ old('age', $patient->age) }}"
                       placeholder="e.g. 34"
                       min="0" max="150"
                       class="w-full rounded-lg border px-3 py-2 text-sm shadow-sm transition
                              focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                              {{ $errors->has('age') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
                @error('age')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Gender --}}
            <div>
                <label for="gender" class="block text-sm font-medium text-gray-700 mb-1">Gender</label>
                <select id="gender" name="gender"
                        class="w-full rounded-lg border px-3 py-2 text-sm shadow-sm transition
                               focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                               {{ $errors->has('gender') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
                    <option value="" disabled>Select gender…</option>
                    <option value="male"   {{ old('gender', $patient->gender) === 'male'   ? 'selected' : '' }}>Male</option>
                    <option value="female" {{ old('gender', $patient->gender) === 'female' ? 'selected' : '' }}>Female</option>
                    <option value="other"  {{ old('gender', $patient->gender) === 'other'  ? 'selected' : '' }}>Other</option>
                </select>
                @error('gender')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Phone --}}
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                <input type="text" id="phone" name="phone"
                       value="{{ old('phone', $patient->phone) }}"
                       placeholder="e.g. +1 555 000 1234"
                       class="w-full rounded-lg border px-3 py-2 text-sm shadow-sm transition
                              focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                              {{ $errors->has('phone') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
                @error('phone')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Address --}}
            <div>
                <label for="address" class="block text-sm font-medium text-gray-700 mb-1">
                    Address
                    <span class="text-gray-400 font-normal">(optional)</span>
                </label>
                <input type="text" id="address" name="address"
                       value="{{ old('address', $patient->address) }}"
                       placeholder="e.g. 123 Main St, Springfield"
                       class="w-full rounded-lg border px-3 py-2 text-sm shadow-sm transition
                              focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                              {{ $errors->has('address') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
                @error('address')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-5 py-2 rounded-lg shadow-sm transition-colors">
                    Update Patient
                </button>
                <a href="{{ route('patients.index') }}"
                   class="text-sm font-medium text-gray-500 hover:text-gray-700 transition-colors">
                    Cancel
                </a>
            </div>

        </form>
    </div>

@endsection
