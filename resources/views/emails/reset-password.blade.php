<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt lại mật khẩu</title>
</head>
<body style="margin:0; padding:0; background-color:#fef2f2; font-family: Arial, Helvetica, sans-serif; color:#1f2937;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#fef2f2; padding:32px 16px;">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width:560px; background-color:#ffffff; border-radius:16px; overflow:hidden; border:1px solid #fecaca; box-shadow:0 4px 12px rgba(0,0,0,0.06);">
                    
                    <!-- Header đỏ sao vàng -->
                    <tr>
                        <td style="background-color:#da251d; padding:24px 28px; text-align:center; border-bottom:4px solid #fbbf24;">
                            <p style="margin:0; font-size:11px; font-weight:bold; letter-spacing:1.5px; text-transform:uppercase; color:#fde047;">
                                Cổng Thông Tin Hồ Sơ Đảng
                            </p>
                            <h1 style="margin:6px 0 0; font-size:20px; font-weight:bold; color:#ffffff;">
                                Yêu Cầu Đặt Lại Mật Khẩu
                            </h1>
                        </td>
                    </tr>

                    <!-- Nội dung -->
                    <tr>
                        <td style="padding:28px;">
                            <p style="margin:0 0 14px; font-size:15px; line-height:1.6;">
                                Xin chào <strong>{{ $user->full_name ?? $user->email }}</strong>,
                            </p>

                            <p style="margin:0 0 16px; font-size:14px; line-height:1.6; color:#374151;">
                                Hệ thống Quản lý &amp; Số hóa Hồ sơ Tài liệu Đảng vừa nhận được yêu cầu đặt lại mật khẩu cho tài khoản của bạn. Vui lòng nhấn vào nút bên dưới để thiết lập mật khẩu mới:
                            </p>

                            <!-- Nút bấm -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin:24px 0;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $resetUrl }}"
                                           style="display:inline-block; padding:13px 28px; background-color:#da251d; color:#fde047; text-decoration:none; font-size:14px; font-weight:bold; border-radius:10px;">
                                            Đặt lại mật khẩu ngay
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 12px; font-size:13px; line-height:1.6; color:#4b5563;">
                                Liên kết đặt lại mật khẩu này sẽ hết hạn sau <strong>{{ $expireMinutes }} phút</strong>. Nếu bạn không thực hiện yêu cầu này, vui lòng bỏ qua email này — tài khoản của bạn vẫn an toàn.
                            </p>

                            <!-- Link dự phòng -->
                            <div style="margin-top:20px; padding-top:16px; border-top:1px solid #fee2e2;">
                                <p style="margin:0 0 6px; font-size:12px; color:#6b7280;">
                                    Nếu nút bấm không hoạt động, hãy sao chép và dán đường dẫn sau vào trình duyệt:
                                </p>
                                <p style="margin:0; font-size:12px; word-break:break-all; color:#da251d;">
                                    {{ $resetUrl }}
                                </p>
                            </div>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color:#fff5f5; padding:16px 28px; text-align:center; border-top:1px solid #fee2e2;">
                            <p style="margin:0; font-size:12px; color:#6b7280;">
                                © {{ date('Y') }} Hệ thống Quản lý &amp; Lưu trữ Hồ sơ Đảng. Email tự động, vui lòng không trả lời.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>