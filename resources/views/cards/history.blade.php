@extends('layouts.app')

@section('page_title', 'Patient History')

@section('content')

    {{-- ── Patient profile header ── --}}
    <div class="flex items-start justify-between mb-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('cards.index') }}"
               class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-white/8 hover:bg-slate-200 dark:hover:bg-white/15 flex items-center justify-center text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-xl font-bold text-slate-900 dark:text-white">{{ $patient->name }}</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">
                    {{ $patient->phone }}
                    @if($patient->age) &nbsp;&middot;&nbsp; {{ $patient->age }} yrs @endif
                    @if($patient->gender) &nbsp;&middot;&nbsp; {{ ucfirst($patient->gender) }} @endif
                </p>
            </div>
        </div>

        <a href="{{ route('cards.create', ['patient_id' => $patient->id]) }}"
           class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 dark:bg-cyan-400 dark:hover:bg-cyan-300 text-white dark:text-slate-950 text-sm font-medium px-4 py-2 rounded-lg transition-colors shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            New Visit Card
        </a>
    </div>

    {{-- ── Visit history table ── --}}
    <div class="bg-white dark:bg-[#22282f] border border-slate-200 dark:border-white/10 rounded-xl overflow-hidden">

        @if($stories->isEmpty())
            <div class="text-center py-16">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto mb-3 text-slate-300 dark:text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">No visit cards yet.</p>
                <p class="text-xs mt-1 text-slate-400 dark:text-slate-500">Use the button above to add the first visit card.</p>
            </div>
        @else
            <table class="min-w-full divide-y divide-slate-100 dark:divide-white/5">
                <thead class="bg-slate-50 dark:bg-black/20">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">#</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Visited Date</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Price (ETB)</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-white/5">
                    @foreach($stories as $index => $story)
                        <tr class="hover:bg-slate-50 dark:hover:bg-white/3 transition-colors">

                            {{-- Row number --}}
                            <td class="px-5 py-3.5 text-sm text-slate-400 dark:text-slate-500">{{ $index + 1 }}</td>

                            {{-- Visited date --}}
                            <td class="px-5 py-3.5 text-sm text-slate-900 dark:text-white font-medium">
                                {{ $story->visited_date->format('M d, Y') }}
                                <span class="block text-xs text-slate-400 dark:text-slate-500 font-normal">
                                    {{ $story->visited_date->format('H:i') }}
                                </span>
                            </td>

                            {{-- Price --}}
                            <td class="px-5 py-3.5 text-sm text-slate-500 dark:text-slate-400">
                                {{ number_format($story->price, 2) }}
                            </td>

                            {{-- Status badge --}}
                            <td class="px-5 py-3.5 text-sm">
                                @if($story->status === 'completed')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-400">
                                        Completed
                                    </span>
                                @elseif($story->status === 'paid')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 dark:bg-blue-500/15 text-blue-700 dark:text-blue-400">
                                        Paid
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-yellow-100 dark:bg-yellow-500/15 text-yellow-700 dark:text-yellow-400">
                                        Unpaid
                                    </span>
                                @endif
                            </td>

                            {{-- Inline PATCH action forms --}}
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">

                                    {{-- Mark Paid — shown when unpaid --}}
                                    @if($story->status === 'unpaid')
                                        <form action="{{ route('cards.updateStatus', $story) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="paid">
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1 text-xs font-medium text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 bg-blue-50 dark:bg-blue-500/10 hover:bg-blue-100 dark:hover:bg-blue-500/20 px-3 py-1.5 rounded-md transition-colors">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                Mark Paid
                                            </button>
                                        </form>
                                    @endif

                                    {{-- Mark Completed — shown when paid --}}
                                    @if($story->status === 'paid')
                                        <form action="{{ route('cards.updateStatus', $story) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="completed">
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1 text-xs font-medium text-emerald-600 dark:text-emerald-400 hover:text-emerald-700 dark:hover:text-emerald-300 bg-emerald-50 dark:bg-emerald-500/10 hover:bg-emerald-100 dark:hover:bg-emerald-500/20 px-3 py-1.5 rounded-md transition-colors">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                Mark Completed
                                            </button>
                                        </form>
                                    @endif

                                    {{-- Completed label when no actions available --}}
                                    @if($story->status === 'completed')
                                        <span class="text-xs text-slate-400 dark:text-slate-500 italic">No actions</span>
                                    @endif

                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

    </div>

@endsection
