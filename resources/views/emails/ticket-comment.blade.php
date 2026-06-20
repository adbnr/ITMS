@php
    $recipientName = $reporterName ?? $ticket->reporter->full_name ?? $ticket->creator->name ?? 'User';
@endphp
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"></head>
<body style="margin:0; padding:0; background-color:#f4f7fa;">
    <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background-color:#f4f7fa; padding:40px 0;">
        <tr><td align="center">
            <table width="600" cellpadding="0" cellspacing="0" role="presentation" style="background-color:#ffffff; border-radius:12px; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,0.06);">
                {{-- Header --}}
                <tr>
                    <td style="background:linear-gradient(135deg, #1e3a5f 0%, #3182ce 100%); padding:28px 40px;">
                        <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                            <tr>
                                <td>
                                    <table cellpadding="0" cellspacing="0" role="presentation">
                                        <tr>
                                            <td style="background:#ffffff; border-radius:8px; padding:4px; line-height:0;">
                                                <img src="{{ url('/logo.png') }}" alt="IT Helpdesk" width="40" height="40" style="display:block; border-radius:6px;">
                                            </td>
                                            <td style="padding-left:12px;">
                                                <h1 style="margin:0; font-size:24px; font-weight:800; font-family:'Inter','Segoe UI',sans-serif;">
                                                    <span style="color:#ffffff;">IT HELP</span><span style="color:#f6ad55;">DESK</span>
                                                </h1>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                                <td align="right" valign="middle">
                                    <span style="display:inline-block; background:rgba(255,255,255,0.15); color:#ffffff; font-size:11px; font-weight:700; font-family:'Inter','Segoe UI',sans-serif; padding:5px 14px; border-radius:20px;">Balasan Baru</span>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                {{-- ═══════════════════════════════════════════════════ --}}
                {{-- ─── INDONESIAN VERSION ─── --}}
                {{-- ═══════════════════════════════════════════════════ --}}

                {{-- Greeting --}}
                <tr>
                    <td style="padding:32px 40px 0;">
                        <p style="margin:0 0 16px; font-size:20px; font-weight:800; font-family:'Inter','Segoe UI',sans-serif; color:#1f2937;">Halo, {{ $recipientName }}</p>
                        <p style="margin:0 0 24px; font-size:14px; line-height:1.7; font-family:'Inter','Segoe UI',sans-serif; color:#6b7280;">
                            Ada balasan baru pada tiket Anda dari <strong>{{ $comment->user->name ?? 'Tim IT' }}</strong>:
                        </p>
                    </td>
                </tr>

                {{-- Comment Box --}}
                <tr>
                    <td style="padding:0 40px;">
                        <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background:#f0f9ff; border-radius:12px; border-left:4px solid #3b82f6;">
                            <tr><td style="padding:20px 24px;">
                                <p style="margin:0; font-size:14px; color:#1e3a5f; line-height:1.7;">{{ $comment->body }}</p>
                                <p style="margin:12px 0 0; font-size:12px; color:#9ca3af;">{{ $comment->created_at->format('d M Y, H:i') }}</p>
                            </td></tr>
                        </table>
                    </td>
                </tr>

                {{-- Ticket Ref --}}
                <tr>
                    <td style="padding:16px 40px 0;">
                        <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background:#f9fafb; border-radius:8px; border:1px solid #e5e7eb;">
                            <tr><td style="padding:12px 20px;">
                                <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                    <tr>
                                        <td style="font-size:12px; color:#9ca3af; font-weight:600;">Ticket</td>
                                        <td align="right" style="font-size:13px; color:#1e3a5f; font-weight:700; font-family:monospace;">{{ $ticket->ticket_number }}</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size:12px; color:#9ca3af; font-weight:600; padding-top:4px;">Judul</td>
                                        <td align="right" style="font-size:13px; color:#4b5563; padding-top:4px;">{{ Str::limit($ticket->title, 40) }}</td>
                                    </tr>
                                </table>
                            </td></tr>
                        </table>
                    </td>
                </tr>

                {{-- CTA --}}
                <tr>
                    <td align="center" style="padding:28px 40px 16px;">
                        <a href="{{ route('helpdesk.track') }}" style="display:inline-block; padding:14px 40px; font-size:14px; font-weight:700; font-family:'Inter','Segoe UI',sans-serif; color:#ffffff; text-decoration:none; border-radius:8px; background:linear-gradient(135deg, #1e3a5f, #3182ce);">
                            Lacak Status Ticket &rarr;
                        </a>
                    </td>
                </tr>

                {{-- ─── Dashed Divider ─── --}}
                <tr><td style="padding:0 40px;"><hr style="border:none; border-top:2px dashed #e5e7eb; margin:0;"></td></tr>

                {{-- ═══════════════════════════════════════════════════ --}}
                {{-- ─── 简体中文 VERSION ─── --}}
                {{-- ═══════════════════════════════════════════════════ --}}

                {{-- Greeting --}}
                <tr>
                    <td style="padding:32px 40px 0;">
                        <p style="margin:0 0 16px; font-size:20px; font-weight:800; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; color:#1f2937;">你好，{{ $recipientName }}</p>
                        <p style="margin:0 0 24px; font-size:14px; line-height:1.7; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; color:#6b7280;">
                            您的工单有新回复，来自 <strong>{{ $comment->user->name ?? 'IT团队' }}</strong>：
                        </p>
                    </td>
                </tr>

                {{-- Comment Box (Chinese) --}}
                <tr>
                    <td style="padding:0 40px;">
                        <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background:#f0f9ff; border-radius:12px; border-left:4px solid #3b82f6;">
                            <tr><td style="padding:20px 24px;">
                                <p style="margin:0; font-size:14px; color:#1e3a5f; line-height:1.7; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif;">{{ $comment->body }}</p>
                                <p style="margin:12px 0 0; font-size:12px; color:#9ca3af; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif;">{{ $comment->created_at->format('d M Y, H:i') }}</p>
                            </td></tr>
                        </table>
                    </td>
                </tr>

                {{-- Ticket Ref (Chinese) --}}
                <tr>
                    <td style="padding:16px 40px 0;">
                        <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background:#f9fafb; border-radius:8px; border:1px solid #e5e7eb;">
                            <tr><td style="padding:12px 20px;">
                                <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                    <tr>
                                        <td style="font-size:12px; color:#9ca3af; font-weight:600; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif;">工单号</td>
                                        <td align="right" style="font-size:13px; color:#1e3a5f; font-weight:700; font-family:monospace;">{{ $ticket->ticket_number }}</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size:12px; color:#9ca3af; font-weight:600; padding-top:4px; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif;">标题</td>
                                        <td align="right" style="font-size:13px; color:#4b5563; padding-top:4px; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif;">{{ Str::limit($ticket->title, 40) }}</td>
                                    </tr>
                                </table>
                            </td></tr>
                        </table>
                    </td>
                </tr>

                {{-- CTA (Chinese) --}}
                <tr>
                    <td align="center" style="padding:28px 40px 16px;">
                        <a href="{{ route('helpdesk.track') }}" style="display:inline-block; padding:14px 40px; font-size:14px; font-weight:700; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; color:#ffffff; text-decoration:none; border-radius:8px; background:linear-gradient(135deg, #1e3a5f, #3182ce);">
                            追踪工单状态 &rarr;
                        </a>
                    </td>
                </tr>

                {{-- Divider --}}
                <tr><td style="padding:0 40px;"><hr style="border:none; border-top:1px solid #e5e7eb; margin:0;"></td></tr>

                {{-- Footer --}}
                <tr>
                    <td style="padding:24px 40px 28px; text-align:center;">
                        <p style="margin:0 0 4px; font-size:13px; font-weight:700; color:#4b5563;">IT HELP<span style="color:#e8913a;">DESK</span></p>
                        <p style="margin:0; font-size:11px; color:#d1d5db;">Email ini dikirim otomatis, mohon tidak membalas email ini. / 此邮件为自动发送，请勿回复。</p>
                    </td>
                </tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
