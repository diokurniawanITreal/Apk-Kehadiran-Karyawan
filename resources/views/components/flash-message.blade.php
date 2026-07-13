@if (session('success'))
    <div class="flex items-center p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 border border-green-300" role="alert">
        <svg class="shrink-0 inline w-4 h-4 me-3" fill="currentColor" viewBox="0 0 20 20"><path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.36 6.14-4 4a.75.75 0 0 1-1.06 0l-2-2a.75.75 0 1 1 1.06-1.06L8.8 9.03l3.47-3.47a.75.75 0 1 1 1.09 1.08Z"/></svg>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if (session('error'))
    <div class="flex items-center p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-300" role="alert">
        <svg class="shrink-0 inline w-4 h-4 me-3" fill="currentColor" viewBox="0 0 20 20"><path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm0 13.75a1.13 1.13 0 1 1 0-2.25 1.13 1.13 0 0 1 0 2.25Zm.94-4.69a.94.94 0 0 1-1.88 0V5.31a.94.94 0 1 1 1.88 0Z"/></svg>
        <span>{{ session('error') }}</span>
    </div>
@endif

@error('email')
    <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-300">{{ $message }}</div>
@enderror
