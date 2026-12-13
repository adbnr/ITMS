<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center h-9 px-4 bg-white border border-slate-200 rounded-md font-medium text-xs text-slate-700 hover:bg-slate-50 hover:border-slate-300 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-1 disabled:opacity-40 transition duration-150']) }}>
    {{ $slot }}
</button>
