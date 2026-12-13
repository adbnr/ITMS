<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center h-9 px-4 bg-rose-600 border border-rose-600 rounded-md font-medium text-xs text-white hover:bg-rose-700 active:bg-rose-800 focus:outline-none focus:ring-2 focus:ring-rose-600 focus:ring-offset-1 transition duration-150']) }}>
    {{ $slot }}
</button>
