@extends('layouts.app')

@section('page_title', 'Patient Search')

@section('content')

    {{-- Page header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl font-bold text-white">Patients</h1>
            <p class="text-sm text-[#8da4c0] mt-0.5">Search and manage registered patients</p>
        </div>
        <a href="{{ route('patients.create') }}"
           class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Register Patient
        </a>
    </div>

    {{-- Search --}}
    <form action="{{ route('patients.index') }}" method="GET" class="mb-5">
        <div class="flex gap-3 max-w-lg">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Search by name or phone…"
                   class="flex-1 bg-[#0f1c2e] border border-[#1e3050] text-white placeholder-[#4a6280] rounded-lg px-3 py-2 text-sm
                          focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
            <button type="submit"
                    class="inline-flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                </svg>
                Search
            </button>
            @if(request('search'))
                <a href="{{ route('patients.index') }}"
                   class="inline-flex items-center text-sm text-[#8da4c0] hover:text-white px-3 py-2 rounded-lg border border-[#1e2f47] hover:bg-[#1e2f47] transition-colors">
                    Clear
                </a>
            @endif
        </div>
    </form>

    {{-- Table card --}}
    <div class="bg-[#152035] border border-[#1e2f47] rounded-xl overflow-hidden">
        @if($patients->isEmpty())
            <div class="text-center py-16 text-[#4a6280]">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <p class="text-sm font-medium text-[#8da4c0]">No patients found.</p>
                @if($searchTerm)
                    <p class="text-xs mt-1">No results for "<span class="text-[#c8d8ea]">{{ $searchTerm }}</span>".</p>
                @else
                    <p class="text-xs mt-1">Get started by registering the first patient.</p>
                @endif
            </div>
        @else
            <table class="min-w-full divide-y divide-[#1e2f47]">
                <thead class="bg-[#0f1c2e]">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-[#4a6280] uppercase tracking-wider">Name</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-[#4a6280] uppercase tracking-wider">Age</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-[#4a6280] uppercase tracking-wider">Gender</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-[#4a6280] uppercase tracking-wider">Phone</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-[#4a6280] uppercase tracking-wider">Address</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold text-[#4a6280] uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1a2a40]">
                    @foreach($patients as $patient)
                        <tr class="hover:bg-[#1a2a40] transition-colors">
                            <td class="px-5 py-3.5 text-sm font-medium text-white">{{ $patient->name }}</td>
                            <td class="px-5 py-3.5 text-sm text-[#8da4c0]">{{ $patient->age }}</td>
                            <td class="px-5 py-3.5 text-sm text-[#8da4c0] capitalize">{{ $patient->gender }}</td>
                            <td class="px-5 py-3.5 text-sm text-[#8da4c0]">{{ $patient->phone }}</td>
                            <td class="px-5 py-3.5 text-sm text-[#8da4c0]">{{ $patient->address ?? '—' }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('patients.edit', $patient) }}"
                                       class="inline-flex items-center gap-1 text-xs font-medium text-blue-400 hover:text-blue-300 bg-blue-500/10 hover:bg-blue-500/20 px-3 py-1.5 rounded-md transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 13l6.586-6.586a2 2 0 112.828 2.828L11.828 15.828a2 2 0 01-1.414.586H9v-2a2 2 0 01.586-1.414z"/>
                                        </svg>
                                        Edit
                                    </a>
                                    <form action="{{ route('patients.destroy', $patient) }}" method="POST"
                                          onsubmit="return confirm('Delete patient {{ addslashes($patient->name) }}? This cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center gap-1 text-xs font-medium text-red-400 hover:text-red-300 bg-red-500/10 hover:bg-red-500/20 px-3 py-1.5 rounded-md transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v1h6V4a1 1 0 00-1-1m-4 0h4"/>
                                            </svg>
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Pagination --}}
            @if($patients->hasPages())
                <div class="px-5 py-4 border-t border-[#1e2f47]">
                    {{ $patients->links() }}
                </div>
            @endif
        @endif
    </div>

@endsection
