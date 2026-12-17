@extends('layouts.app')

@section('page_title', 'Dashboard')

@section('content')

    {{-- Page heading --}}
    <div class="mb-7">
        <h1 class="text-xl font-bold text-slate-900 dark:text-white">Dashboard</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Hospital management overview</p>
    </div>

    {{-- Stat cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">

        {{-- Doctors --}}
        <div class="bg-white dark:bg-[#22282f] border border-slate-200 dark:border-white/10 rounded-xl p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-100 dark:bg-blue-600/20 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Total Doctors</p>
                <p class="text-3xl font-bold text-slate-900 dark:text-white mt-0.5">{{ $doctorsCount }}</p>
                <a href="{{ route('doctors.index') }}" class="text-xs text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 mt-0.5 inline-block transition-colors">View all &rarr;</a>
            </div>
        </div>

        {{-- Patients --}}
        <div class="bg-white dark:bg-[#22282f] border border-slate-200 dark:border-white/10 rounded-xl p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 dark:bg-emerald-600/20 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Total Patients</p>
                <p class="text-3xl font-bold text-slate-900 dark:text-white mt-0.5">{{ $patientsCount }}</p>
                <a href="{{ route('patients.index') }}" class="text-xs text-emerald-600 dark:text-emerald-400 hover:text-emerald-700 dark:hover:text-emerald-300 mt-0.5 inline-block transition-colors">View all &rarr;</a>
            </div>
        </div>

        {{-- Appointments --}}
        <div class="bg-white dark:bg-[#22282f] border border-slate-200 dark:border-white/10 rounded-xl p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-violet-100 dark:bg-violet-600/20 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-violet-600 dark:text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Total Appointments</p>
                <p class="text-3xl font-bold text-slate-900 dark:text-white mt-0.5">{{ $appointmentsCount }}</p>
                <a href="{{ route('appointments.index') }}" class="text-xs text-violet-600 dark:text-violet-400 hover:text-violet-700 dark:hover:text-violet-300 mt-0.5 inline-block transition-colors">View all &rarr;</a>
            </div>
        </div>

    </div>

    {{-- Quick links --}}
    <div class="bg-white dark:bg-[#22282f] border border-slate-200 dark:border-white/10 rounded-xl p-5">
        <h3 class="text-sm font-semibold text-slate-900 dark:text-white mb-4">Quick Actions</h3>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('patients.create') }}"
               class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 dark:bg-cyan-400 dark:hover:bg-cyan-300 text-white dark:text-slate-950 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Register Patient
            </a>
            <a href="{{ route('appointments.create') }}"
               class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 dark:bg-white/8 dark:hover:bg-white/15 text-slate-700 dark:text-slate-200 text-sm font-medium px-4 py-2 rounded-lg border border-slate-200 dark:border-white/10 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Book Appointment
            </a>
            <a href="{{ route('doctors.create') }}"
               class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 dark:bg-white/8 dark:hover:bg-white/15 text-slate-700 dark:text-slate-200 text-sm font-medium px-4 py-2 rounded-lg border border-slate-200 dark:border-white/10 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Add Doctor
            </a>
        </div>
    </div>

@endsection
