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
                                    <span style="display:inline-block; background:rgba(255,255,255,0.15); color:#ffffff; font-size:11px; font-weight:700; font-family:'Inter','Segoe UI',sans-serif; padding:5px 14px; border-radius:20px;">Penugasan Baru</span>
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
                        <p style="margin:0 0 16px; font-size:20px; font-weight:800; font-family:'Inter','Segoe UI',sans-serif; color:#1f2937;">Halo, {{ $assignee->name }}</p>
                        <p style="margin:0 0 24px; font-size:14px; line-height:1.7; font-family:'Inter','Segoe UI',sans-serif; color:#6b7280;">Anda telah ditugaskan untuk menangani tiket berikut:</p>
                    </td>
                </tr>

                {{-- Ticket Card --}}
                <tr>
                    <td style="padding:0 40px;">
                        <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background:#f9fafb; border-radius:12px; border:1px solid #e5e7eb;">
                            <tr><td style="padding:16px 24px; border-bottom:1px solid #e5e7eb;">
                                <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                    <tr>
                                        <td style="font-size:14px; font-weight:700; font-family:'Inter','Segoe UI',sans-serif; color:#1e3a5f;">Detail Ticket</td>
                                        <td align="right">
                                            <span style="display:inline-block; background:#dbeafe; color:#2563eb; font-size:11px; font-weight:700; padding:4px 12px; border-radius:20px;">{{ $ticket->status }}</span>
                                        </td>
                                    </tr>
                                </table>
                            </td></tr>
                            <tr><td style="padding:16px 24px;">
                                <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                    <tr>
                                        <td style="padding:6px 0; font-size:12px; color:#9ca3af; width:100px; font-weight:600; text-transform:uppercase;">No. Ticket</td>
                                        <td style="padding:6px 0; font-size:14px; font-weight:800; color:#1e3a5f; font-family:monospace;">{{ $ticket->ticket_number }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding:6px 0; font-size:12px; color:#9ca3af; font-weight:600; text-transform:uppercase;">Judul</td>
                                        <td style="padding:6px 0; font-size:13px; color:#1f2937; font-weight:500;">{{ $ticket->title }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding:6px 0; font-size:12px; color:#9ca3af; font-weight:600; text-transform:uppercase;">Kategori</td>
                                        <td style="padding:6px 0; font-size:13px; color:#4b5563;">{{ $ticket->category->name ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding:6px 0; font-size:12px; color:#9ca3af; font-weight:600; text-transform:uppercase;">Prioritas</td>
                                        <td style="padding:6px 0;">
                                            <span style="display:inline-block; padding:3px 12px; border-radius:20px; font-size:12px; font-weight:700;
                                                @if($ticket->priority === 'Critical') background:#c53030; color:#fff;
                                                @elseif($ticket->priority === 'High') background:#fed7d7; color:#c53030;
                                                @elseif($ticket->priority === 'Medium') background:#fef3c7; color:#d97706;
                                                @else background:#d1fae5; color:#059669;
                                                @endif">{{ $ticket->priority }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding:6px 0; font-size:12px; color:#9ca3af; font-weight:600; text-transform:uppercase;">SLA</td>
                                        <td style="padding:6px 0; font-size:13px; font-weight:700; color:#1f2937;">{{ $ticket->sla_deadline ? $ticket->sla_deadline->format('d M Y, H:i') : '-' }}</td>
                                    </tr>
                                </table>
                            </td></tr>
                        </table>
                    </td>
                </tr>

                {{-- Description Preview --}}
                <tr>
                    <td style="padding:16px 40px 0;">
                        <p style="margin:0 0 8px; font-size:12px; font-weight:700; color:#9ca3af; text-transform:uppercase; letter-spacing:0.5px;">Deskripsi</p>
                        <div style="background:#f9fafb; border:1px solid #e5e7eb; border-radius:8px; padding:14px; font-size:13px; color:#4b5563; line-height:1.6;">{{ Str::limit($ticket->description, 300) }}</div>
                    </td>
                </tr>

                {{-- CTA --}}
                <tr>
                    <td align="center" style="padding:28px 40px 16px;">
                        <a href="{{ route('tickets.show', $ticket) }}" style="display:inline-block; padding:14px 40px; font-size:14px; font-weight:700; font-family:'Inter','Segoe UI',sans-serif; color:#ffffff; text-decoration:none; border-radius:8px; background:linear-gradient(135deg, #1e3a5f, #3182ce);">
                            Buka Ticket &rarr;
                        </a>
                    </td>
                </tr>

                <tr><td style="padding:0 40px 28px;"><p style="margin:0; font-size:12px; color:#9ca3af; text-align:center;">Segera tindak lanjuti tiket ini sesuai SLA yang berlaku.</p></td></tr>

                {{-- ─── Dashed Divider ─── --}}
                <tr><td style="padding:0 40px;"><hr style="border:none; border-top:2px dashed #e5e7eb; margin:0;"></td></tr>

                {{-- ═══════════════════════════════════════════════════ --}}
                {{-- ─── 简体中文 VERSION ─── --}}
                {{-- ═══════════════════════════════════════════════════ --}}

                {{-- Greeting --}}
                <tr>
                    <td style="padding:32px 40px 0;">
                        <p style="margin:0 0 16px; font-size:20px; font-weight:800; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; color:#1f2937;">你好，{{ $assignee->name }}</p>
                        <p style="margin:0 0 24px; font-size:14px; line-height:1.7; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; color:#6b7280;">您已被分配处理以下工单：</p>
                    </td>
                </tr>

                {{-- Ticket Card --}}
                <tr>
                    <td style="padding:0 40px;">
                        <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background:#f9fafb; border-radius:12px; border:1px solid #e5e7eb;">
                            <tr><td style="padding:16px 24px; border-bottom:1px solid #e5e7eb;">
                                <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                    <tr>
                                        <td style="font-size:14px; font-weight:700; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; color:#1e3a5f;">工单详情</td>
                                        <td align="right">
                                            <span style="display:inline-block; background:#dbeafe; color:#2563eb; font-size:11px; font-weight:700; padding:4px 12px; border-radius:20px;">{{ $ticket->status }}</span>
                                        </td>
                                    </tr>
                                </table>
                            </td></tr>
                            <tr><td style="padding:16px 24px;">
                                <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                    <tr>
                                        <td style="padding:6px 0; font-size:12px; color:#9ca3af; width:100px; font-weight:600;">工单号</td>
                                        <td style="padding:6px 0; font-size:14px; font-weight:800; color:#1e3a5f; font-family:monospace;">{{ $ticket->ticket_number }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding:6px 0; font-size:12px; color:#9ca3af; font-weight:600;">标题</td>
                                        <td style="padding:6px 0; font-size:13px; color:#1f2937; font-weight:500;">{{ $ticket->title }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding:6px 0; font-size:12px; color:#9ca3af; font-weight:600;">类别</td>
                                        <td style="padding:6px 0; font-size:13px; color:#4b5563;">{{ $ticket->category->name ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding:6px 0; font-size:12px; color:#9ca3af; font-weight:600;">优先级</td>
                                        <td style="padding:6px 0;">
                                            <span style="display:inline-block; padding:3px 12px; border-radius:20px; font-size:12px; font-weight:700;
                                                @if($ticket->priority === 'Critical') background:#c53030; color:#fff;
                                                @elseif($ticket->priority === 'High') background:#fed7d7; color:#c53030;
                                                @elseif($ticket->priority === 'Medium') background:#fef3c7; color:#d97706;
                                                @else background:#d1fae5; color:#059669;
                                                @endif">{{ $ticket->priority }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding:6px 0; font-size:12px; color:#9ca3af; font-weight:600;">SLA截止</td>
                                        <td style="padding:6px 0; font-size:13px; font-weight:700; color:#1f2937;">{{ $ticket->sla_deadline ? $ticket->sla_deadline->format('d M Y, H:i') : '-' }}</td>
                                    </tr>
                                </table>
                            </td></tr>
                        </table>
                    </td>
                </tr>

                {{-- Description Preview (Chinese) --}}
                <tr>
                    <td style="padding:16px 40px 0;">
                        <p style="margin:0 0 8px; font-size:12px; font-weight:700; color:#9ca3af; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; letter-spacing:0.5px;">问题描述</p>
                        <div style="background:#f9fafb; border:1px solid #e5e7eb; border-radius:8px; padding:14px; font-size:13px; color:#4b5563; line-height:1.6; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif;">{{ Str::limit($ticket->description, 300) }}</div>
                    </td>
                </tr>

                {{-- CTA (Chinese) --}}
                <tr>
                    <td align="center" style="padding:28px 40px 16px;">
                        <a href="{{ route('tickets.show', $ticket) }}" style="display:inline-block; padding:14px 40px; font-size:14px; font-weight:700; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; color:#ffffff; text-decoration:none; border-radius:8px; background:linear-gradient(135deg, #1e3a5f, #3182ce);">
                            打开工单 &rarr;
                        </a>
                    </td>
                </tr>

                <tr><td style="padding:0 40px 28px;"><p style="margin:0; font-size:12px; color:#9ca3af; text-align:center; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif;">请尽快按照SLA要求处理此工单。</p></td></tr>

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
