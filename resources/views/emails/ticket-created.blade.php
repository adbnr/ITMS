<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Anda Diterima</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f7fa;">
    <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background-color:#f4f7fa; padding:40px 0;">
        <tr>
            <td align="center">
                {{-- Main Container --}}
                <table width="600" cellpadding="0" cellspacing="0" role="presentation" style="background-color:#ffffff; border-radius:12px; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,0.06);">

                    {{-- ─── Header / Navbar Bar ─── --}}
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
                                                    <h1 style="margin:0; font-size:24px; font-weight:800; font-family:'Inter','Segoe UI',Tahoma,Geneva,Verdana,sans-serif; letter-spacing:-0.3px;">
                                                        <span style="color:#ffffff;">IT HELP</span><span style="color:#f6ad55;">DESK</span>
                                                    </h1>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td align="right" valign="middle">
                                        <span style="display:inline-block; background:rgba(255,255,255,0.15); color:#ffffff; font-size:11px; font-weight:700; font-family:'Inter','Segoe UI',Tahoma,Geneva,Verdana,sans-serif; padding:5px 14px; border-radius:20px; letter-spacing:0.5px;">
                                            🇮🇩 Indonesian / 🇨🇳 中文
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- ═══════════════════════════════════════════════════ --}}
                    {{-- ─── INDONESIAN VERSION ─── --}}
                    {{-- ═══════════════════════════════════════════════════ --}}

                    {{-- ─── Greeting ─── --}}
                    <tr>
                        <td style="padding:32px 40px 0;">
                            <p style="margin:0 0 6px; font-size:13px; font-weight:600; font-family:'Inter','Segoe UI',Tahoma,Geneva,Verdana,sans-serif; color:#9ca3af; text-transform:uppercase; letter-spacing:0.8px;">
                                Halo,
                            </p>
                            <p style="margin:0 0 16px; font-size:20px; font-weight:800; font-family:'Inter','Segoe UI',Tahoma,Geneva,Verdana,sans-serif; color:#1f2937;">
                                {{ $reporter->full_name }}
                            </p>
                            <p style="margin:0 0 28px; font-size:14px; line-height:1.7; font-family:'Inter','Segoe UI',Tahoma,Geneva,Verdana,sans-serif; color:#6b7280;">
                                Terima kasih telah melaporkan kendala Anda. Laporan telah berhasil dicatat dan akan segera diproses oleh tim IT kami.
                            </p>
                        </td>
                    </tr>

                    {{-- ─── Ticket Detail Card ─── --}}
                    <tr>
                        <td style="padding:0 40px;">
                            <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background-color:#f9fafb; border-radius:12px; border:1px solid #e5e7eb;">
                                <tr>
                                    <td style="padding:18px 24px; border-bottom:1px solid #e5e7eb;">
                                        <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                            <tr>
                                                <td style="font-size:14px; font-weight:700; font-family:'Inter','Segoe UI',Tahoma,Geneva,Verdana,sans-serif; color:#1e3a5f;">
                                                    Detail Laporan
                                                </td>
                                                <td align="right">
                                                    <span style="display:inline-block; background:#dbeafe; color:#2563eb; font-size:11px; font-weight:700; font-family:'Inter','Segoe UI',Tahoma,Geneva,Verdana,sans-serif; padding:4px 12px; border-radius:20px;">
                                                        {{ $ticket->status }}
                                                    </span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:20px 24px;">
                                        <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                            <tr>
                                                <td style="padding:8px 0; border-bottom:1px solid #f3f4f6;">
                                                    <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                                        <tr>
                                                            <td width="130" style="font-size:12px; font-weight:600; font-family:'Inter','Segoe UI',Tahoma,Geneva,Verdana,sans-serif; color:#9ca3af; text-transform:uppercase; letter-spacing:0.3px;">No. Ticket</td>
                                                            <td style="font-size:14px; font-weight:800; font-family:'Inter','Segoe UI',Tahoma,Geneva,Verdana,sans-serif; color:#1e3a5f;">{{ $ticket->ticket_number }}</td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding:8px 0; border-bottom:1px solid #f3f4f6;">
                                                    <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                                        <tr>
                                                            <td width="130" style="font-size:12px; font-weight:600; font-family:'Inter','Segoe UI',Tahoma,Geneva,Verdana,sans-serif; color:#9ca3af; text-transform:uppercase; letter-spacing:0.3px; vertical-align:top; padding-top:3px;">Judul</td>
                                                            <td style="font-size:13px; font-weight:500; font-family:'Inter','Segoe UI',Tahoma,Geneva,Verdana,sans-serif; color:#1f2937; line-height:1.5;">{{ $ticket->title }}</td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding:8px 0; border-bottom:1px solid #f3f4f6;">
                                                    <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                                        <tr>
                                                            <td width="130" style="font-size:12px; font-weight:600; font-family:'Inter','Segoe UI',Tahoma,Geneva,Verdana,sans-serif; color:#9ca3af; text-transform:uppercase; letter-spacing:0.3px;">Kategori</td>
                                                            <td style="font-size:13px; font-family:'Inter','Segoe UI',Tahoma,Geneva,Verdana,sans-serif; color:#4b5563;">{{ $ticket->category->name ?? '-' }}</td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding:8px 0;">
                                                    <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                                        <tr>
                                                            <td width="130" style="font-size:12px; font-weight:600; font-family:'Inter','Segoe UI',Tahoma,Geneva,Verdana,sans-serif; color:#9ca3af; text-transform:uppercase; letter-spacing:0.3px;">Prioritas</td>
                                                            <td>
                                                                <span style="display:inline-block; padding:3px 12px; border-radius:20px; font-size:12px; font-weight:700; font-family:'Inter','Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
                                                                    @if($ticket->priority === 'Critical') background-color:#c53030; color:#ffffff;
                                                                    @elseif($ticket->priority === 'High') background-color:#fed7d7; color:#c53030;
                                                                    @elseif($ticket->priority === 'Medium') background-color:#fef3c7; color:#d97706;
                                                                    @else background-color:#d1fae5; color:#059669;
                                                                    @endif">
                                                                    {{ $ticket->priority }}
                                                                </span>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding:8px 0; border-top:1px solid #f3f4f6;">
                                                    <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                                        <tr>
                                                            <td width="130" style="font-size:12px; font-weight:600; font-family:'Inter','Segoe UI',Tahoma,Geneva,Verdana,sans-serif; color:#9ca3af; text-transform:uppercase; letter-spacing:0.3px;">Estimasi SLA</td>
                                                            <td style="font-size:13px; font-weight:700; font-family:'Inter','Segoe UI',Tahoma,Geneva,Verdana,sans-serif; color:#1f2937;">
                                                                {{ $ticket->sla_deadline ? $ticket->sla_deadline->format('d M Y, H:i') . ' WIB' : '-' }}
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- ─── CTA Button ─── --}}
                    <tr>
                        <td align="center" style="padding:32px 40px 16px;">
                            <table cellpadding="0" cellspacing="0" role="presentation">
                                <tr>
                                    <td align="center" style="border-radius:8px; background:linear-gradient(135deg, #1e3a5f, #3182ce);">
                                        <a href="{{ $trackingUrl }}" target="_blank" style="display:inline-block; padding:14px 40px; font-size:14px; font-weight:700; font-family:'Inter','Segoe UI',Tahoma,Geneva,Verdana,sans-serif; color:#ffffff; text-decoration:none; border-radius:8px; letter-spacing:0.3px;">
                                            Lacak Status Ticket &rarr;
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- ─── Helper Text ─── --}}
                    <tr>
                        <td style="padding:0 40px 32px;">
                            <p style="margin:0; font-size:12px; line-height:1.6; font-family:'Inter','Segoe UI',Tahoma,Geneva,Verdana,sans-serif; color:#9ca3af; text-align:center;">
                                Link tracking berlaku selama 7 hari. Anda juga bisa melacak melalui halaman
                                <a href="{{ route('helpdesk.track') }}" style="color:#3182ce; text-decoration:none; font-weight:600;">Lacak Tiket</a>
                                dengan memasukkan nomor ticket Anda.
                            </p>
                        </td>
                    </tr>

                    {{-- ─── Divider ─── --}}
                    <tr>
                        <td style="padding:0 40px;">
                            <hr style="border:none; border-top:2px dashed #e5e7eb; margin:0;">
                        </td>
                    </tr>

                    {{-- ═══════════════════════════════════════════════════ --}}
                    {{-- ─── 简体中文 VERSION ─── --}}
                    {{-- ═══════════════════════════════════════════════════ --}}

                    {{-- ─── Greeting ─── --}}
                    <tr>
                        <td style="padding:32px 40px 0;">
                            <p style="margin:0 0 6px; font-size:13px; font-weight:600; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; color:#9ca3af; letter-spacing:0.8px;">
                                您好，
                            </p>
                            <p style="margin:0 0 16px; font-size:20px; font-weight:800; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; color:#1f2937;">
                                {{ $reporter->full_name }}
                            </p>
                            <p style="margin:0 0 28px; font-size:14px; line-height:1.7; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; color:#6b7280;">
                                感谢您报告问题。您的报告已成功记录，我们的IT团队将尽快处理。
                            </p>
                        </td>
                    </tr>

                    {{-- ─── Ticket Detail Card ─── --}}
                    <tr>
                        <td style="padding:0 40px;">
                            <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background-color:#f9fafb; border-radius:12px; border:1px solid #e5e7eb;">
                                <tr>
                                    <td style="padding:18px 24px; border-bottom:1px solid #e5e7eb;">
                                        <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                            <tr>
                                                <td style="font-size:14px; font-weight:700; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; color:#1e3a5f;">
                                                    报告详情
                                                </td>
                                                <td align="right">
                                                    <span style="display:inline-block; background:#dbeafe; color:#2563eb; font-size:11px; font-weight:700; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; padding:4px 12px; border-radius:20px;">
                                                        {{ $ticket->status }}
                                                    </span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:20px 24px;">
                                        <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                            <tr>
                                                <td style="padding:8px 0; border-bottom:1px solid #f3f4f6;">
                                                    <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                                        <tr>
                                                            <td width="130" style="font-size:12px; font-weight:600; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; color:#9ca3af; letter-spacing:0.3px;">工单号</td>
                                                            <td style="font-size:14px; font-weight:800; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; color:#1e3a5f;">{{ $ticket->ticket_number }}</td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding:8px 0; border-bottom:1px solid #f3f4f6;">
                                                    <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                                        <tr>
                                                            <td width="130" style="font-size:12px; font-weight:600; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; color:#9ca3af; letter-spacing:0.3px; vertical-align:top; padding-top:3px;">标题</td>
                                                            <td style="font-size:13px; font-weight:500; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; color:#1f2937; line-height:1.5;">{{ $ticket->title }}</td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding:8px 0; border-bottom:1px solid #f3f4f6;">
                                                    <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                                        <tr>
                                                            <td width="130" style="font-size:12px; font-weight:600; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; color:#9ca3af; letter-spacing:0.3px;">类别</td>
                                                            <td style="font-size:13px; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; color:#4b5563;">{{ $ticket->category->name ?? '-' }}</td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding:8px 0;">
                                                    <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                                        <tr>
                                                            <td width="130" style="font-size:12px; font-weight:600; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; color:#9ca3af; letter-spacing:0.3px;">优先级</td>
                                                            <td>
                                                                <span style="display:inline-block; padding:3px 12px; border-radius:20px; font-size:12px; font-weight:700; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif;
                                                                    @if($ticket->priority === 'Critical') background-color:#c53030; color:#ffffff;
                                                                    @elseif($ticket->priority === 'High') background-color:#fed7d7; color:#c53030;
                                                                    @elseif($ticket->priority === 'Medium') background-color:#fef3c7; color:#d97706;
                                                                    @else background-color:#d1fae5; color:#059669;
                                                                    @endif">
                                                                    {{ $ticket->priority }}
                                                                </span>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding:8px 0; border-top:1px solid #f3f4f6;">
                                                    <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                                        <tr>
                                                            <td width="130" style="font-size:12px; font-weight:600; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; color:#9ca3af; letter-spacing:0.3px;">预计SLA</td>
                                                            <td style="font-size:13px; font-weight:700; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; color:#1f2937;">
                                                                {{ $ticket->sla_deadline ? $ticket->sla_deadline->format('d M Y, H:i') . ' WIB' : '-' }}
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- ─── CTA Button ─── --}}
                    <tr>
                        <td align="center" style="padding:32px 40px 16px;">
                            <table cellpadding="0" cellspacing="0" role="presentation">
                                <tr>
                                    <td align="center" style="border-radius:8px; background:linear-gradient(135deg, #1e3a5f, #3182ce);">
                                        <a href="{{ $trackingUrl }}" target="_blank" style="display:inline-block; padding:14px 40px; font-size:14px; font-weight:700; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; color:#ffffff; text-decoration:none; border-radius:8px; letter-spacing:0.3px;">
                                            追踪工单状态 &rarr;
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- ─── Helper Text ─── --}}
                    <tr>
                        <td style="padding:0 40px 32px;">
                            <p style="margin:0; font-size:12px; line-height:1.6; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; color:#9ca3af; text-align:center;">
                                追踪链接有效期为7天。您也可以通过
                                <a href="{{ route('helpdesk.track') }}" style="color:#3182ce; text-decoration:none; font-weight:600;">追踪工单</a>
                                页面输入工单号进行查询。
                            </p>
                        </td>
                    </tr>

                    {{-- ─── Divider ─── --}}
                    <tr>
                        <td style="padding:0 40px;">
                            <hr style="border:none; border-top:1px solid #e5e7eb; margin:0;">
                        </td>
                    </tr>

                    {{-- ─── Footer ─── --}}
                    <tr>
                        <td style="padding:24px 40px 28px; text-align:center;">
                            <p style="margin:0 0 4px; font-size:13px; font-weight:700; font-family:'Inter','Segoe UI',Tahoma,Geneva,Verdana,sans-serif; color:#4b5563;">
                                IT HELP<span style="color:#e8913a;">DESK</span>
                            </p>
                            <p style="margin:0 0 8px; font-size:12px; font-family:'Inter','Segoe UI',Tahoma,Geneva,Verdana,sans-serif; color:#9ca3af;">
                                Sistem Laporan Kendala IT
                            </p>
                            <p style="margin:0; font-size:11px; font-family:'Inter','Segoe UI',Tahoma,Geneva,Verdana,sans-serif; color:#d1d5db;">
                                Email ini dikirim otomatis, mohon tidak membalas email ini.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
