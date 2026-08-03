@extends('layouts.app')

@section('content')
<div class="py-8 bg-slate-950 min-h-screen text-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6 pb-4 border-b border-slate-800">
            <div>
                <p class="text-xs font-semibold text-sky-400 uppercase tracking-wider mb-1">Employee Management / Documents</p>
                <h1 class="text-2xl font-bold text-white flex items-center gap-3">
                    {{ $employee->name }}
                    <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-sky-500/10 text-sky-400 border border-sky-500/20">ID: #{{ $employee->id }}</span>
                </h1>
            </div>
            <a href="{{ route('employees.index') }}" class="px-4 py-2 rounded-xl bg-slate-900 border border-slate-800 text-slate-300 hover:text-white transition text-sm font-medium">
                &larr; Back to Directory
            </a>
        </div>

        {{-- Alerts --}}
        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-400 text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Main Layout --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            
            {{-- Upload Form (4 Cols) --}}
            <div class="lg:col-span-4">
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl sticky top-6">
                    <h2 class="text-base font-semibold text-white mb-4 pb-3 border-b border-slate-800">Upload Document</h2>

                    <form action="{{ route('employees.documents.store', $employee->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-medium text-slate-300 uppercase mb-1">Document Type *</label>
                            <input type="text" name="document_type" value="{{ old('document_type') }}" placeholder="e.g. Passport, Contract" required
                                   class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-slate-200 text-sm focus:outline-none focus:border-sky-500">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-300 uppercase mb-1">Reference Number</label>
                            <input type="text" name="document_number" value="{{ old('document_number') }}" placeholder="e.g. DOC-001"
                                   class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-slate-200 text-sm focus:outline-none focus:border-sky-500">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-300 uppercase mb-1">Attach File *</label>
                            <input type="file" name="document_file_path" required
                                   class="w-full text-xs text-slate-400 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-sky-600 file:text-white hover:file:bg-sky-500 file:cursor-pointer bg-slate-950 border border-slate-800 rounded-xl p-2">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-300 uppercase mb-1">Remarks</label>
                            <textarea name="remarks" rows="2" placeholder="Optional notes..."
                                      class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-slate-200 text-sm focus:outline-none focus:border-sky-500">{{ old('remarks') }}</textarea>
                        </div>

                        <button type="submit" class="w-full py-2.5 rounded-xl bg-sky-600 hover:bg-sky-500 text-white font-semibold transition text-sm shadow-lg shadow-sky-900/20">
                            Upload File
                        </button>
                    </form>
                </div>
            </div>

            {{-- Records Table (8 Cols) --}}
            <div class="lg:col-span-8">
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl">
                    <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-800">
                        <h2 class="text-base font-semibold text-white">Document Records</h2>
                        <span class="text-xs text-slate-400">Total: {{ count($documents) }}</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-slate-800 text-[11px] font-semibold text-slate-400 uppercase tracking-wider bg-slate-950/50">
                                    <th class="py-3 px-3">Type</th>
                                    <th class="py-3 px-3">Ref No.</th>
                                    <th class="py-3 px-3">Remarks</th>
                                    <th class="py-3 px-3">Date</th>
                                    <th class="py-3 px-3 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800/60 text-sm text-slate-300">
                                @forelse($documents as $doc)
                                    <tr class="hover:bg-slate-800/40 transition">
                                        <td class="py-3.5 px-3 font-medium text-white">{{ $doc->document_type }}</td>
                                        <td class="py-3.5 px-3 text-slate-400 font-mono text-xs">{{ $doc->document_number ?? '—' }}</td>
                                        <td class="py-3.5 px-3 text-slate-400 text-xs truncate max-w-xs">{{ $doc->remarks ?? '—' }}</td>
                                        <td class="py-3.5 px-3 text-slate-400 text-xs">{{ $doc->created_at->format('d M Y') }}</td>
                                        <td class="py-3.5 px-3 text-center">
                                            <div class="flex items-center justify-center gap-1.5">
                                               @if($doc->document_file_path)
    <a href="{{ Storage::disk('s3')->url($doc->document_file_path) }}" target="_blank" title="View Document"
       class="p-2 rounded-lg bg-slate-800 hover:bg-sky-650 text-slate-300 hover:text-white transition">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
        </svg>
    </a>
@endif

                                                <form action="{{ route('employees.documents.destroy', $doc->id) }}" method="POST" onsubmit="return confirm('Delete this document?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" title="Delete"
                                                            class="p-2 rounded-lg bg-slate-800 hover:bg-rose-600 text-slate-300 hover:text-white transition">
                                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-8 text-center text-slate-500 text-sm">No documents found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection