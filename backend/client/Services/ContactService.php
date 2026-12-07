<?php

declare(strict_types=1);

namespace Client\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

final class ContactService
{
    public function sendContact(array $data): void
    {
        // Lấy thông tin khách hàng
        $name = trim((string) ($data['name'] ?? ''));
        $email = trim((string) ($data['email'] ?? ''));
        $phone = trim((string) ($data['phone'] ?? ''));
        $subjectTag = trim((string) ($data['subject'] ?? 'Tư vấn & Liên hệ'));
        $message = trim((string) ($data['message'] ?? ''));

        // Kiểm tra dữ liệu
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

        // Loại bỏ xuống dòng trong thông tin header email
        $name = preg_replace('/[\r\n]+/', ' ', $name);
        $subjectTag = preg_replace('/[\r\n]+/', ' ', $subjectTag);

        // Lấy cấu hình SMTP từ biến môi trường
        $host = trim((string) (
            $_ENV['MAIL_HOST'] ?? getenv('MAIL_HOST') ?: 'smtp.gmail.com'
        ));

        $port = (int) (
            $_ENV['MAIL_PORT'] ?? getenv('MAIL_PORT') ?: 587
        );

        $username = trim((string) (
            $_ENV['MAIL_USERNAME'] ?? getenv('MAIL_USERNAME') ?: ''
        ));

        $password = (string) (
            $_ENV['MAIL_PASSWORD'] ?? getenv('MAIL_PASSWORD') ?: ''
        );

        $fromAddr = trim((string) (
            $_ENV['MAIL_FROM_ADDRESS'] ?? getenv('MAIL_FROM_ADDRESS') ?: $username
        ));

        $fromName = trim((string) (
            $_ENV['MAIL_FROM_NAME'] ?? getenv('MAIL_FROM_NAME') ?: 'Maison Mocha Pâtisserie'
        ));

        $adminEmail = trim((string) (
            $_ENV['MAIL_TO_ADDRESS'] ?? getenv('MAIL_TO_ADDRESS') ?: $username
        ));

        // Kiểm tra cấu hình
        if (
            !filter_var($username, FILTER_VALIDATE_EMAIL) ||
            !filter_var($fromAddr, FILTER_VALIDATE_EMAIL) ||
            !filter_var($adminEmail, FILTER_VALIDATE_EMAIL) ||
            $password === ''
        ) {
            throw new \RuntimeException(
                'Chưa cấu hình đầy đủ email SMTP trong file .env.'
            );
        }

        if (!in_array($port, [465, 587], true)) {
            throw new \RuntimeException(
                'MAIL_PORT phải là 465 hoặc 587.'
            );
        }

        // Chống chèn mã HTML từ dữ liệu khách hàng
        $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
        $safeEmail = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');

        $safePhone = htmlspecialchars(
            $phone !== '' ? $phone : 'Chưa cung cấp',
            ENT_QUOTES,
            'UTF-8'
        );

        $safeSubject = htmlspecialchars(
            $subjectTag !== '' ? $subjectTag : 'Tư vấn & Liên hệ',
            ENT_QUOTES,
            'UTF-8'
        );

        $safeMessage = nl2br(
            htmlspecialchars($message, ENT_QUOTES, 'UTF-8')
        );

        $sentTime = (new \DateTimeImmutable(
            'now',
            new \DateTimeZone('Asia/Ho_Chi_Minh')
        ))->format('H:i:s d/m/Y');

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
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid #E7D8CC;
            box-shadow: 0 4px 18px rgba(73, 56, 46, 0.08);
        }

        .header {
            background: #8B6854;
            color: #FFFFFF;
            padding: 30px 24px;
            text-align: center;
        }

        .header h2 {
            margin: 0;
            font-size: 25px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .header p {
            margin: 9px 0 0;
            font-size: 13px;
            color: #F5E9DF;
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
            font-size: 12px;
            font-weight: bold;
            color: #9A7A65;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }

        .val {
            font-size: 15px;
            color: #49382E;
            line-height: 1.7;
        }

        .val a {
            color: #8B6854;
            text-decoration: none;
        }

        .msg-box {
            background: #F8F1EA;
            padding: 18px;
            border-radius: 8px;
            border-left: 4px solid #A8846D;
            margin-top: 10px;
            font-size: 14px;
            line-height: 1.8;
            color: #594537;
            overflow-wrap: anywhere;
        }

        .footer {
            background: #F1E6DC;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            line-height: 1.8;
            color: #806D60;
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
                <div class="val">{$safeName}</div>
            </div>

            <div class="info-group">
                <div class="label">Địa chỉ email</div>
                <div class="val">
                    <a href="mailto:{$safeEmail}">
                        {$safeEmail}
                    </a>
                </div>
            </div>

            <div class="info-group">
                <div class="label">Số điện thoại</div>
                <div class="val">{$safePhone}</div>
            </div>

            <div class="info-group">
                <div class="label">Chủ đề liên hệ</div>
                <div class="val">{$safeSubject}</div>
            </div>

            <div class="info-group" style="border-bottom:none">
                <div class="label">Nội dung tin nhắn</div>
                <div class="msg-box">
                    {$safeMessage}
                </div>
            </div>

        </div>

        <div class="footer">
            Email được gửi tự động từ website
            <span class="brand">Maison Mocha Pâtisserie</span>.

            <p>
                Thời gian: <strong>{$sentTime}</strong>
            </p>

            Vui lòng nhấn Reply (Trả lời) để
            liên hệ trực tiếp với khách hàng.
        </div>

    </div>
</body>
</html>
HTML;

        // Khởi tạo PHPMailer
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();

            $mail->Host = $host;
            $mail->SMTPAuth = true;
            $mail->Username = $username;
            $mail->Password = $password;

            $mail->SMTPSecure = $port === 465
                ? PHPMailer::ENCRYPTION_SMTPS
                : PHPMailer::ENCRYPTION_STARTTLS;

            $mail->Port = $port;
            $mail->CharSet = 'UTF-8';
            $mail->Timeout = 15;

            // Thông tin người gửi
            $mail->setFrom(
                $fromAddr,
                $fromName
            );

            // Email quản trị nhận tin nhắn
            $mail->addAddress(
                $adminEmail,
                'Quản trị Maison Mocha'
            );

            // Trả lời trực tiếp khách hàng
            $mail->addReplyTo(
                $email,
                $name
            );

            // Nội dung email
            $mail->isHTML(true);

            $mail->Subject =
                "Yêu cầu liên hệ mới: [{$subjectTag}] từ {$name}";

            $mail->Body = $html;

            $mail->AltBody =
                "MAISON MOCHA PÂTISSERIE\n\n" .
                "Họ tên: {$name}\n" .
                "Email: {$email}\n" .
                "Số điện thoại: {$phone}\n" .
                "Chủ đề: {$subjectTag}\n\n" .
                "Nội dung:\n{$message}\n\n" .
                "Thời gian: {$sentTime}";

            // Gửi email
            $mail->send();

        } catch (Exception $e) {
            error_log('Maison Mocha Mail Error: ' . $e->getMessage());

            throw new \RuntimeException(
                'Không thể gửi email liên hệ. Vui lòng thử lại sau.',
                0,
                $e
            );
        }
    }
}
