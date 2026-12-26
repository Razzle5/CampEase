<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Akun Berhasil - CampEase</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #F4F7F5; padding: 24px; color: #1F2937;">
    <div style="max-width: 520px; margin: 0 auto; background: #FFFFFF; border-radius: 16px; overflow: hidden; border: 1px solid #E5E7EB;">
        <div style="background: #07331D; color: #FFFFFF; padding: 20px 24px;">
            <h1 style="margin: 0; font-size: 20px;">CampEase</h1>
            <p style="margin: 4px 0 0; font-size: 12px; color: #A7F3D0;">Pendaftaran Akun Berhasil</p>
        </div>

        <div style="padding: 24px;">
            <p style="margin-top: 0; font-size: 14px;">Halo <strong>{{ $user->name }}</strong>,</p>
            <p style="font-size: 13px; line-height: 1.6; color: #374151;">
                Selamat datang di CampEase. Alamat email Anda sudah terverifikasi dan akun Anda telah berhasil didaftarkan.
            </p>
            <p style="font-size: 13px; line-height: 1.6; color: #4B5563;">
                Sekarang Anda bisa memilih lokasi atau kavling camping, mengecek ketersediaan perlengkapan sewa, dan memantau riwayat pesanan langsung dari akun Anda.
            </p>

            <div style="margin: 20px 0; background: #ECFDF5; border: 1px solid #A7F3D0; border-radius: 12px; padding: 14px 16px; font-size: 12px; color: #065F46; line-height: 1.7;">
                <div><strong>Nama:</strong> {{ $user->name }}</div>
                <div><strong>Email terdaftar:</strong> {{ $user->email }}</div>
                <div><strong>Status akun:</strong> Aktif</div>
            </div>

            <div style="margin: 22px 0; text-align: center;">
                <a href="{{ url('/') }}" style="display: inline-block; background: #07331D; color: #FFFFFF; text-decoration: none; font-size: 13px; font-weight: 700; padding: 11px 22px; border-radius: 10px;">
                    Buka Beranda CampEase
                </a>
            </div>

            <p style="font-size: 12px; color: #6B7280; line-height: 1.6; margin-bottom: 0;">
                Simpan alamat email ini untuk login maupun saat menggunakan fitur Lupa Kata Sandi di kemudian hari.
            </p>
        </div>
    </div>
</body>
</html>
