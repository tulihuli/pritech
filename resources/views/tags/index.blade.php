@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">
    
    <div class="bg-white p-6 rounded shadow border border-gray-200 h-fit">
        <h2 class="text-lg font-bold text-gray-800 mb-4">Create Global Tag</h2>
        
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 p-3 rounded mb-4 text-xs font-bold">
                @foreach ($errors->all() as $error)<div>• {{ $error }}</div>@endforeach
            </div>
        @endif

        <form action="{{ route('tags.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase">Tag Name</label>
                <input type="text" name="name" class="w-full border p-2 rounded mt-1 bg-slate-50 text-sm font-semibold" placeholder="e.g., Hotfix, Documentation" required>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase">Label Indicator Color</label>
                <input type="color" name="color" value="#3B82F6" class="w-full h-10 border p-1 rounded mt-1 bg-slate-50 cursor-pointer">
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2 rounded text-sm shadow hover:bg-blue-700 transition-all">
                Register Label
            </button>
        </form>
    </div>

    <div class="md:col-span-2 bg-white p-6 rounded shadow border border-gray-200">
        <h1 class="text-xl font-bold text-gray-800 mb-2">Global System Taxonomy Registry</h1>
        <p class="text-xs text-slate-500 mb-6">System-wide labels cross-linked across project tracking pipelines.</p>

        <div class="overflow-hidden border border-slate-100 rounded">
            <table class="w-full border-collapse text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs font-bold uppercase text-slate-500 border-b border-slate-100">
                    <tr>
                        <th class="px-4 py-3">Visual Tag Badge</th>
                        <th class="px-4 py-3">HEX Identification Code</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($tags as $tag)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-4 py-3.5">
                                <span class="px-3 py-1 rounded-full text-xs font-bold text-white shadow-sm" style="background-color: {{ $tag->color ?? '#64748B' }}">
                                    {{ $tag->name }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 font-mono text-xs text-slate-400">
                                {{ strtoupper($tag->color ?? '#64748B') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="px-4 py-8 text-center text-slate-400 font-medium text-xs">
                                No tracking taxonomy metadata labels registered in system database.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection