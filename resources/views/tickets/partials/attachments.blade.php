@php
    $attachments = $attachments ?? collect();
    $maxPreview = 6;
@endphp

@if ($attachments->isNotEmpty())
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 10px;">
        @foreach ($attachments->take($maxPreview) as $attachment)
            @php
                $isImage = in_array($attachment->mime_type, ['image/png', 'image/jpeg', 'image/jpg', 'image/gif', 'image/webp']);
                $url = asset('storage/' . $attachment->file_path);
            @endphp

            <div style="border: 1px solid var(--border-color); border-radius: 8px; overflow: hidden; background: #f9fafb;">
                @if ($isImage)
                    <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" style="display: block; line-height: 0;">
                        <img src="{{ $url }}" alt="{{ $attachment->file_name }}"
                             style="width: 100%; height: 110px; object-fit: cover; display: block; background: #e5e7eb;">
                    </a>
                @else
                    <a href="{{ $url }}" download="{{ $attachment->file_name }}"
                       style="display: flex; align-items: center; justify-content: center; height: 110px; text-decoration: none; color: var(--text-muted);">
                        <span style="font-size: 32px;">📎</span>
                    </a>
                @endif
                <div style="padding: 6px 8px; border-top: 1px solid var(--border-color);">
                    <div title="{{ $attachment->file_name }}"
                         style="font-size: 11px; color: var(--text-secondary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        {{ $attachment->file_name }}
                    </div>
                    <div style="font-size: 10px; color: var(--text-muted); margin-top: 2px;">
                        {{ $attachment->file_size_for_humans }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if ($attachments->count() > $maxPreview)
        <div style="margin-top: 8px; font-size: 12px; color: var(--text-muted);">
            + {{ $attachments->count() - $maxPreview }} lampiran lainnya
        </div>
    @endif
@endif
