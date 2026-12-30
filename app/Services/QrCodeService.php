<?php

namespace App\Services;

use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Data\QRMatrix;
use chillerlan\QRCode\Output\QROutputInterface;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class QrCodeService
{
    public function signBookingCode(string $bookingCode): string
    {
        $key = (string) config('app.key');

        return hash_hmac('sha256', strtoupper(trim($bookingCode)), $key);
    }

    public function verifySignature(string $bookingCode, string $signature): bool
    {
        if ($signature === '') {
            return false;
        }

        return hash_equals($this->signBookingCode($bookingCode), $signature);
    }

    public function checkInUrl(string $bookingCode): string
    {
        return route('checkin.qr.verify', ['code' => strtoupper(trim($bookingCode))]);
    }

    public function signedPngUrl(string $bookingCode): string
    {
        $code = strtoupper(trim($bookingCode));

        return route('booking.qr-image', [
            'code' => $code,
            'sig' => $this->signBookingCode($code),
        ]);
    }

    public function renderSvg(string $content): string
    {
        $options = new QROptions([
            'outputType' => QROutputInterface::MARKUP_SVG,
            'outputBase64' => false,
            'eccLevel' => EccLevel::M,
            'addQuietzone' => true,
            'quietzoneSize' => 2,
        ]);

        return (new QRCode($options))->render($content);
    }

    /**
     * Render a crisp monochrome PNG QR code using only ext-zlib (no GD or Imagick required).
     */
    public function renderPng(string $content, int $moduleSize = 8, int $quietZone = 2): string
    {
        $options = new QROptions([
            'eccLevel' => EccLevel::M,
            'addQuietzone' => false,
        ]);

        $qrCode = new QRCode($options);
        $qrCode->addByteSegment($content);
        /** @var QRMatrix $matrix */
        $matrix = $qrCode->getQRMatrix();
        $size = $matrix->getSize();
        $totalModules = $size + ($quietZone * 2);
        $imgPx = $totalModules * $moduleSize;

        $darkRowBytes = str_repeat("\x16\x3A\x2B", $moduleSize);
        $lightRowBytes = str_repeat("\xFF\xFF\xFF", $moduleSize);
        $fullLightRow = "\x00".str_repeat($lightRowBytes, $totalModules);

        $raw = '';
        for ($my = 0; $my < $totalModules; $my++) {
            $matrixY = $my - $quietZone;
            if ($matrixY < 0 || $matrixY >= $size) {
                $raw .= str_repeat($fullLightRow, $moduleSize);

                continue;
            }

            $scanline = "\x00";
            for ($mx = 0; $mx < $totalModules; $mx++) {
                $matrixX = $mx - $quietZone;
                $isDark = ($matrixX >= 0 && $matrixX < $size) && $matrix->check($matrixX, $matrixY);
                $scanline .= $isDark ? $darkRowBytes : $lightRowBytes;
            }
            $raw .= str_repeat($scanline, $moduleSize);
        }

        $ihdr = pack('NNCCCCC', $imgPx, $imgPx, 8, 2, 0, 0, 0);
        $compressed = gzcompress($raw, 6);

        return "\x89PNG\r\n\x1a\n"
            .$this->pngChunk('IHDR', $ihdr)
            .$this->pngChunk('IDAT', $compressed)
            .$this->pngChunk('IEND', '');
    }

    private function pngChunk(string $type, string $data): string
    {
        return pack('N', strlen($data)).$type.$data.pack('N', crc32($type.$data));
    }
}
