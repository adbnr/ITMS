<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center h-9 px-4 bg-slate-900 border border-slate-900 rounded-md font-medium text-xs text-white hover:bg-slate-800 active:bg-slate-950 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-1 transition duration-150']) }}>
    {{ $slot }}
</button>
