@extends('layouts.app')

@section('page_title', 'Register Card')

@section('content')

    {{-- ── Page header ── --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('cards.index') }}"
           class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-white/8 hover:bg-slate-200 dark:hover:bg-white/15 flex items-center justify-center text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-xl font-bold text-slate-900 dark:text-white">Register Card</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Create a new visit card for an existing or new patient</p>
        </div>
    </div>

    <form action="{{ route('cards.store') }}" method="POST" class="space-y-5 max-w-2xl">
        @csrf

        {{-- ── Patient Mode Toggle ── --}}
        <div class="bg-white dark:bg-[#22282f] border border-slate-200 dark:border-white/10 rounded-xl overflow-hidden">
            <div class="flex items-center gap-3 px-5 py-4 border-b border-slate-200 dark:border-white/10">
                <div class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-600/20 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">Patient</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Link to an existing patient or register a new one</p>
                </div>
            </div>

            {{-- Mode switcher tabs --}}
            <div class="px-5 pt-4 pb-2 flex gap-2">
                <button type="button" id="btn-existing"
                        onclick="switchMode('existing')"
                        class="text-xs font-semibold px-3 py-1.5 rounded-md border transition-colors
                               bg-blue-600 dark:bg-cyan-400 text-white dark:text-slate-950 border-transparent">
                    Existing Patient
                </button>
                <button type="button" id="btn-new"
                        onclick="switchMode('new')"
                        class="text-xs font-semibold px-3 py-1.5 rounded-md border transition-colors
                               bg-transparent text-slate-600 dark:text-slate-400 border-slate-200 dark:border-white/10 hover:bg-slate-100 dark:hover:bg-white/8">
                    New Patient
                </button>
            </div>

            <div class="p-5 space-y-4">

                {{-- ── Existing patient section ── --}}
                <div id="section-existing">
                    <label for="patient_id" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                        Select Patient <span class="text-red-500">*</span>
                    </label>
                    <select id="patient_id" name="patient_id"
                            class="w-full bg-slate-50 dark:bg-black/20 border text-slate-900 dark:text-white rounded-lg px-3 py-2 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-cyan-400 focus:border-blue-500 dark:focus:border-cyan-400 transition
                                   {{ $errors->has('patient_id') ? 'border-red-400' : 'border-slate-200 dark:border-white/10' }}">
                        <option value="">— Select a patient —</option>
                        @foreach($patients as $patient)
                            <option value="{{ $patient->id }}"
                                {{ (old('patient_id', $selectedPatientId) == $patient->id) ? 'selected' : '' }}>
                                {{ $patient->name }} &mdash; {{ $patient->phone }}
                            </option>
                        @endforeach
                    </select>
                    @error('patient_id')<p class="mt-1 text-xs text-red-500 dark:text-red-400">{{ $message }}</p>@enderror
                </div>

                {{-- ── New patient section ── --}}
                <div id="section-new" class="hidden space-y-4">

                    <div>
                        <label for="name" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Full Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="e.g. Jane Smith"
                               class="w-full bg-slate-50 dark:bg-black/20 border text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 rounded-lg px-3 py-2 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-cyan-400 focus:border-blue-500 dark:focus:border-cyan-400 transition
                                      {{ $errors->has('name') ? 'border-red-400 bg-red-50 dark:bg-red-900/10' : 'border-slate-200 dark:border-white/10' }}">
                        @error('name')<p class="mt-1 text-xs text-red-500 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="age" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Age <span class="text-red-500">*</span>
                            </label>
                            <input type="number" id="age" name="age" value="{{ old('age') }}" placeholder="e.g. 34" min="0" max="150"
                                   class="w-full bg-slate-50 dark:bg-black/20 border text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 rounded-lg px-3 py-2 text-sm
                                          focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-cyan-400 focus:border-blue-500 dark:focus:border-cyan-400 transition
                                          {{ $errors->has('age') ? 'border-red-400 bg-red-50 dark:bg-red-900/10' : 'border-slate-200 dark:border-white/10' }}">
                            @error('age')<p class="mt-1 text-xs text-red-500 dark:text-red-400">{{ $message }}</p>@enderror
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
                            @error('gender')<p class="mt-1 text-xs text-red-500 dark:text-red-400">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label for="phone" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Phone Number <span class="text-red-500">*</span>
                        </label>
                        <div class="flex">
                            <span class="inline-flex items-center px-3 bg-slate-100 dark:bg-white/8 border border-r-0 border-slate-200 dark:border-white/10 rounded-l-lg text-sm text-slate-600 dark:text-slate-400 font-medium shrink-0">+251</span>
                            <input type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="9X XXX XXXX"
                                   class="flex-1 bg-slate-50 dark:bg-black/20 border text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 rounded-r-lg px-3 py-2 text-sm
                                          focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-cyan-400 focus:border-blue-500 dark:focus:border-cyan-400 transition
                                          {{ $errors->has('phone') ? 'border-red-400 bg-red-50 dark:bg-red-900/10' : 'border-slate-200 dark:border-white/10' }}">
                        </div>
                        @error('phone')<p class="mt-1 text-xs text-red-500 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="address" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Address <span class="text-slate-400 dark:text-slate-500 font-normal">(optional)</span>
                        </label>
                        <input type="text" id="address" name="address" value="{{ old('address') }}" placeholder="e.g. 123 Bole Rd, Addis Ababa"
                               class="w-full bg-slate-50 dark:bg-black/20 border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 rounded-lg px-3 py-2 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-cyan-400 focus:border-blue-500 dark:focus:border-cyan-400 transition">
                        @error('address')<p class="mt-1 text-xs text-red-500 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- ── Visit Details card ── --}}
        <div class="bg-white dark:bg-[#22282f] border border-slate-200 dark:border-white/10 rounded-xl overflow-hidden">
            <div class="flex items-center gap-3 px-5 py-4 border-b border-slate-200 dark:border-white/10">
                <div class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-600/20 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">Visit Details</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Date, billing amount and payment status</p>
                </div>
            </div>

            <div class="p-5 space-y-4">

                <div>
                    <label for="visited_date" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                        Visited Date &amp; Time <span class="text-red-500">*</span>
                    </label>
                    <input type="datetime-local" id="visited_date" name="visited_date"
                           value="{{ old('visited_date') }}"
                           class="w-full bg-slate-50 dark:bg-black/20 border text-slate-900 dark:text-white rounded-lg px-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-cyan-400 focus:border-blue-500 dark:focus:border-cyan-400 transition
                                  {{ $errors->has('visited_date') ? 'border-red-400' : 'border-slate-200 dark:border-white/10' }}">
                    @error('visited_date')<p class="mt-1 text-xs text-red-500 dark:text-red-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="price" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                        Price (ETB) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="price" name="price" value="{{ old('price') }}"
                           placeholder="0.00" step="0.01" min="0"
                           class="w-full bg-slate-50 dark:bg-black/20 border text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 rounded-lg px-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-cyan-400 focus:border-blue-500 dark:focus:border-cyan-400 transition
                                  {{ $errors->has('price') ? 'border-red-400 bg-red-50 dark:bg-red-900/10' : 'border-slate-200 dark:border-white/10' }}">
                    @error('price')<p class="mt-1 text-xs text-red-500 dark:text-red-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="status" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                        Status <span class="text-red-500">*</span>
                    </label>
                    <select id="status" name="status"
                            class="w-full bg-slate-50 dark:bg-black/20 border text-slate-900 dark:text-white rounded-lg px-3 py-2 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-cyan-400 focus:border-blue-500 dark:focus:border-cyan-400 transition
                                   {{ $errors->has('status') ? 'border-red-400' : 'border-slate-200 dark:border-white/10' }}">
                        <option value="unpaid"    {{ old('status', 'unpaid') === 'unpaid'    ? 'selected' : '' }}>Unpaid</option>
                        <option value="paid"      {{ old('status') === 'paid'      ? 'selected' : '' }}>Paid</option>
                        <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                    @error('status')<p class="mt-1 text-xs text-red-500 dark:text-red-400">{{ $message }}</p>@enderror
                </div>

            </div>
        </div>

        {{-- ── Actions ── --}}
        <div class="flex items-center gap-3 pt-1">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 dark:bg-cyan-400 dark:hover:bg-cyan-300 text-white dark:text-slate-950 text-sm font-semibold px-5 py-2.5 rounded-lg transition-colors">
                Save Card
            </button>
            <a href="{{ route('cards.index') }}"
               class="text-sm font-medium text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors">
                Cancel
            </a>
        </div>

    </form>

@endsection

@push('scripts')
<script>
    // ── Patient mode switcher ──────────────────────────────────────
    var currentMode = '{{ (old("name") || $errors->has("name") || $errors->has("age") || $errors->has("gender") || $errors->has("phone")) ? "new" : "existing" }}';

    function switchMode(mode) {
        currentMode = mode;

        var sectionExisting = document.getElementById('section-existing');
        var sectionNew      = document.getElementById('section-new');
        var btnExisting     = document.getElementById('btn-existing');
        var btnNew          = document.getElementById('btn-new');

        var activeClasses   = ['bg-blue-600', 'dark:bg-cyan-400', 'text-white', 'dark:text-slate-950', 'border-transparent'];
        var inactiveClasses = ['bg-transparent', 'text-slate-600', 'dark:text-slate-400', 'border-slate-200', 'dark:border-white/10', 'hover:bg-slate-100', 'dark:hover:bg-white/8'];

        if (mode === 'existing') {
            sectionExisting.classList.remove('hidden');
            sectionNew.classList.add('hidden');

            // Disable new-patient inputs so they don't trigger validation
            sectionNew.querySelectorAll('input, select').forEach(function(el) { el.disabled = true; });
            sectionExisting.querySelectorAll('input, select').forEach(function(el) { el.disabled = false; });

            activeClasses.forEach(function(c) { btnExisting.classList.add(c); });
            inactiveClasses.forEach(function(c) { btnExisting.classList.remove(c); });
            inactiveClasses.forEach(function(c) { btnNew.classList.add(c); });
            activeClasses.forEach(function(c) { btnNew.classList.remove(c); });
        } else {
            sectionNew.classList.remove('hidden');
            sectionExisting.classList.add('hidden');

            // Disable existing-patient select
            sectionExisting.querySelectorAll('input, select').forEach(function(el) { el.disabled = true; });
            sectionNew.querySelectorAll('input, select').forEach(function(el) { el.disabled = false; });

            activeClasses.forEach(function(c) { btnNew.classList.add(c); });
            inactiveClasses.forEach(function(c) { btnNew.classList.remove(c); });
            inactiveClasses.forEach(function(c) { btnExisting.classList.add(c); });
            activeClasses.forEach(function(c) { btnExisting.classList.remove(c); });
        }
    }

    // Apply correct initial mode on page load (handles validation redirects)
    switchMode(currentMode);
</script>
@endpush
