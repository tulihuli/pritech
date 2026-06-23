<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Tracker Infrastructure</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900 font-sans leading-normal tracking-normal">
    <nav class="bg-slate-800 p-4 text-white shadow-md mb-8">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex gap-6 font-semibold">
                <a href="{{ route('projects.index') }}" class="hover:text-blue-400">Projects Workspace</a>
                <a href="{{ route('issues.index') }}" class="hover:text-blue-400">Issues Master Ledger</a>
                <a href="{{ route('tags.index') }}" class="hover:text-blue-400">Taxonomy Tags</a>
            </div>
            <div>
                @auth
                    <span class="text-xs text-slate-400 mr-2">Token Identity:</span>
                    <span class="font-bold text-green-400 text-sm">{{ auth()->user()->name }}</span>
                @else
                    <a href="/login-as-owner" class="bg-blue-600 px-3 py-1.5 text-xs font-bold rounded shadow hover:bg-blue-500 transition-all">Simulate Owner LogIn</a>
                @endauth
            </div>
        </div>
    </nav>
    <main class="container mx-auto px-4 max-w-6xl pb-24">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 shadow-sm font-medium">
                {{ session('success') }}
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>