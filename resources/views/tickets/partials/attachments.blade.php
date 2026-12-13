@php
    $attachments = $attachments ?? collect();
    $maxPreview = 6;
@endphp

@if ($attachments->isNotEmpty())
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2.5">
        @foreach ($attachments->take($maxPreview) as $attachment)
            @php
                $isImage = in_array($attachment->mime_type, ['image/png', 'image/jpeg', 'image/jpg', 'image/gif', 'image/webp']);
                $url = asset('storage/' . $attachment->file_path);
            @endphp

            <div class="border border-slate-200 rounded-md overflow-hidden bg-slate-50">
                @if ($isImage)
                    <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="block">
                        <img src="{{ $url }}" alt="{{ $attachment->file_name }}"
                             class="w-full h-24 object-cover block bg-slate-200">
                    </a>
                @else
                    <a href="{{ $url }}" download="{{ $attachment->file_name }}"
                       class="flex items-center justify-center h-24 text-slate-400 hover:text-slate-700 no-underline">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-7 h-7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>
                    </a>
                @endif
                <div class="px-2 py-1.5 border-t border-slate-200 bg-white">
                    <div title="{{ $attachment->file_name }}" class="text-[11px] font-medium text-slate-700 truncate">
                        {{ $attachment->file_name }}
                    </div>
                    <div class="font-mono text-[10px] text-slate-400 tabular-nums mt-0.5">
                        {{ $attachment->file_size_for_humans }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if ($attachments->count() > $maxPreview)
        <div class="mt-2 text-xs text-slate-500 font-mono">
            + {{ $attachments->count() - $maxPreview }} lampiran lainnya
        </div>
    @endif
@endif
