@extends('layouts.app')

@define $issueContextId = $issue->id

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white p-6 rounded shadow-sm border border-gray-200">
            <span class="text-xs uppercase tracking-wider font-bold px-2 py-1 rounded bg-slate-100 text-slate-600">{{ $issue->project->name }}</span>
            <h1 class="text-3xl font-bold mt-2 text-gray-800">{{ $issue->title }}</h1>
            <p class="text-gray-600 mt-4 leading-relaxed">{{ $issue->description ?? 'No tracking logs documentation supplied.' }}</p>
        </div>

        <div class="bg-white p-6 rounded shadow-sm border border-gray-200">
            <h2 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4">Activity Stream Comments Loop</h2>
            
            <div id="comments-container" class="space-y-3 mb-4"></div>
            <button id="load-more-btn" onclick="fetchComments()" class="w-full py-2 bg-slate-100 text-slate-700 text-sm font-semibold rounded hover:bg-slate-200 hidden transition-colors">Load Older Entries</button>
            
            <form id="comment-async-form" onsubmit="submitComment(event)" class="mt-6 pt-6 border-t border-gray-100">
                <h3 class="text-sm font-bold text-gray-700 mb-3 uppercase tracking-wider">Append Discussion Record Entry</h3>
                <div id="comment-errors" class="hidden bg-red-50 border border-red-200 text-red-600 p-3 rounded mb-3 text-xs font-semibold"></div>
                
                <div class="grid grid-cols-1 gap-3">
                    <input type="text" name="author_name" placeholder="Team Member Operator Name" class="border p-2 rounded text-sm w-full bg-slate-50" required>
                    <textarea name="body" rows="3" placeholder="Write logs entry text summary description..." class="border p-2 rounded text-sm w-full bg-slate-50" required></textarea>
                    <button type="submit" class="bg-blue-600 text-white font-bold px-4 py-2 rounded text-sm hover:bg-blue-700 w-max transition-all shadow-sm">Submit Comment</button>
                </div>
            </form>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-white p-6 rounded shadow border border-gray-200 space-y-4">
            <div>
                <span class="text-xs font-bold text-gray-400 block uppercase">Lifecycle Phase State</span>
                <span class="inline-block px-2.5 py-1 text-xs font-bold uppercase rounded tracking-wide bg-blue-100 text-blue-800 mt-1">{{ $issue->status }}</span>
            </div>
            <div>
                <span class="text-xs font-bold text-gray-400 block uppercase">Urgency Execution Priority</span>
                <span class="inline-block px-2.5 py-1 text-xs font-bold uppercase rounded tracking-wide bg-amber-100 text-amber-800 mt-1">{{ $issue->priority }}</span>
            </div>
        </div>

        <div class="bg-white p-6 rounded shadow border border-gray-200">
            <div class="flex justify-between items-center mb-3 border-b pb-2">
                <h3 class="font-bold text-gray-700 uppercase tracking-wide text-xs">Taxonomy Meta Tags</h3>
                <button onclick="toggleTagModal(true)" class="text-xs text-blue-600 hover:underline font-semibold">Sync Tags</button>
            </div>
            <div id="tag-board" class="flex flex-wrap gap-1">
                @foreach($issue->tags as $tag)
                    <span class="px-2 py-0.5 text-xs font-bold rounded text-white" style="background-color: {{ $tag->color ?? '#64748B' }}">{{ $tag->name }}</span>
                @endforeach
            </div>
        </div>

        <div class="bg-white p-6 rounded shadow border border-gray-200">
            <div class="flex justify-between items-center mb-3 border-b pb-2">
                <h3 class="font-bold text-gray-700 uppercase tracking-wide text-xs">Assigned Team Members</h3>
                <button onclick="toggleUserModal(true)" class="text-xs text-blue-600 hover:underline font-semibold">Sync Members</button>
            </div>
            <div id="assignee-board" class="flex flex-wrap gap-1">
                @foreach($issue->assignees as $user)
                    <span class="px-2 py-0.5 text-xs font-semibold bg-slate-100 text-slate-700 rounded border">{{ $user->name }}</span>
                @endforeach
            </div>
        </div>
    </div>
</div>

<div id="tag-modal-overlay" class="hidden fixed inset-0 bg-slate-900/40 backdrop-blur-sm flex items-center justify-center z-50">
    <div class="bg-white w-full max-w-sm rounded shadow-xl p-6 border">
        <h3 class="font-bold text-lg mb-3 text-gray-800">Map Classification Tags</h3>
        <form id="tag-sync-form" onsubmit="handleTagSync(event)">
            <div class="space-y-2 max-h-48 overflow-y-auto border p-3 rounded mb-4 bg-gray-50">
                @foreach(\App\Models\Tag::all() as $tag)
                    <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer p-1 rounded hover:bg-white">
                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}" {{ $issue->tags->contains($tag->id) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600">
                        <span class="w-3 h-3 rounded-full" style="background-color: {{ $tag->color }}"></span>
                        <span>{{ $tag->name }}</span>
                    </label>
                @endforeach
            </div>
            <div class="flex justify-end gap-2 text-sm font-semibold">
                <button type="button" onclick="toggleTagModal(false)" class="px-4 py-2 text-gray-500">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded shadow">Apply Tags</button>
            </div>
        </form>
    </div>
</div>

<div id="user-modal-overlay" class="hidden fixed inset-0 bg-slate-900/40 backdrop-blur-sm flex items-center justify-center z-50">
    <div class="bg-white w-full max-w-sm rounded shadow-xl p-6 border">
        <h3 class="font-bold text-lg mb-3 text-gray-800">Assign Operations Group</h3>
        <form id="user-sync-form" onsubmit="handleUserSync(event)">
            <div class="space-y-2 max-h-48 overflow-y-auto border p-3 rounded mb-4 bg-gray-50">
                @foreach(\App\Models\User::all() as $user)
                    <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer p-1 rounded hover:bg-white">
                        <input type="checkbox" name="users[]" value="{{ $user->id }}" {{ $issue->assignees->contains($user->id) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600">
                        <span>{{ $user->name }}</span>
                    </label>
                @endforeach
            </div>
            <div class="flex justify-end gap-2 text-sm font-semibold">
                <button type="button" onclick="toggleUserModal(false)" class="px-4 py-2 text-gray-500">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded shadow">Save Allocation</button>
            </div>
        </form>
    </div>
</div>

<script>
    const issueId = @json($issue->id);
    let nextCommentUrl = `/issues/${issueId}/comments`;

    function toggleTagModal(show) { document.getElementById('tag-modal-overlay').classList.toggle('hidden', !show); }
    function toggleUserModal(show) { document.getElementById('user-modal-overlay').classList.toggle('hidden', !show); }

    // Async Fetch Comments Implementation
    async function fetchComments() {
        if (!nextCommentUrl) return;
        const res = await fetch(nextCommentUrl);
        const data = await res.json();
        
        const container = document.getElementById('comments-container');
        data.data.forEach(comment => {
            container.insertAdjacentHTML('beforeend', renderCommentHtml(comment));
        });
        
        nextCommentUrl = data.next_page_url;
        document.getElementById('load-more-btn').classList.toggle('hidden', !nextCommentUrl);
    }

    function renderCommentHtml(comment) {
        return `
            <div class="bg-slate-50 p-4 rounded border text-sm shadow-sm">
                <div class="flex justify-between text-xs text-slate-500 font-bold mb-1">
                    <span class="text-slate-800">${comment.author_name}</span>
                    <span>${new Date(comment.created_at).toLocaleDateString()}</span>
                </div>
                <p class="text-gray-700 font-normal leading-relaxed">${comment.body}</p>
            </div>`;
    }

    async function submitComment(e) {
        e.preventDefault();
        const errDiv = document.getElementById('comment-errors');
        errDiv.classList.add('hidden');
        
        const form = e.target;
        const payload = new FormData(form);

        const res = await fetch(`/issues/${issueId}/comments`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            body: payload
        });

        if (res.status === 201) {
            const freshComment = await res.json();
            document.getElementById('comments-container').insertAdjacentHTML('afterbegin', renderCommentHtml(freshComment));
            form.reset();
        } else {
            const errs = await res.json();
            errDiv.innerHTML = Object.values(errs.errors).flat().join('<br>');
            errDiv.classList.remove('hidden');
        }
    }

    async function handleTagSync(e) {
        e.preventDefault();
        const res = await fetch(`/issues/${issueId}/tags/sync`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            body: new FormData(e.target)
        });
        if (res.ok) {
            const data = await res.json();
            document.getElementById('tag-board').innerHTML = data.tags.map(t => `
                <span class="px-2 py-0.5 text-xs font-bold rounded text-white" style="background-color: ${t.color ?? '#64748B'}">${t.name}</span>
            `).join('');
            toggleTagModal(false);
        }
    }

    async function handleUserSync(e) {
        e.preventDefault();
        const res = await fetch(`/issues/${issueId}/assignees/sync`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            body: new FormData(e.target)
        });
        if (res.ok) {
            const data = await res.json();
            document.getElementById('assignee-board').innerHTML = data.assignees.map(u => `
                <span class="px-2 py-0.5 text-xs font-semibold bg-slate-100 text-slate-700 rounded border">${u.name}</span>
            `).join('');
            toggleUserModal(false);
        }
    }

    document.addEventListener("DOMContentLoaded", fetchComments);
</script>
@endsection