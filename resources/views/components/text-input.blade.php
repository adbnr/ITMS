@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'h-9 px-3 text-sm text-slate-900 bg-white border border-slate-200 rounded focus:border-blue-600 focus:ring-1 focus:ring-blue-600 placeholder:text-slate-400 disabled:bg-slate-50 disabled:text-slate-500']) }}>
