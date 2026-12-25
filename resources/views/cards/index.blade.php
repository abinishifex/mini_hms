@extends('layouts.app')

@section('page_title', 'Patient Card')

@section('content')

    {{-- ── Page header ── --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl font-bold text-slate-900 dark:text-white">Patient Card</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Visit history and billing overview per patient</p>
        </div>
        <a href="{{ route('cards.create') }}"
           class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 dark:bg-cyan-400 dark:hover:bg-cyan-300 text-white dark:text-slate-950 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Register Card
        </a>
    </div>

    {{-- ── Summary table ── --}}
    <div class="bg-white dark:bg-[#22282f] border border-slate-200 dark:border-white/10 rounded-xl overflow-hidden">

        @if($patients->isEmpty())
            <div class="text-center py-16">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto mb-3 text-slate-300 dark:text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0"/>
                </svg>
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">No patients found.</p>
                <p class="text-xs mt-1 text-slate-400 dark:text-slate-500">Register a patient first, then add their card.</p>
            </div>
        @else
            <table class="min-w-full divide-y divide-slate-100 dark:divide-white/5">
                <thead class="bg-slate-50 dark:bg-black/20">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Patient Name</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Phone</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Total Visits</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Last Visit</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Total Paid</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-white/5">
                    @foreach($patients as $row)
                        <tr class="hover:bg-slate-50 dark:hover:bg-white/3 transition-colors">
                            <td class="px-5 py-3.5 text-sm font-medium text-slate-900 dark:text-white">{{ $row->name }}</td>
                            <td class="px-5 py-3.5 text-sm text-slate-500 dark:text-slate-400">{{ $row->phone }}</td>
                            <td class="px-5 py-3.5 text-sm text-slate-500 dark:text-slate-400">{{ $row->total_visits }}</td>
                            <td class="px-5 py-3.5 text-sm text-slate-500 dark:text-slate-400">
                                @if($row->last_visited_date)
                                    {{ \Carbon\Carbon::parse($row->last_visited_date)->format('M d, Y') }}
                                @else
                                    <span class="text-slate-400 dark:text-slate-500 italic">No visits yet</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-sm text-slate-500 dark:text-slate-400">
                                {{ number_format($row->total_paid, 2) }}
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('cards.patient.history', $row->id) }}"
                                   class="inline-flex items-center gap-1 text-xs font-medium text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 bg-blue-50 dark:bg-blue-500/10 hover:bg-blue-100 dark:hover:bg-blue-500/20 px-3 py-1.5 rounded-md transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                    </svg>
                                    Show More
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Pagination --}}
            @if($patients->hasPages())
                <div class="px-5 py-4 border-t border-slate-100 dark:border-white/5">
                    {{ $patients->links() }}
                </div>
            @endif
        @endif

    </div>

@endsection
