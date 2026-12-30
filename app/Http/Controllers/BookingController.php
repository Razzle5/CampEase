<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\EquipmentRental;
use App\Models\ExtensionRequest;
use App\Models\Payment;
use App\Models\Review;
use App\Models\SpotBooking;
use App\Services\MidtransService;
use App\Services\QrCodeService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Show booking form with dates and auto-calculated price.
     */
    public function create(Request $request, string $slug): View|RedirectResponse
    {
        $accommodation = Accommodation::with(['category', 'location', 'facilities'])
            ->where('slug', $slug)
            ->firstOrFail();

        $checkIn = $request->input('check_in', Carbon::now()->addDay()->format('Y-m-d'));
        $checkOut = $request->input('check_out', Carbon::now()->addDays(2)->format('Y-m-d'));
        $guests = (int) $request->input('guests', 2);

        // Validate date order
        if (Carbon::parse($checkIn)->gte(Carbon::parse($checkOut))) {
            $checkOut = Carbon::parse($checkIn)->addDay()->format('Y-m-d');
        }

        // Check availability
        $isAvailable = $accommodation->isAvailable($checkIn, $checkOut);
        $availableUnits = $accommodation->availableUnits($checkIn, $checkOut);

        $nights = Carbon::parse($checkIn)->diffInDays(Carbon::parse($checkOut)) ?: 1;
        $totalPrice = $nights * $accommodation->price_per_night;

        return view('guest.booking', compact(
            'accommodation',
            'checkIn',
            'checkOut',
            'guests',
            'isAvailable',
            'availableUnits',
            'nights',
            'totalPrice'
        ));
    }

    /**
     * Store new booking with collision prevention and unique booking code.
     */
    public function store(Request $request, string $slug): RedirectResponse
    {
        $accommodation = Accommodation::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'guest_count' => ['required', 'integer', 'min:1', 'max:'.$accommodation->capacity],
            'payment_method' => ['required', 'string'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'phone' => ['required', 'string', 'max:20'],
        ], [
            'check_in.required' => 'Tanggal check-in wajib dipilih.',
            'check_out.after' => 'Tanggal check-out harus setelah tanggal check-in.',
            'guest_count.max' => "Kapasitas maksimum akomodasi ini adalah {$accommodation->capacity} orang.",
            'payment_method.required' => 'Pilih salah satu metode pembayaran transfer bank.',
            'phone.required' => 'Nomor WhatsApp / telepon aktif wajib diisi.',
        ]);

        $checkIn = $validated['check_in'];
        $checkOut = $validated['check_out'];

        // Strict date collision check
        if (! $accommodation->isAvailable($checkIn, $checkOut)) {
            return back()->withInput()->with('error', 'Maaf! Unit akomodasi ini telah penuh atau bertabrakan dengan reservasi lain pada rentang tanggal tersebut. Silakan pilih tanggal lain.');
        }

        $nights = Carbon::parse($checkIn)->diffInDays(Carbon::parse($checkOut)) ?: 1;
        $totalPrice = $nights * $accommodation->price_per_night;

        $user = Auth::user();

        // Update user phone if empty
        if (empty($user->phone) && ! empty($validated['phone'])) {
            $user->update(['phone' => $validated['phone']]);
        }

        // Generate unique code & create booking
        $bookingCode = Booking::generateCode();

        $booking = Booking::create([
            'user_id' => $user->id,
            'accommodation_id' => $accommodation->id,
            'booking_code' => $bookingCode,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'guest_count' => $validated['guest_count'],
            'total_price' => $totalPrice,
            'booking_status' => 'Menunggu Pembayaran',
            'notes' => $validated['notes'] ?? null,
        ]);

        // Create initial payment record
        Payment::create([
            'booking_id' => $booking->id,
            'payment_method' => $validated['payment_method'],
            'payment_amount' => $totalPrice,
            'payment_status' => 'Unpaid',
        ]);

        ActivityLog::log(
            'Booking Baru Dibuat',
            "Pengguna {$user->name} membuat reservasi {$bookingCode} di {$accommodation->name} ({$nights} malam)."
        );

        return redirect()->route('booking.show', $booking->booking_code)
            ->with('success', "Reservasi berhasil dibuat dengan kode {$bookingCode}! Silakan lakukan pembayaran.");
    }

    /**
     * List user's booking history.
     */
    public function index(): View
    {
        $bookings = Booking::with(['accommodation.location', 'accommodation.category', 'payment'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        $spotBookings = Schema::hasTable('spot_bookings')
            ? SpotBooking::where('user_id', Auth::id())->latest()->get()
            : collect();

        $equipmentRentals = Schema::hasTable('equipment_rentals')
            ? EquipmentRental::where('user_id', Auth::id())->latest()->get()
            : collect();

        return view('guest.booking-history', compact('bookings', 'spotBookings', 'equipmentRentals'));
    }

    /**
     * Show booking detail, payment instructions, and extension request.
     */
    public function show(string $code, MidtransService $midtrans, QrCodeService $qr): View
    {
        $booking = Booking::with([
            'accommodation.location',
            'accommodation.category',
            'accommodation.facilities',
            'payment',
            'extensionRequests',
            'review',
            'user',
        ])
            ->where('booking_code', $code)
            ->first();

        if (! $booking && Schema::hasTable('spot_bookings')) {
            $spotBooking = SpotBooking::where('booking_code', $code)->firstOrFail();

            if (Auth::user()->isUser() && $spotBooking->user_id !== Auth::id()) {
                abort(403, 'Anda tidak memiliki hak akses untuk melihat booking ini.');
            }

            $linkedRental = null;
            if (! empty($spotBooking->midtrans_order_id) && Schema::hasTable('equipment_rentals')) {
                $linkedRental = EquipmentRental::where('midtrans_order_id', $spotBooking->midtrans_order_id)->first();
            }

            $paymentMethodInfo = ! empty($spotBooking->payment_method)
                ? $midtrans->findPaymentMethod($spotBooking->payment_method)
                : null;

            $midtransEnabled = $midtrans->isConfigured();
            $midtransClientKey = $midtrans->clientKey();
            $midtransSnapJsUrl = $midtrans->snapJsUrl();
            $qrSvg = $qr->renderSvg($qr->checkInUrl($spotBooking->booking_code));
            $qrPngUrl = $qr->signedPngUrl($spotBooking->booking_code);

            return view('guest.spot-booking-detail', compact(
                'spotBooking',
                'linkedRental',
                'paymentMethodInfo',
                'midtransEnabled',
                'midtransClientKey',
                'midtransSnapJsUrl',
                'qrSvg',
                'qrPngUrl'
            ));
        }

        if (! $booking) {
            abort(404);
        }

        // Ensure user can only view their own booking unless staff/admin
        if (Auth::user()->isUser() && $booking->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat booking ini.');
        }

        return view('guest.booking-detail', compact('booking'));
    }

    /**
     * Cancel a spot booking made via the interactive map.
     */
    public function cancelSpot(int $id): RedirectResponse
    {
        $spotBooking = SpotBooking::where('user_id', Auth::id())->findOrFail($id);

        if (in_array($spotBooking->status, ['Cancelled', 'Checked Out'], true)) {
            return back()->with('error', 'Reservasi ini tidak dapat dibatalkan.');
        }

        $spotBooking->update(['status' => 'Cancelled']);

        ActivityLog::log(
            'Pembatalan Spot Booking',
            'Pengguna '.Auth::user()->name." membatalkan reservasi spot {$spotBooking->spot_code} ({$spotBooking->booking_code})."
        );

        return back()->with('success', "Reservasi tempat camping {$spotBooking->spot_code} ({$spotBooking->booking_code}) berhasil dibatalkan.");
    }

    /**
     * Upload payment proof.
     */
    public function uploadPayment(Request $request, int $id): RedirectResponse
    {
        $booking = Booking::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'payment_method' => ['nullable', 'string'],
        ], [
            'payment_proof.required' => 'Pilih file foto atau screenshot bukti transfer.',
            'payment_proof.image' => 'File harus berupa gambar.',
            'payment_proof.max' => 'Ukuran file gambar maksimal 4MB.',
        ]);

        $payment = $booking->payment ?? new Payment(['booking_id' => $booking->id]);

        if ($request->hasFile('payment_proof')) {
            $path = $request->file('payment_proof')->store('payments', 'public');
            $payment->payment_proof = '/storage/'.$path;
        }

        if ($request->filled('payment_method')) {
            $payment->payment_method = $request->payment_method;
        }

        $payment->payment_status = 'Waiting Verification';
        $payment->save();

        $booking->update(['booking_status' => 'Menunggu Verifikasi']);

        ActivityLog::log(
            'Bukti Transfer Diunggah',
            "Pengguna mengunggah bukti pembayaran untuk kode booking {$booking->booking_code}."
        );

        return back()->with('success', 'Bukti pembayaran berhasil diunggah! Petugas akan segera memverifikasi dalam waktu 1x24 jam.');
    }

    /**
     * Cancel booking.
     */
    public function cancel(int $id): RedirectResponse
    {
        $booking = Booking::where('user_id', Auth::id())->findOrFail($id);

        if (! in_array($booking->booking_status, ['Pending', 'Menunggu Pembayaran'])) {
            return back()->with('error', 'Booking dengan status ini tidak dapat dibatalkan secara mandiri. Silakan hubungi petugas.');
        }

        $booking->update(['booking_status' => 'Cancelled']);

        if ($booking->payment) {
            $booking->payment->update(['payment_status' => 'Rejected']);
        }

        ActivityLog::log(
            'Booking Dibatalkan',
            "Pengguna membatalkan reservasi {$booking->booking_code}."
        );

        return back()->with('success', 'Reservasi berhasil dibatalkan.');
    }

    /**
     * Request stay extension.
     */
    public function extendStay(Request $request, int $id): RedirectResponse
    {
        $booking = Booking::where('user_id', Auth::id())->findOrFail($id);

        if (! in_array($booking->booking_status, ['Confirmed', 'Checked In'])) {
            return back()->with('error', 'Perpanjangan hanya dapat diajukan untuk reservasi yang telah terkonfirmasi atau sedang check-in.');
        }

        $request->validate([
            'new_check_out' => ['required', 'date', 'after:'.$booking->check_out->format('Y-m-d')],
        ], [
            'new_check_out.required' => 'Tanggal check-out baru wajib dipilih.',
            'new_check_out.after' => 'Tanggal perpanjangan harus setelah tanggal check-out saat ini ('.$booking->check_out->format('d/m/Y').').',
        ]);

        $oldCheckOut = $booking->check_out->format('Y-m-d');
        $newCheckOut = $request->input('new_check_out');

        // Check availability for the extended date range
        $accommodation = $booking->accommodation;
        $isAvailable = $accommodation->isAvailable($oldCheckOut, $newCheckOut, $booking->id);

        if (! $isAvailable) {
            return back()->with('error', 'Maaf, unit ini sudah dipesan oleh tamu lain pada tanggal perpanjangan tersebut.');
        }

        $extraNights = Carbon::parse($oldCheckOut)->diffInDays(Carbon::parse($newCheckOut)) ?: 1;
        $additionalPrice = $extraNights * $accommodation->price_per_night;

        ExtensionRequest::create([
            'booking_id' => $booking->id,
            'old_check_out' => $oldCheckOut,
            'new_check_out' => $newCheckOut,
            'additional_price' => $additionalPrice,
            'status' => 'Pending',
        ]);

        ActivityLog::log(
            'Permintaan Perpanjangan Menginap',
            "Pengguna mengajukan perpanjangan booking {$booking->booking_code} hingga {$newCheckOut} (tambah {$extraNights} malam)."
        );

        return back()->with('success', 'Permintaan perpanjangan masa menginap berhasil diajukan! Biaya tambahan: Rp '.number_format($additionalPrice, 0, ',', '.').'. Petugas akan segera memverifikasi.');
    }

    /**
     * Submit review after stay.
     */
    public function storeReview(Request $request, int $id): RedirectResponse
    {
        $booking = Booking::where('user_id', Auth::id())->findOrFail($id);

        if ($booking->booking_status !== 'Checked Out') {
            return back()->with('error', 'Ulasan hanya dapat diberikan setelah masa menginap selesai (Checked Out).');
        }

        if ($booking->review) {
            return back()->with('error', 'Anda telah memberikan ulasan untuk pengalaman menginap ini.');
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'max:1000'],
        ], [
            'rating.required' => 'Pilih bintang penilaian 1 hingga 5.',
            'comment.required' => 'Tuliskan ulasan singkat mengenai pengalaman menginap Anda.',
        ]);

        Review::create([
            'user_id' => Auth::id(),
            'booking_id' => $booking->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
        ]);

        ActivityLog::log(
            'Ulasan Baru Dikirim',
            "Pengguna memberikan ulasan bintang {$validated['rating']} untuk booking {$booking->booking_code}."
        );

        return back()->with('success', 'Terima kasih atas ulasan dan masukan Anda!');
    }
}
