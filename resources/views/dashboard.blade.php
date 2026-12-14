@extends('layouts.app')

@section('content')

    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
        <p class="mt-1 text-sm text-gray-500">Hospital management overview</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">

        {{-- Doctors Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex items-center gap-5">
            <div class="flex-shrink-0 w-14 h-14 rounded-full bg-blue-100 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Total Doctors</p>
                <p class="text-3xl font-bold text-gray-800 mt-0.5">{{ $doctorsCount }}</p>
                <a href="{{ url('/doctors') }}" class="mt-1 text-xs text-blue-600 hover:underline">View all →</a>
            </div>
        </div>

        {{-- Patients Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex items-center gap-5">
            <div class="flex-shrink-0 w-14 h-14 rounded-full bg-emerald-100 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Total Patients</p>
                <p class="text-3xl font-bold text-gray-800 mt-0.5">{{ $patientsCount }}</p>
                <a href="{{ url('/patients') }}" class="mt-1 text-xs text-emerald-600 hover:underline">View all →</a>
            </div>
        </div>

        {{-- Appointments Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex items-center gap-5">
            <div class="flex-shrink-0 w-14 h-14 rounded-full bg-violet-100 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-violet-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Total Appointments</p>
                <p class="text-3xl font-bold text-gray-800 mt-0.5">{{ $appointmentsCount }}</p>
                <a href="{{ url('/appointments') }}" class="mt-1 text-xs text-violet-600 hover:underline">View all →</a>
            </div>
        </div>

    </div>

@endsection
