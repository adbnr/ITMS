@php
    $statusColors = [
        'In Progress' => ['bg' => '#fef3c7', 'text' => '#92400e', 'icon' => '⚙'],
        'On Hold'     => ['bg' => '#ffedd5', 'text' => '#9a3412', 'icon' => '⏸'],
        'Resolved'    => ['bg' => '#d1fae5', 'text' => '#065f46', 'icon' => '✓'],
        'Closed'      => ['bg' => '#f1f5f9', 'text' => '#475569', 'icon' => '✕'],
    ];
    $statusZh = [
        'Open'        => '待处理',
        'In Progress' => '处理中',
        'On Hold'     => '已暂停',
        'Resolved'    => '已解决',
        'Closed'      => '已关闭',
    ];
    $holdReasonZh = [
        'waiting_for_parts'    => '等待备件',
        'waiting_for_vendor'   => '等待供应商',
        'waiting_for_user'     => '等待用户回复',
        'waiting_for_approval' => '等待审批',
    ];
    $sc = $statusColors[$newStatus] ?? $statusColors['Closed'];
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
                                    <span style="display:inline-block; background:{{ $sc['bg'] }}; color:{{ $sc['text'] }}; font-size:11px; font-weight:700; font-family:'Inter','Segoe UI',sans-serif; padding:5px 14px; border-radius:20px; letter-spacing:0.5px;">
                                        {{ $sc['icon'] }} {{ $newStatus }}
                                    </span>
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
                        <p style="margin:0 0 16px; font-size:20px; font-weight:800; font-family:'Inter','Segoe UI',sans-serif; color:#1f2937;">
                            Halo, {{ $recipientName }}
                        </p>
                        <p style="margin:0 0 24px; font-size:14px; line-height:1.7; font-family:'Inter','Segoe UI',sans-serif; color:#6b7280;">
                            Status tiket Anda telah diperbarui:
                        </p>
                    </td>
                </tr>

                {{-- Status Change Indicator --}}
                <tr>
                    <td style="padding:0 40px;">
                        <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background:#f9fafb; border-radius:12px; border:1px solid #e5e7eb;">
                            <tr>
                                <td style="padding:20px 24px; text-align:center;">
                                    <span style="display:inline-block; background:#dbeafe; color:#2563eb; font-size:13px; font-weight:700; padding:4px 14px; border-radius:20px;">{{ $oldStatus }}</span>
                                    <span style="display:inline-block; color:#9ca3af; font-size:18px; margin:0 12px;">→</span>
                                    <span style="display:inline-block; background:{{ $sc['bg'] }}; color:{{ $sc['text'] }}; font-size:13px; font-weight:700; padding:4px 14px; border-radius:20px;">{{ $newStatus }}</span>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                {{-- Ticket Info --}}
                <tr>
                    <td style="padding:20px 40px 0;">
                        <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background:#f9fafb; border-radius:12px; border:1px solid #e5e7eb;">
                            <tr><td style="padding:16px 24px; border-bottom:1px solid #e5e7eb;">
                                <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                    <tr>
                                        <td style="font-size:14px; font-weight:700; font-family:'Inter','Segoe UI',sans-serif; color:#1e3a5f;">Detail Ticket</td>
                                        <td align="right">
                                            <span style="font-family:monospace; font-size:12px; font-weight:700; color:#1e3a5f;">{{ $ticket->ticket_number }}</span>
                                        </td>
                                    </tr>
                                </table>
                            </td></tr>
                            <tr><td style="padding:16px 24px;">
                                <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                    <tr>
                                        <td style="padding:6px 0; font-size:12px; color:#9ca3af; width:100px; font-weight:600; text-transform:uppercase;">Judul</td>
                                        <td style="padding:6px 0; font-size:13px; color:#1f2937; font-weight:500;">{{ $ticket->title }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding:6px 0; font-size:12px; color:#9ca3af; font-weight:600; text-transform:uppercase;">Kategori</td>
                                        <td style="padding:6px 0; font-size:13px; color:#4b5563;">{{ $ticket->category->name ?? '-' }}</td>
                                    </tr>
                                    @if($ticket->assignee)
                                    <tr>
                                        <td style="padding:6px 0; font-size:12px; color:#9ca3af; font-weight:600; text-transform:uppercase;">Ditangani</td>
                                        <td style="padding:6px 0; font-size:13px; color:#4b5563;">{{ $ticket->assignee->name }}</td>
                                    </tr>
                                    @endif
                                </table>
                            </td></tr>
                        </table>
                    </td>
                </tr>

                {{-- On Hold Reason --}}
                @if($newStatus === 'On Hold' && $ticket->on_hold_reason)
                <tr>
                    <td style="padding:16px 40px 0;">
                        <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background:#fff7ed; border-radius:12px; border:1px solid #fed7aa;">
                            <tr><td style="padding:16px 24px;">
                                <p style="margin:0 0 8px; font-size:12px; font-weight:700; color:#9a3412; text-transform:uppercase; letter-spacing:0.5px;">Alasan Penundaan</p>
                                <p style="margin:0 0 4px; font-size:14px; font-weight:700; color:#9a3412;">{{ $ticket->getHoldReasonLabel() }}</p>
                                @if($ticket->on_hold_note)
                                <p style="margin:8px 0 0; font-size:13px; color:#78350f; line-height:1.6;">{{ $ticket->on_hold_note }}</p>
                                @endif
                            </td></tr>
                        </table>
                    </td>
                </tr>
                @endif

                {{-- Resolution Note --}}
                @if($newStatus === 'Resolved' && $ticket->resolution_note)
                <tr>
                    <td style="padding:16px 40px 0;">
                        <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background:#d1fae5; border-radius:12px; border:1px solid #a7f3d0;">
                            <tr><td style="padding:16px 24px;">
                                <p style="margin:0 0 8px; font-size:12px; font-weight:700; color:#065f46; text-transform:uppercase; letter-spacing:0.5px;">Catatan Penyelesaian</p>
                                <p style="margin:0; font-size:13px; color:#047857; line-height:1.6;">{{ $ticket->resolution_note }}</p>
                            </td></tr>
                        </table>
                    </td>
                </tr>
                @endif

                {{-- Note from changer --}}
                @if($note)
                <tr>
                    <td style="padding:16px 40px 0;">
                        <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background:#eff6ff; border-radius:12px; border:1px solid #bfdbfe;">
                            <tr><td style="padding:16px 24px;">
                                <p style="margin:0 0 8px; font-size:12px; font-weight:700; color:#1e40af; text-transform:uppercase; letter-spacing:0.5px;">Catatan</p>
                                <p style="margin:0; font-size:13px; color:#1e3a5f; line-height:1.6;">{{ $note }}</p>
                            </td></tr>
                        </table>
                    </td>
                </tr>
                @endif

                {{-- CTA --}}
                <tr>
                    <td align="center" style="padding:28px 40px 16px;">
                        <table cellpadding="0" cellspacing="0" role="presentation">
                            <tr>
                                <td align="center" style="border-radius:8px; background:linear-gradient(135deg, #1e3a5f, #3182ce);">
                                    <a href="{{ route('helpdesk.track') }}" style="display:inline-block; padding:14px 40px; font-size:14px; font-weight:700; font-family:'Inter','Segoe UI',sans-serif; color:#ffffff; text-decoration:none; border-radius:8px;">
                                        Lacak Status Ticket &rarr;
                                    </a>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                {{-- Changed by info --}}
                @if($changedByName)
                <tr>
                    <td style="padding:0 40px 28px;">
                        <p style="margin:0; font-size:12px; color:#9ca3af; text-align:center; font-family:'Inter','Segoe UI',sans-serif;">
                            Diubah oleh: {{ $changedByName }} &bull; {{ now()->format('d M Y, H:i') }}
                        </p>
                    </td>
                </tr>
                @endif

                {{-- ─── Dashed Divider ─── --}}
                <tr><td style="padding:0 40px;"><hr style="border:none; border-top:2px dashed #e5e7eb; margin:0;"></td></tr>

                {{-- ═══════════════════════════════════════════════════ --}}
                {{-- ─── 简体中文 VERSION ─── --}}
                {{-- ═══════════════════════════════════════════════════ --}}

                {{-- Greeting --}}
                <tr>
                    <td style="padding:32px 40px 0;">
                        <p style="margin:0 0 16px; font-size:20px; font-weight:800; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; color:#1f2937;">
                            你好，{{ $recipientName }}
                        </p>
                        <p style="margin:0 0 24px; font-size:14px; line-height:1.7; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; color:#6b7280;">
                            您的工单状态已更新：
                        </p>
                    </td>
                </tr>

                {{-- Status Change Indicator --}}
                <tr>
                    <td style="padding:0 40px;">
                        <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background:#f9fafb; border-radius:12px; border:1px solid #e5e7eb;">
                            <tr>
                                <td style="padding:20px 24px; text-align:center;">
                                    <span style="display:inline-block; background:#dbeafe; color:#2563eb; font-size:13px; font-weight:700; padding:4px 14px; border-radius:20px;">{{ $oldStatus }} ({{ $statusZh[$oldStatus] ?? $oldStatus }})</span>
                                    <span style="display:inline-block; color:#9ca3af; font-size:18px; margin:0 12px;">→</span>
                                    <span style="display:inline-block; background:{{ $sc['bg'] }}; color:{{ $sc['text'] }}; font-size:13px; font-weight:700; padding:4px 14px; border-radius:20px;">{{ $newStatus }} ({{ $statusZh[$newStatus] ?? $newStatus }})</span>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                {{-- Ticket Info --}}
                <tr>
                    <td style="padding:20px 40px 0;">
                        <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background:#f9fafb; border-radius:12px; border:1px solid #e5e7eb;">
                            <tr><td style="padding:16px 24px; border-bottom:1px solid #e5e7eb;">
                                <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                    <tr>
                                        <td style="font-size:14px; font-weight:700; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; color:#1e3a5f;">工单详情</td>
                                        <td align="right">
                                            <span style="font-family:monospace; font-size:12px; font-weight:700; color:#1e3a5f;">{{ $ticket->ticket_number }}</span>
                                        </td>
                                    </tr>
                                </table>
                            </td></tr>
                            <tr><td style="padding:16px 24px;">
                                <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                    <tr>
                                        <td style="padding:6px 0; font-size:12px; color:#9ca3af; width:100px; font-weight:600;">标题</td>
                                        <td style="padding:6px 0; font-size:13px; color:#1f2937; font-weight:500;">{{ $ticket->title }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding:6px 0; font-size:12px; color:#9ca3af; font-weight:600;">类别</td>
                                        <td style="padding:6px 0; font-size:13px; color:#4b5563;">{{ $ticket->category->name ?? '-' }}</td>
                                    </tr>
                                    @if($ticket->assignee)
                                    <tr>
                                        <td style="padding:6px 0; font-size:12px; color:#9ca3af; font-weight:600;">处理人</td>
                                        <td style="padding:6px 0; font-size:13px; color:#4b5563;">{{ $ticket->assignee->name }}</td>
                                    </tr>
                                    @endif
                                </table>
                            </td></tr>
                        </table>
                    </td>
                </tr>

                {{-- On Hold Reason (Chinese) --}}
                @if($newStatus === 'On Hold' && $ticket->on_hold_reason)
                <tr>
                    <td style="padding:16px 40px 0;">
                        <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background:#fff7ed; border-radius:12px; border:1px solid #fed7aa;">
                            <tr><td style="padding:16px 24px;">
                                <p style="margin:0 0 8px; font-size:12px; font-weight:700; color:#9a3412; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; letter-spacing:0.5px;">暂停原因</p>
                                <p style="margin:0 0 4px; font-size:14px; font-weight:700; color:#9a3412; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif;">{{ $holdReasonZh[$ticket->on_hold_reason] ?? $ticket->getHoldReasonLabel() }}</p>
                                @if($ticket->on_hold_note)
                                <p style="margin:8px 0 0; font-size:13px; color:#78350f; line-height:1.6; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif;">{{ $ticket->on_hold_note }}</p>
                                @endif
                            </td></tr>
                        </table>
                    </td>
                </tr>
                @endif

                {{-- Resolution Note (Chinese) --}}
                @if($newStatus === 'Resolved' && $ticket->resolution_note)
                <tr>
                    <td style="padding:16px 40px 0;">
                        <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background:#d1fae5; border-radius:12px; border:1px solid #a7f3d0;">
                            <tr><td style="padding:16px 24px;">
                                <p style="margin:0 0 8px; font-size:12px; font-weight:700; color:#065f46; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; letter-spacing:0.5px;">解决说明</p>
                                <p style="margin:0; font-size:13px; color:#047857; line-height:1.6; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif;">{{ $ticket->resolution_note }}</p>
                            </td></tr>
                        </table>
                    </td>
                </tr>
                @endif

                {{-- Note from changer (Chinese) --}}
                @if($note)
                <tr>
                    <td style="padding:16px 40px 0;">
                        <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background:#eff6ff; border-radius:12px; border:1px solid #bfdbfe;">
                            <tr><td style="padding:16px 24px;">
                                <p style="margin:0 0 8px; font-size:12px; font-weight:700; color:#1e40af; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; letter-spacing:0.5px;">备注</p>
                                <p style="margin:0; font-size:13px; color:#1e3a5f; line-height:1.6; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif;">{{ $note }}</p>
                            </td></tr>
                        </table>
                    </td>
                </tr>
                @endif

                {{-- CTA (Chinese) --}}
                <tr>
                    <td align="center" style="padding:28px 40px 16px;">
                        <table cellpadding="0" cellspacing="0" role="presentation">
                            <tr>
                                <td align="center" style="border-radius:8px; background:linear-gradient(135deg, #1e3a5f, #3182ce);">
                                    <a href="{{ route('helpdesk.track') }}" style="display:inline-block; padding:14px 40px; font-size:14px; font-weight:700; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif; color:#ffffff; text-decoration:none; border-radius:8px;">
                                        追踪工单状态 &rarr;
                                    </a>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                {{-- Changed by info (Chinese) --}}
                @if($changedByName)
                <tr>
                    <td style="padding:0 40px 28px;">
                        <p style="margin:0; font-size:12px; color:#9ca3af; text-align:center; font-family:'Microsoft YaHei','PingFang SC','Inter',sans-serif;">
                            操作人: {{ $changedByName }} &bull; {{ now()->format('d M Y, H:i') }}
                        </p>
                    </td>
                </tr>
                @endif

                {{-- Divider --}}
                <tr><td style="padding:0 40px;"><hr style="border:none; border-top:1px solid #e5e7eb; margin:0;"></td></tr>

                {{-- Footer --}}
                <tr>
                    <td style="padding:24px 40px 28px; text-align:center;">
                        <p style="margin:0 0 4px; font-size:13px; font-weight:700; font-family:'Inter','Segoe UI',sans-serif; color:#4b5563;">IT HELP<span style="color:#e8913a;">DESK</span></p>
                        <p style="margin:0; font-size:11px; font-family:'Inter','Segoe UI',sans-serif; color:#d1d5db;">Email ini dikirim otomatis, mohon tidak membalas email ini. / 此邮件为自动发送，请勿回复。</p>
                    </td>
                </tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
