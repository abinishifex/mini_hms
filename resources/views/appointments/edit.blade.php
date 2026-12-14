@extends('layouts.app')
@section('page_title', 'Edit Appointment')
@section('content')

    {{-- Header --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('appointments.index') }}"
           class="w-8 h-8 rounded-lg bg-[#1e2f47] hover:bg-[#243650] flex items-center justify-center text-[#8da4c0] hover:text-white transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-xl font-bold text-white">Edit Appointment</h1>
            <p class="text-sm text-[#8da4c0] mt-0.5">Update appointment for <span class="text-[#c8d8ea] font-medium">{{ $appointment->patient->name }}</span></p>
        </div>
    </div>

    <form action="{{ route('appointments.update', $appointment) }}" method="POST" class="space-y-5 max-w-2xl">
        @csrf
        @method('PUT')

        <div class="bg-[#152035] border border-[#1e2f47] rounded-xl overflow-hidden">
            <div class="flex items-center gap-3 px-5 py-4 border-b border-[#1e2f47]">
                <div class="w-8 h-8 rounded-lg bg-blue-600/20 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-white">Appointment Details</p>
                    <p class="text-xs text-[#8da4c0]">Update patient, doctor, schedule and status</p>
                </div>
            </div>

            <div class="p-5 space-y-4">

                {{-- Patient --}}
                <div>
                    <label for="patient_id" class="block text-xs font-semibold text-[#c8d8ea] mb-1.5">Patient <span class="text-red-400">*</span></label>
                    <select id="patient_id" name="patient_id"
                            class="w-full bg-[#0f1c2e] border text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition {{ $errors->has('patient_id') ? 'border-red-500/60' : 'border-[#1e3050]' }}">
                        <option value="">— Select a patient —</option>
                        @foreach ($patients as $patient)
                            <option value="{{ $patient->id }}" {{ old('patient_id', $appointment->patient_id) == $patient->id ? 'selected' : '' }}>{{ $patient->name }}</option>
                        @endforeach
                    </select>
                    @error('patient_id')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>

                {{-- Doctor --}}
                <div>
                    <label for="doctor_id" class="block text-xs font-semibold text-[#c8d8ea] mb-1.5">Doctor <span class="text-red-400">*</span></label>
                    <select id="doctor_id" name="doctor_id"
                            class="w-full bg-[#0f1c2e] border text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition {{ $errors->has('doctor_id') ? 'border-red-500/60' : 'border-[#1e3050]' }}">
                        <option value="">— Select a doctor —</option>
                        @foreach ($doctors as $doctor)
                            <option value="{{ $doctor->id }}" {{ old('doctor_id', $appointment->doctor_id) == $doctor->id ? 'selected' : '' }}>{{ $doctor->name }}</option>
                        @endforeach
                    </select>
                    @error('doctor_id')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>

                {{-- Date --}}
                <div>
                    <label for="appointment_date" class="block text-xs font-semibold text-[#c8d8ea] mb-1.5">Date &amp; Time <span class="text-red-400">*</span></label>
                    <input type="datetime-local" id="appointment_date" name="appointment_date"
                           value="{{ old('appointment_date', \Carbon\Carbon::parse($appointment->appointment_date)->format('Y-m-d\TH:i')) }}"
                           class="w-full bg-[#0f1c2e] border text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition {{ $errors->has('appointment_date') ? 'border-red-500/60' : 'border-[#1e3050]' }}">
                    @error('appointment_date')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>

                {{-- Status --}}
                <div>
                    <label for="status" class="block text-xs font-semibold text-[#c8d8ea] mb-1.5">Status <span class="text-red-400">*</span></label>
                    <select id="status" name="status"
                            class="w-full bg-[#0f1c2e] border text-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition {{ $errors->has('status') ? 'border-red-500/60' : 'border-[#1e3050]' }}">
                        <option value="pending"   {{ old('status', $appointment->status) === 'pending'   ? 'selected' : '' }}>Pending</option>
                        <option value="completed" {{ old('status', $appointment->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ old('status', $appointment->status) === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    @error('status')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>

                {{-- Notes --}}
                <div>
                    <label for="notes" class="block text-xs font-semibold text-[#c8d8ea] mb-1.5">Notes <span class="text-[#4a6280] font-normal">(optional)</span></label>
                    <textarea id="notes" name="notes" rows="3"
                              placeholder="Any additional details or instructions…"
                              class="w-full bg-[#0f1c2e] border text-white placeholder-[#4a6280] rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition {{ $errors->has('notes') ? 'border-red-500/60' : 'border-[#1e3050]' }}">{{ old('notes', $appointment->notes) }}</textarea>
                    @error('notes')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>

            </div>
        </div>

        <div class="flex items-center gap-3 pt-1">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition-colors">
                Update Appointment
            </button>
            <a href="{{ route('appointments.index') }}" class="text-sm font-medium text-[#8da4c0] hover:text-white transition-colors">Cancel</a>
        </div>

    </form>

@endsection
