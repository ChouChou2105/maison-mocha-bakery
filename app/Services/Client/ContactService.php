<?php

declare(strict_types=1);

namespace App\Services\Client;

use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;

final class ContactService
{
    public function send(array $data): void
    {
        $this->sendContact($data);
    }

    public function sendContact(array $data): void
    {
        // Lấy thông tin khách hàng
        $name = trim((string) ($data['name'] ?? ''));
        $email = trim((string) ($data['email'] ?? ''));
        $phone = trim((string) ($data['phone'] ?? ''));
        $subjectTag = trim((string) ($data['subject'] ?? ''));
        $message = trim((string) ($data['message'] ?? ''));

        if ($subjectTag === '') {
            $subjectTag = 'Tư vấn & Liên hệ';
        }

        // Kiểm tra dữ liệu bắt buộc
        if ($name === '' || $email === '' || $message === '') {
            throw new \InvalidArgumentException(
                'Vui lòng điền đầy đủ thông tin bắt buộc (*).'
            );
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException(
                'Địa chỉ email không hợp lệ.'
            );
        }

        // Ngăn ký tự xuống dòng trong tiêu đề email
        $name = preg_replace('/[\r\n]+/', ' ', $name);
        $subjectTag = preg_replace('/[\r\n]+/', ' ', $subjectTag);

        // Lấy cấu hình email của Laravel
        $fromAddress = (string) config('mail.from.address', '');
        $fromName = (string) config(
            'mail.from.name',
            'Maison Mocha Pâtisserie'
        );

        // Hộp thư quản trị nhận liên hệ
        $adminEmail = $fromAddress;

        if (!filter_var($fromAddress, FILTER_VALIDATE_EMAIL)) {
            throw new \RuntimeException(
                'Chưa cấu hình MAIL_FROM_ADDRESS hợp lệ trong .env.'
            );
        }

        // Bảo vệ dữ liệu khi đưa vào HTML
        $safeName = htmlspecialchars(
            $name,
            ENT_QUOTES,
            'UTF-8'
        );

        $safeEmail = htmlspecialchars(
            $email,
            ENT_QUOTES,
            'UTF-8'
        );

        $safePhone = htmlspecialchars(
            $phone !== '' ? $phone : 'Chưa cung cấp',
            ENT_QUOTES,
            'UTF-8'
        );

        $safeSubject = htmlspecialchars(
            $subjectTag,
            ENT_QUOTES,
            'UTF-8'
        );

        $safeMessage = nl2br(
            htmlspecialchars(
                $message,
                ENT_QUOTES,
                'UTF-8'
            )
        );

        $sentTime = now()
            ->timezone('Asia/Ho_Chi_Minh')
            ->format('H:i:s d/m/Y');

        // Nội dung email Maison Mocha
        $html = <<<HTML
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #F8F1EA;
            margin: 0;
            padding: 24px;
            color: #49382E;
        }

        .card {
            max-width: 600px;
            margin: 0 auto;
            background: #FFFCF8;
            border: 1px solid #E7D8CC;
            border-radius: 14px;
            overflow: hidden;
        }

        .header {
            background-color: #8B6854;
            color: #FFFFFF;
            padding: 30px 24px;
            text-align: center;
        }

        .header h2 {
            margin: 0;
            font-size: 25px;
            font-weight: 600;
        }

        .header p {
            margin: 10px 0 0;
            color: #F5E9DF;
            font-size: 13px;
        }

        .content {
            padding: 30px;
        }

        .info-group {
            margin-bottom: 18px;
            padding-bottom: 14px;
            border-bottom: 1px solid #E9DED4;
        }

        .label {
            margin-bottom: 6px;
            color: #9A7A65;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .value {
            color: #49382E;
            font-size: 15px;
            line-height: 1.6;
        }

        .value a {
            color: #8B6854;
            text-decoration: none;
        }

        .message-box {
            margin-top: 10px;
            padding: 18px;
            background: #F8F1EA;
            border-left: 4px solid #A8846D;
            border-radius: 8px;
            color: #594537;
            font-size: 14px;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        .footer {
            padding: 20px;
            background: #F1E6DC;
            color: #806D60;
            text-align: center;
            font-size: 12px;
            line-height: 1.8;
        }

        .brand {
            color: #765541;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="card">

        <div class="header">
            <h2>Maison Mocha Pâtisserie</h2>
            <p>Thông báo liên hệ mới từ website</p>
        </div>

        <div class="content">

            <div class="info-group">
                <div class="label">Họ và tên khách hàng</div>
                <div class="value">{$safeName}</div>
            </div>

            <div class="info-group">
                <div class="label">Địa chỉ email</div>
                <div class="value">
                    <a href="mailto:{$safeEmail}">
                        {$safeEmail}
                    </a>
                </div>
            </div>

            <div class="info-group">
                <div class="label">Số điện thoại</div>
                <div class="value">{$safePhone}</div>
            </div>

            <div class="info-group">
                <div class="label">Chủ đề liên hệ</div>
                <div class="value">{$safeSubject}</div>
            </div>

            <div class="info-group" style="border-bottom:none">
                <div class="label">Nội dung tin nhắn</div>
                <div class="message-box">
                    {$safeMessage}
                </div>
            </div>

        </div>

        <div class="footer">
            Email được tạo tự động từ website
            <span class="brand">Maison Mocha Pâtisserie</span>.

            <p>Thời gian: {$sentTime}</p>

            Có thể nhấn Reply (Trả lời) để
            liên hệ trực tiếp với khách hàng.
        </div>

    </div>
</body>
</html>
HTML;

        $subject = "Yêu cầu liên hệ mới: [{$subjectTag}] từ {$name}";

        try {
            // Dùng hệ thống Mail của Laravel
            Mail::html(
                $html,
                function (Message $mail) use (
                    $adminEmail,
                    $fromAddress,
                    $fromName,
                    $email,
                    $name,
                    $subject
                ): void {
                    $mail->from($fromAddress, $fromName);

                    $mail->to(
                        $adminEmail,
                        'Quản trị Maison Mocha'
                    );

                    $mail->replyTo($email, $name);

                    $mail->subject($subject);
                }
            );
        } catch (\Throwable $e) {
            report($e);

            throw new \RuntimeException(
                'Không thể xử lý yêu cầu liên hệ. Vui lòng thử lại sau.',
                0,
                $e
            );
        }
    }
}
