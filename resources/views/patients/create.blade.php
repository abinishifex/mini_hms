@extends('layouts.app')

@section('page_title', 'Patient Registration')

@section('content')

    {{-- Page header --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('patients.index') }}"
           class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-white/8 hover:bg-slate-200 dark:hover:bg-white/15 flex items-center justify-center text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-xl font-bold text-slate-900 dark:text-white">Patient Registration</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Register a new patient into the system</p>
        </div>
    </div>

    <form action="{{ route('patients.store') }}" method="POST" class="space-y-5 max-w-2xl">
        @csrf

        {{-- Card 1: Patient Information --}}
        <div class="bg-white dark:bg-[#22282f] border border-slate-200 dark:border-white/10 rounded-xl overflow-hidden">
            <div class="flex items-center gap-3 px-5 py-4 border-b border-slate-200 dark:border-white/10">
                <div class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-600/20 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">Patient Information</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Basic identity and contact details</p>
                </div>
            </div>

            <div class="p-5 space-y-4">

                {{-- Name --}}
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                        Full Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="name" name="name"
                           value="{{ old('name') }}"
                           placeholder="e.g. Jane Smith"
                           class="w-full bg-slate-50 dark:bg-black/20 border text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 rounded-lg px-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-cyan-400 focus:border-blue-500 dark:focus:border-cyan-400 transition
                                  {{ $errors->has('name') ? 'border-red-400 bg-red-50 dark:bg-red-900/10' : 'border-slate-200 dark:border-white/10' }}">
                    @error('name')
                        <p class="mt-1 text-xs text-red-500 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Age & Gender --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="age" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Age <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="age" name="age"
                               value="{{ old('age') }}"
                               placeholder="e.g. 34"
                               min="0" max="150"
                               class="w-full bg-slate-50 dark:bg-black/20 border text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 rounded-lg px-3 py-2 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-cyan-400 focus:border-blue-500 dark:focus:border-cyan-400 transition
                                      {{ $errors->has('age') ? 'border-red-400 bg-red-50 dark:bg-red-900/10' : 'border-slate-200 dark:border-white/10' }}">
                        @error('age')
                            <p class="mt-1 text-xs text-red-500 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="gender" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Gender <span class="text-red-500">*</span>
                        </label>
                        <select id="gender" name="gender"
                                class="w-full bg-slate-50 dark:bg-black/20 border text-slate-900 dark:text-white rounded-lg px-3 py-2 text-sm
                                       focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-cyan-400 focus:border-blue-500 dark:focus:border-cyan-400 transition
                                       {{ $errors->has('gender') ? 'border-red-400 bg-red-50 dark:bg-red-900/10' : 'border-slate-200 dark:border-white/10' }}">
                            <option value="" disabled {{ old('gender') === null ? 'selected' : '' }}>Select…</option>
                            <option value="male"   {{ old('gender') === 'male'   ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Female</option>
                            <option value="other"  {{ old('gender') === 'other'  ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('gender')
                            <p class="mt-1 text-xs text-red-500 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Phone with +251 prefix --}}
                <div>
                    <label for="phone" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                        Phone Number <span class="text-red-500">*</span>
                    </label>
                    <div class="flex">
                        <span class="inline-flex items-center px-3 bg-slate-100 dark:bg-white/8 border border-r-0 border-slate-200 dark:border-white/10 rounded-l-lg text-sm text-slate-600 dark:text-slate-400 font-medium shrink-0">
                            +251
                        </span>
                        <input type="text" id="phone" name="phone"
                               value="{{ old('phone') }}"
                               placeholder="9X XXX XXXX"
                               class="flex-1 bg-slate-50 dark:bg-black/20 border text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 rounded-r-lg px-3 py-2 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-cyan-400 focus:border-blue-500 dark:focus:border-cyan-400 transition
                                      {{ $errors->has('phone') ? 'border-red-400 bg-red-50 dark:bg-red-900/10' : 'border-slate-200 dark:border-white/10' }}">
                    </div>
                    @error('phone')
                        <p class="mt-1 text-xs text-red-500 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Card 2: Address Details --}}
        <div class="bg-white dark:bg-[#22282f] border border-slate-200 dark:border-white/10 rounded-xl overflow-hidden">
            <div class="flex items-center gap-3 px-5 py-4 border-b border-slate-200 dark:border-white/10">
                <div class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-600/20 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">Address Details</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Patient residential address (optional)</p>
                </div>
            </div>
            <div class="p-5">
                <label for="address" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Address</label>
                <input type="text" id="address" name="address"
                       value="{{ old('address') }}"
                       placeholder="e.g. 123 Bole Rd, Addis Ababa"
                       class="w-full bg-slate-50 dark:bg-black/20 border text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 rounded-lg px-3 py-2 text-sm
                              focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-cyan-400 focus:border-blue-500 dark:focus:border-cyan-400 transition
                              {{ $errors->has('address') ? 'border-red-400 bg-red-50 dark:bg-red-900/10' : 'border-slate-200 dark:border-white/10' }}">
                @error('address')
                    <p class="mt-1 text-xs text-red-500 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center gap-3 pt-1">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 dark:bg-cyan-400 dark:hover:bg-cyan-300 text-white dark:text-slate-950 text-sm font-semibold px-5 py-2.5 rounded-lg transition-colors">
                Save Patient
            </button>
            <a href="{{ route('patients.index') }}"
               class="text-sm font-medium text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors">
                Cancel
            </a>
        </div>

    </form>

@endsection
