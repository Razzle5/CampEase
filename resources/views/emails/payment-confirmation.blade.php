<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembayaran Berhasil - CampEase</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #F4F7F5; padding: 24px; color: #1F2937;">
    @php
        $grandTotal = $linkedRental ? (float) $linkedRental->grand_total : (float) $spotBooking->total_price;
    @endphp
    <div style="max-width: 540px; margin: 0 auto; background: #FFFFFF; border-radius: 16px; overflow: hidden; border: 1px solid #D4DFD8;">
        <div style="background: #163A2B; color: #FFFFFF; padding: 20px 24px;">
            <h1 style="margin: 0; font-size: 20px;">CampEase</h1>
            <p style="margin: 4px 0 0; font-size: 12px; color: #A7F3D0;">Pembayaran Berhasil &amp; QR Check-In</p>
        </div>

        <div style="padding: 24px;">
            <p style="margin-top: 0; font-size: 14px;">Halo <strong>{{ $spotBooking->customer_name }}</strong>,</p>
            <p style="font-size: 13px; line-height: 1.6; color: #374151;">
                Pembayaran reservasi camping Anda sudah berhasil diverifikasi. Simpan email ini dan tunjukkan kode QR di bawah kepada petugas saat check-in di Basecamp Gunung Lestari.
            </p>

            <div style="margin: 20px 0; text-align: center; padding: 18px; background: #F8FAF7; border: 1px dashed #9EB9A7; border-radius: 14px;">
                <p style="margin: 0 0 10px; font-size: 12px; font-weight: 700; color: #163A2B;">QR Code Check-In</p>
                <img src="{{ $qrPngUrl }}" alt="QR Check-In {{ $spotBooking->booking_code }}" width="180" height="180" style="display: inline-block; border-radius: 8px; background: #FFFFFF; padding: 6px; border: 1px solid #E5ECE7;">
                <p style="margin: 10px 0 0; font-size: 13px; font-weight: 700; font-family: monospace; color: #163A2B;">{{ $spotBooking->booking_code }}</p>
            </div>

            <div style="margin: 18px 0; background: #ECF8EE; border: 1px solid #BFE7C7; border-radius: 12px; padding: 14px 16px; font-size: 12px; color: #144525; line-height: 1.8;">
                <div><strong>Order ID:</strong> {{ $spotBooking->midtrans_order_id ?? $spotBooking->booking_code }}</div>
                <div><strong>Spot Camping:</strong> Area {{ $spotBooking->area_code }} / {{ $spotBooking->spot_code }}</div>
                <div><strong>Check-In:</strong> {{ $spotBooking->check_in->format('d M Y') }} (mulai 14.00 WIB)</div>
                <div><strong>Check-Out:</strong> {{ $spotBooking->check_out->format('d M Y') }} (maks. 12.00 WIB)</div>
                <div><strong>Durasi &amp; Tamu:</strong> {{ $spotBooking->duration_nights }} Malam, {{ $spotBooking->guest_count }} Orang</div>
                @if($linkedRental && count($linkedRental->items ?? []) > 0)
                    <div>
                        <strong>Peralatan:</strong>
                        {{ collect($linkedRental->items)->map(fn ($i) => ($i['qty'] ?? 1).'x '.($i['name'] ?? 'Alat'))->implode(', ') }}
                    </div>
                @endif
                <div><strong>Metode Pembayaran:</strong> {{ $paymentMethodLabel }}</div>
                <div style="margin-top: 6px; padding-top: 6px; border-top: 1px solid #BFE7C7; font-size: 14px;">
                    <strong>Total Dibayar:</strong> Rp {{ number_format($grandTotal, 0, ',', '.') }}
                </div>
            </div>

            <div style="margin: 22px 0; text-align: center;">
                <a href="{{ $detailUrl }}" style="display: inline-block; background: #163A2B; color: #FFFFFF; text-decoration: none; font-size: 13px; font-weight: 700; padding: 11px 22px; border-radius: 10px;">
                    Lihat Detail &amp; Unduh Struk PNG
                </a>
            </div>

            <p style="font-size: 11px; color: #6B7280; line-height: 1.6; margin-bottom: 0;">
                Butuh bantuan atau informasi pembatalan/reschedule? Kunjungi halaman Informasi CampEase atau hubungi WhatsApp CS kami di +62 812-3456-7890.
            </p>
        </div>
    </div>
</body>
</html>
