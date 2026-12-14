@extends('layouts.app')

@section('content')

    {{-- Page Header --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('appointments.index') }}"
           class="text-gray-400 hover:text-gray-600 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Appointment</h1>
            <p class="text-sm text-gray-500 mt-1">
                Update the appointment for
                <span class="font-medium text-gray-700">{{ $appointment->patient->name }}</span>
            </p>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 max-w-2xl">
        <form action="{{ route('appointments.update', $appointment) }}" method="POST" class="p-6 space-y-5">
            @csrf
            @method('PUT')

            {{-- Patient --}}
            <div>
                <label for="patient_id" class="block text-sm font-medium text-gray-700 mb-1">Patient</label>
                <select id="patient_id" name="patient_id"
                        class="w-full rounded-lg border px-3 py-2 text-sm shadow-sm transition
                               focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                               {{ $errors->has('patient_id') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
                    <option value="">— Select a patient —</option>
                    @foreach ($patients as $patient)
                        <option value="{{ $patient->id }}"
                            {{ old('patient_id', $appointment->patient_id) == $patient->id ? 'selected' : '' }}>
                            {{ $patient->name }}
                        </option>
                    @endforeach
                </select>
                @error('patient_id')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Doctor --}}
            <div>
                <label for="doctor_id" class="block text-sm font-medium text-gray-700 mb-1">Doctor</label>
                <select id="doctor_id" name="doctor_id"
                        class="w-full rounded-lg border px-3 py-2 text-sm shadow-sm transition
                               focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                               {{ $errors->has('doctor_id') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
                    <option value="">— Select a doctor —</option>
                    @foreach ($doctors as $doctor)
                        <option value="{{ $doctor->id }}"
                            {{ old('doctor_id', $appointment->doctor_id) == $doctor->id ? 'selected' : '' }}>
                            {{ $doctor->name }}
                        </option>
                    @endforeach
                </select>
                @error('doctor_id')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Appointment Date --}}
            <div>
                <label for="appointment_date" class="block text-sm font-medium text-gray-700 mb-1">Appointment Date &amp; Time</label>
                <input type="datetime-local" id="appointment_date" name="appointment_date"
                       value="{{ old('appointment_date', \Carbon\Carbon::parse($appointment->appointment_date)->format('Y-m-d\TH:i')) }}"
                       class="w-full rounded-lg border px-3 py-2 text-sm shadow-sm transition
                              focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                              {{ $errors->has('appointment_date') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
                @error('appointment_date')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Status --}}
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select id="status" name="status"
                        class="w-full rounded-lg border px-3 py-2 text-sm shadow-sm transition
                               focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                               {{ $errors->has('status') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
                    <option value="pending"    {{ old('status', $appointment->status) === 'pending'    ? 'selected' : '' }}>Pending</option>
                    <option value="completed"  {{ old('status', $appointment->status) === 'completed'  ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled"  {{ old('status', $appointment->status) === 'cancelled'  ? 'selected' : '' }}>Cancelled</option>
                </select>
                @error('status')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Notes --}}
            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">
                    Notes <span class="text-gray-400 font-normal">(optional)</span>
                </label>
                <textarea id="notes" name="notes" rows="3"
                          placeholder="Any additional details or instructions…"
                          class="w-full rounded-lg border px-3 py-2 text-sm shadow-sm transition
                                 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                                 {{ $errors->has('notes') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">{{ old('notes', $appointment->notes) }}</textarea>
                @error('notes')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-5 py-2 rounded-lg shadow-sm transition-colors">
                    Update Appointment
                </button>
                <a href="{{ route('appointments.index') }}"
                   class="text-sm font-medium text-gray-500 hover:text-gray-700 transition-colors">
                    Cancel
                </a>
            </div>

        </form>
    </div>

@endsection
