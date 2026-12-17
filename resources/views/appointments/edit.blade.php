@extends('layouts.app')
@section('page_title', 'Edit Appointment')
@section('content')

    {{-- Header --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('appointments.index') }}"
           class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-white/8 hover:bg-slate-200 dark:hover:bg-white/15 flex items-center justify-center text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-xl font-bold text-slate-900 dark:text-white">Edit Appointment</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Update appointment for <span class="text-slate-700 dark:text-slate-200 font-medium">{{ $appointment->patient->name }}</span></p>
        </div>
    </div>

    <form action="{{ route('appointments.update', $appointment) }}" method="POST" class="space-y-5 max-w-2xl">
        @csrf
        @method('PUT')

        <div class="bg-white dark:bg-[#22282f] border border-slate-200 dark:border-white/10 rounded-xl overflow-hidden">
            <div class="flex items-center gap-3 px-5 py-4 border-b border-slate-200 dark:border-white/10">
                <div class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-600/20 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">Appointment Details</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Update patient, doctor, schedule and status</p>
                </div>
            </div>

            <div class="p-5 space-y-4">

                {{-- Patient --}}
                <div>
                    <label for="patient_id" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Patient <span class="text-red-500">*</span></label>
                    <select id="patient_id" name="patient_id"
                            class="w-full bg-slate-50 dark:bg-black/20 border text-slate-900 dark:text-white rounded-lg px-3 py-2 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-cyan-400 focus:border-blue-500 dark:focus:border-cyan-400 transition
                                   {{ $errors->has('patient_id') ? 'border-red-400' : 'border-slate-200 dark:border-white/10' }}">
                        <option value="">— Select a patient —</option>
                        @foreach ($patients as $patient)
                            <option value="{{ $patient->id }}" {{ old('patient_id', $appointment->patient_id) == $patient->id ? 'selected' : '' }}>{{ $patient->name }}</option>
                        @endforeach
                    </select>
                    @error('patient_id')<p class="mt-1 text-xs text-red-500 dark:text-red-400">{{ $message }}</p>@enderror
                </div>

                {{-- Doctor --}}
                <div>
                    <label for="doctor_id" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Doctor <span class="text-red-500">*</span></label>
                    <select id="doctor_id" name="doctor_id"
                            class="w-full bg-slate-50 dark:bg-black/20 border text-slate-900 dark:text-white rounded-lg px-3 py-2 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-cyan-400 focus:border-blue-500 dark:focus:border-cyan-400 transition
                                   {{ $errors->has('doctor_id') ? 'border-red-400' : 'border-slate-200 dark:border-white/10' }}">
                        <option value="">— Select a doctor —</option>
                        @foreach ($doctors as $doctor)
                            <option value="{{ $doctor->id }}" {{ old('doctor_id', $appointment->doctor_id) == $doctor->id ? 'selected' : '' }}>{{ $doctor->name }}</option>
                        @endforeach
                    </select>
                    @error('doctor_id')<p class="mt-1 text-xs text-red-500 dark:text-red-400">{{ $message }}</p>@enderror
                </div>

                {{-- Date & Time --}}
                <div>
                    <label for="appointment_date" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Date &amp; Time <span class="text-red-500">*</span></label>
                    <input type="datetime-local" id="appointment_date" name="appointment_date"
                           value="{{ old('appointment_date', \Carbon\Carbon::parse($appointment->appointment_date)->format('Y-m-d\TH:i')) }}"
                           class="w-full bg-slate-50 dark:bg-black/20 border text-slate-900 dark:text-white rounded-lg px-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-cyan-400 focus:border-blue-500 dark:focus:border-cyan-400 transition
                                  {{ $errors->has('appointment_date') ? 'border-red-400' : 'border-slate-200 dark:border-white/10' }}">
                    @error('appointment_date')<p class="mt-1 text-xs text-red-500 dark:text-red-400">{{ $message }}</p>@enderror
                </div>

                {{-- Status --}}
                <div>
                    <label for="status" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Status <span class="text-red-500">*</span></label>
                    <select id="status" name="status"
                            class="w-full bg-slate-50 dark:bg-black/20 border text-slate-900 dark:text-white rounded-lg px-3 py-2 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-cyan-400 focus:border-blue-500 dark:focus:border-cyan-400 transition
                                   {{ $errors->has('status') ? 'border-red-400' : 'border-slate-200 dark:border-white/10' }}">
                        <option value="pending"   {{ old('status', $appointment->status) === 'pending'   ? 'selected' : '' }}>Pending</option>
                        <option value="completed" {{ old('status', $appointment->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ old('status', $appointment->status) === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    @error('status')<p class="mt-1 text-xs text-red-500 dark:text-red-400">{{ $message }}</p>@enderror
                </div>

                {{-- Notes --}}
                <div>
                    <label for="notes" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Notes <span class="text-slate-400 dark:text-slate-500 font-normal">(optional)</span></label>
                    <textarea id="notes" name="notes" rows="3"
                              placeholder="Any additional details or instructions…"
                              class="w-full bg-slate-50 dark:bg-black/20 border text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 rounded-lg px-3 py-2 text-sm
                                     focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-cyan-400 focus:border-blue-500 dark:focus:border-cyan-400 transition
                                     {{ $errors->has('notes') ? 'border-red-400' : 'border-slate-200 dark:border-white/10' }}">{{ old('notes', $appointment->notes) }}</textarea>
                    @error('notes')<p class="mt-1 text-xs text-red-500 dark:text-red-400">{{ $message }}</p>@enderror
                </div>

            </div>
        </div>

        <div class="flex items-center gap-3 pt-1">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 dark:bg-cyan-400 dark:hover:bg-cyan-300 text-white dark:text-slate-950 text-sm font-semibold px-5 py-2.5 rounded-lg transition-colors">
                Update Appointment
            </button>
            <a href="{{ route('appointments.index') }}" class="text-sm font-medium text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors">Cancel</a>
        </div>

    </form>

@endsection
