@extends('layouts.app')

@section('page_title', 'Edit Doctor')

@section('content')

    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('doctors.index') }}"
           class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-white/8 hover:bg-slate-200 dark:hover:bg-white/15 flex items-center justify-center text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-xl font-bold text-slate-900 dark:text-white">Edit Doctor</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Update details for <span class="text-slate-700 dark:text-slate-200 font-medium">{{ $doctor->name }}</span></p>
        </div>
    </div>

    <div class="bg-white dark:bg-[#22282f] border border-slate-200 dark:border-white/10 rounded-xl overflow-hidden max-w-2xl">
        <div class="flex items-center gap-3 px-5 py-4 border-b border-slate-200 dark:border-white/10">
            <div class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-600/20 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">Doctor Information</p>
                <p class="text-xs text-slate-500 dark:text-slate-400">Update the doctor's details</p>
            </div>
        </div>

        <form action="{{ route('doctors.update', $doctor) }}" method="POST" class="p-5 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Full Name <span class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $doctor->name) }}" placeholder="e.g. Dr. Sarah Johnson"
                       class="w-full bg-slate-50 dark:bg-black/20 border text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-cyan-400 focus:border-blue-500 dark:focus:border-cyan-400 transition {{ $errors->has('name') ? 'border-red-400 bg-red-50 dark:bg-red-900/10' : 'border-slate-200 dark:border-white/10' }}">
                @error('name')<p class="mt-1 text-xs text-red-500 dark:text-red-400">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="specialization" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Specialization <span class="text-red-500">*</span></label>
                <input type="text" id="specialization" name="specialization" value="{{ old('specialization', $doctor->specialization) }}" placeholder="e.g. Cardiology"
                       class="w-full bg-slate-50 dark:bg-black/20 border text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-cyan-400 focus:border-blue-500 dark:focus:border-cyan-400 transition {{ $errors->has('specialization') ? 'border-red-400 bg-red-50 dark:bg-red-900/10' : 'border-slate-200 dark:border-white/10' }}">
                @error('specialization')<p class="mt-1 text-xs text-red-500 dark:text-red-400">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="phone" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Phone Number <span class="text-red-500">*</span></label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $doctor->phone) }}" placeholder="e.g. +251 9X XXX XXXX"
                       class="w-full bg-slate-50 dark:bg-black/20 border text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-cyan-400 focus:border-blue-500 dark:focus:border-cyan-400 transition {{ $errors->has('phone') ? 'border-red-400 bg-red-50 dark:bg-red-900/10' : 'border-slate-200 dark:border-white/10' }}">
                @error('phone')<p class="mt-1 text-xs text-red-500 dark:text-red-400">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Email Address <span class="text-red-500">*</span></label>
                <input type="email" id="email" name="email" value="{{ old('email', $doctor->email) }}" placeholder="e.g. sarah.johnson@hospital.com"
                       class="w-full bg-slate-50 dark:bg-black/20 border text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-cyan-400 focus:border-blue-500 dark:focus:border-cyan-400 transition {{ $errors->has('email') ? 'border-red-400 bg-red-50 dark:bg-red-900/10' : 'border-slate-200 dark:border-white/10' }}">
                @error('email')<p class="mt-1 text-xs text-red-500 dark:text-red-400">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 dark:bg-cyan-400 dark:hover:bg-cyan-300 text-white dark:text-slate-950 text-sm font-semibold px-5 py-2.5 rounded-lg transition-colors">
                    Update Doctor
                </button>
                <a href="{{ route('doctors.index') }}" class="text-sm font-medium text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors">Cancel</a>
            </div>
        </form>
    </div>

@endsection
