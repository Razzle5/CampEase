<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kode Verifikasi Email Pendaftaran - CampEase</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #F4F7F5; padding: 24px; color: #1F2937;">
    <div style="max-width: 520px; margin: 0 auto; background: #FFFFFF; border-radius: 16px; overflow: hidden; border: 1px solid #E5E7EB;">
        <div style="background: #07331D; color: #FFFFFF; padding: 20px 24px;">
            <h1 style="margin: 0; font-size: 20px;">CampEase</h1>
            <p style="margin: 4px 0 0; font-size: 12px; color: #A7F3D0;">Verifikasi Email Pendaftaran Akun</p>
        </div>

        <div style="padding: 24px;">
            <p style="margin-top: 0; font-size: 14px;">Halo <strong>{{ $recipientName }}</strong>,</p>
            <p style="font-size: 13px; line-height: 1.6; color: #4B5563;">
                Terima kasih sudah mendaftar di CampEase. Untuk memastikan alamat email Anda aktif dan dapat dipakai untuk keperluan reset kata sandi, masukkan kode verifikasi berikut:
            </p>

            <div style="margin: 22px 0; text-align: center; background: #ECFDF5; border: 1px dashed #6EE7B7; border-radius: 12px; padding: 16px;">
                <span style="font-size: 30px; font-weight: 800; letter-spacing: 8px; color: #065F46;">{{ $otp }}</span>
            </div>

            <p style="font-size: 12px; color: #6B7280; line-height: 1.6;">
                Kode verifikasi ini berlaku selama <strong>10 menit</strong>. Jangan bagikan kode ini kepada siapa pun.
            </p>
            <p style="font-size: 12px; color: #6B7280; margin-bottom: 0;">
                Jika Anda tidak melakukan pendaftaran di CampEase, abaikan email ini.
            </p>
        </div>
    </div>
</body>
</html>
