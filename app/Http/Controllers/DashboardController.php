<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomTap;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function index(): View
    {
        Booking::autoCancelNoShow();
        $today = Carbon::now('Asia/Jakarta')->toDateString();

        $rooms = Room::query()->get();
        $jadwalHariIni = Booking::query()
            ->where('tanggal_meeting', $today)
            ->orderBy('jam_meeting')
            ->get();

        $bookingHariIni = Booking::query()
            ->where('tanggal_meeting', $today)
            ->where('status_pinjam', '!=', 'Dibatalkan')
            ->count();

        $totalAgenda = Booking::query()->count();
        $menungguCount = Booking::query()->where('status_pinjam', 'Menunggu')->count();

        return view('pages.dashboard', [
            'hal' => 'Dashboard',
            'rooms' => $rooms,
            'total_ruangan' => $rooms->count(),
            'booking_hari_ini' => $bookingHariIni,
            'total_agenda' => $totalAgenda,
            'status_counts' => ['menunggu' => $menungguCount],
            'jadwal_hari_ini' => $jadwalHariIni,
        ]);
    }

    public function pendingNotifications(): JsonResponse
    {
        return response()->json([
            'jumlah' => Booking::query()->where('status_pinjam', 'Menunggu')->count(),
        ]);
    }

    public function usersIndex(): View
    {
        return view('pages.users', [
            'hal' => 'Manage User Accounts',
            'tb' => User::query()->orderBy('level')->get(),
        ]);
    }

    public function usersStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'fullname' => ['required', 'string', 'max:50'],
            'username' => ['required', 'string', 'max:30'],
            'password' => ['required', 'string'],
            'level' => ['required', 'in:Admin,Resepsionis,Pengguna'],
        ]);

        if (User::query()->where('username', $validated['username'])->exists()) {
            return redirect()->route('users.index')
                ->with('pesan_error', 'Username is already in use. Please choose another username.');
        }

        User::query()->create([
            'fullname' => trim($validated['fullname']),
            'username' => trim($validated['username']),
            'password' => Hash::make($validated['password']),
            'level' => $validated['level'],
        ]);

        return redirect()->route('users.index')
            ->with('pesan_sukses', 'User account created successfully.');
    }

    public function usersUpdate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string'],
            'fullname' => ['required', 'string', 'max:50'],
            'level' => ['required', 'in:Admin,Resepsionis,Pengguna'],
        ]);

        User::query()
            ->where('username', $validated['username'])
            ->update([
                'fullname' => trim($validated['fullname']),
                'level' => $validated['level'],
            ]);

        return redirect()->route('users.index')
            ->with('pesan_sukses', 'User account updated successfully.');
    }

    public function usersDestroy(Request $request): RedirectResponse
    {
        $username = (string) $request->input('username');
        User::query()->where('username', $username)->delete();

        return redirect()->route('users.index')
            ->with('pesan_sukses', 'User account deleted.');
    }

    public function roomsIndex(): View
    {
        return view('pages.rooms', [
            'hal' => 'Manage Rooms',
            'tb' => Room::query()->get(),
        ]);
    }

    public function roomsList(): View
    {
        return view('pages.rooms-list', [
            'hal' => 'Meeting Rooms',
            'tb' => Room::query()->get(),
        ]);
    }

    public function roomAvailability(Request $request): View
    {
        $now = Carbon::now('Asia/Jakarta');
        $today = $now->toDateString();

        $rooms = Room::query()->get();
        $tanggal = (string) $request->query('tanggal', '');
        $namaRuangan = (string) $request->query('ruangan', '');

        if (! $tanggal || strtotime($tanggal) === false || date('Y-m-d', strtotime($tanggal)) !== $tanggal || $tanggal < $today) {
            $tanggal = $today;
        }

        $roomNames = $rooms->pluck('nama_ruangan')->all();
        if (! $namaRuangan || ! in_array($namaRuangan, $roomNames, true)) {
            $namaRuangan = $roomNames[0] ?? '';
        }

        $slots = [];
        for ($hour = 8; $hour < 17; $hour++) {
            $slots[] = sprintf('%02d:00', $hour);
        }

        $bookedSlots = $namaRuangan ? Booking::usedSlots($namaRuangan, $tanggal) : [];
        $elapsedSlots = [];

        if ($tanggal === $today) {
            $currentHourSlot = $now->format('H:00');
            $currentMinute = (int) $now->format('i');

            foreach ($slots as $slot) {
                if ($slot < $currentHourSlot || ($slot === $currentHourSlot && $currentMinute >= 45)) {
                    $elapsedSlots[] = $slot;
                }
            }
        }

        return view('pages.availability', [
            'hal' => 'Room Availability',
            'tb' => $rooms,
            'slots' => $slots,
            'booked_slots' => $bookedSlots,
            'elapsed_slots' => $elapsedSlots,
            'tanggal' => $tanggal,
            'nama_ruangan' => $namaRuangan,
        ]);
    }

    public function roomsStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_ruangan' => ['required', 'string', 'max:10'],
            'nama_ruangan' => ['required', 'string', 'max:50'],
            'kapasitas' => ['required', 'integer', 'min:1'],
        ]);

        if (Room::query()->where('id_ruangan', $validated['id_ruangan'])->exists()) {
            return redirect()->route('rooms.index')
                ->with('pesan_error', 'Room ID already exists.');
        }

        Room::query()->create([
            'id_ruangan' => trim($validated['id_ruangan']),
            'nama_ruangan' => trim($validated['nama_ruangan']),
            'kapasitas' => (int) $validated['kapasitas'],
            'status' => 'Tersedia',
            'room_qr_key' => Str::random(32),
        ]);

        return redirect()->route('rooms.index')
            ->with('pesan_sukses', 'Meeting room added successfully.');
    }

    public function roomsUpdate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_ruangan' => ['required', 'string'],
            'nama_ruangan' => ['required', 'string', 'max:50'],
            'kapasitas' => ['required', 'integer', 'min:1'],
        ]);

        Room::query()
            ->where('id_ruangan', $validated['id_ruangan'])
            ->update([
                'nama_ruangan' => trim($validated['nama_ruangan']),
                'kapasitas' => (int) $validated['kapasitas'],
            ]);

        return redirect()->route('rooms.index')
            ->with('pesan_sukses', 'Meeting room updated successfully.');
    }

    public function roomsDestroy(Request $request): RedirectResponse
    {
        $id = (string) $request->input('id_ruangan');
        Room::query()->where('id_ruangan', $id)->delete();

        return redirect()->route('rooms.index')
            ->with('pesan_sukses', 'Meeting room deleted.');
    }

    public function bookingsIndex(Request $request): View
    {
        Booking::autoCancelNoShow();

        $user = Auth::user();
        $now = Carbon::now('Asia/Jakarta');
        $today = $now->toDateString();
        $yesterday = $now->copy()->subDay()->toDateString();

        $filterPeriode = (string) $request->query('periode', 'semua');
        if (! in_array($filterPeriode, ['semua', 'hari_ini', 'kemarin'], true)) {
            $filterPeriode = 'semua';
        }

        $query = Booking::query()->orderByDesc('id_peminjaman');
        if ($user->level === 'Pengguna') {
            $query->where('peminjam', $user->fullname);
        }
        if ($filterPeriode === 'hari_ini') {
            $query->where('tanggal_meeting', $today);
        } elseif ($filterPeriode === 'kemarin') {
            $query->where('tanggal_meeting', $yesterday);
        }

        $bookings = $query->get();
        $rooms = Room::query()->get();

        $selectedDate = (string) $request->query('tanggal_meeting', '');
        if (! $selectedDate || strtotime($selectedDate) === false || date('Y-m-d', strtotime($selectedDate)) !== $selectedDate) {
            $selectedDate = $today;
        }

        $roomNames = $rooms->pluck('nama_ruangan')->all();
        $selectedRoom = (string) $request->query('nama_ruangan', '');
        if (! in_array($selectedRoom, $roomNames, true)) {
            $selectedRoom = $roomNames[0] ?? '';
        }

        $bookingSlots = [];
        for ($hour = 8; $hour < 17; $hour++) {
            $bookingSlots[] = sprintf('%02d:00', $hour);
        }

        $selectedTime = (string) $request->query('jam_meeting', '');
        if (! in_array($selectedTime, $bookingSlots, true)) {
            $selectedTime = '';
        }

        $occupiedSlots = $selectedRoom ? Booking::usedSlots($selectedRoom, $selectedDate) : [];
        $elapsedBookingSlots = [];
        if ($selectedDate === $today) {
            $currentHourSlot = $now->format('H:00');
            $currentMinute = (int) $now->format('i');
            foreach ($bookingSlots as $slot) {
                if ($slot < $currentHourSlot || ($slot === $currentHourSlot && $currentMinute >= 45)) {
                    $elapsedBookingSlots[] = $slot;
                }
            }
        }

        return view('pages.bookings', [
            'hal' => 'Room Bookings',
            'tb' => $bookings,
            'tb_ruangan' => $rooms,
            'next_booking_id' => Booking::nextBookingId(),
            'booking_slots' => $bookingSlots,
            'occupied_slots' => $occupiedSlots,
            'elapsed_booking_slots' => $elapsedBookingSlots,
            'selected_date' => $selectedDate,
            'selected_room' => $selectedRoom,
            'selected_time' => $selectedTime,
            'filter_periode' => $filterPeriode,
        ]);
    }

    public function bookingsStore(Request $request): RedirectResponse
    {
        $now = Carbon::now('Asia/Jakarta');
        $today = $now->toDateString();

        $idPeminjaman = trim((string) $request->input('id_peminjaman', Booking::nextBookingId()));
        $peminjam = (string) ($request->input('peminjam') ?: Auth::user()->fullname);
        $wPengajuan = (string) ($request->input('waktu_pengajuan') ?: $now->format('Y-m-d H:i:s'));
        $keterangan = trim((string) $request->input('keterangan'));
        $namaRuangan = (string) $request->input('nama_ruangan');
        $tanggalMeeting = (string) $request->input('tanggal_meeting');
        $jamMeeting = (string) $request->input('jam_meeting');
        $namaPeminjam = trim((string) $request->input('nama_peminjam'));
        $departemenPeminjam = trim((string) $request->input('departemen_peminjam'));
        $teleponPeminjam = trim((string) $request->input('telepon_peminjam'));

        $validSlots = [];
        for ($hour = 8; $hour < 17; $hour++) {
            $validSlots[] = sprintf('%02d:00', $hour);
        }

        $dateParts = explode('-', $tanggalMeeting);
        $dateIsValid = count($dateParts) === 3 && checkdate((int) $dateParts[1], (int) $dateParts[2], (int) $dateParts[0]);
        if (! $dateIsValid || $tanggalMeeting < $today || ! in_array($jamMeeting, $validSlots, true)) {
            return redirect()->route('bookings.index')
                ->with('pesan_error', 'Invalid meeting date or time slot.');
        }

        if ($tanggalMeeting === $today) {
            $currentHourSlot = $now->format('H:00');
            $currentMinute = (int) $now->format('i');
            if ($jamMeeting < $currentHourSlot || ($jamMeeting === $currentHourSlot && $currentMinute >= 45)) {
                return redirect()->route('bookings.index')
                    ->with('pesan_error', 'This time slot has already passed or has less than 15 minutes remaining. Please select another slot.');
            }
        }

        $roomExists = Room::query()->where('nama_ruangan', $namaRuangan)->exists();
        if (! $roomExists || Booking::isSlotTaken($namaRuangan, $tanggalMeeting, $jamMeeting . ':00')) {
            return redirect()->route('bookings.index')
                ->with('pesan_error', 'This slot was just booked. Please select another room or time slot.');
        }

        if (Booking::query()->where('id_peminjaman', $idPeminjaman)->exists()) {
            $idPeminjaman = Booking::nextBookingId();
        }

        Booking::query()->create([
            'id_peminjaman' => $idPeminjaman,
            'peminjam' => $peminjam,
            'nama_peminjam' => $namaPeminjam,
            'departemen_peminjam' => $departemenPeminjam,
            'telepon_peminjam' => $teleponPeminjam,
            'waktu_pengajuan' => $wPengajuan,
            'tanggal_meeting' => $tanggalMeeting,
            'jam_meeting' => $jamMeeting,
            'keterangan' => $keterangan,
            'ruangan_dipinjam' => $namaRuangan,
            'verifikasi_bp' => '-',
            'verifikasi_kabag' => '-',
            'status_pinjam' => 'Menunggu',
        ]);

        return redirect()->route('bookings.index')
            ->with('pesan_sukses', 'Booking request ' . $idPeminjaman . ' submitted successfully.');
    }

    public function bookingsUpdate(Request $request): RedirectResponse
    {
        $id = (string) $request->input('id_peminjaman');
        $keterangan = trim((string) $request->input('keterangan'));

        Booking::query()
            ->where('id_peminjaman', $id)
            ->update(['keterangan' => $keterangan]);

        return redirect()->route('bookings.index')
            ->with('pesan_sukses', 'Booking agenda updated.');
    }

    public function bookingsApprove(Request $request): RedirectResponse
    {
        $id = (string) $request->input('id_peminjaman');
        $waktu = (string) ($request->input('waktu_penyetujuan') ?: Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s'));

        Booking::query()
            ->where('id_peminjaman', $id)
            ->update([
                'waktu_penyetujuan' => $waktu,
                'verifikasi_bp' => 'OK',
                'verifikasi_kabag' => 'OK',
                'status_pinjam' => 'Disetujui',
            ]);

        return redirect()->route('bookings.index')
            ->with('pesan_sukses', 'Booking ' . $id . ' approved.');
    }

    public function bookingsCancel(Request $request): RedirectResponse
    {
        $id = (string) $request->input('id_peminjaman');
        $waktu = (string) ($request->input('waktu_pembatalan') ?: Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s'));

        Booking::query()
            ->where('id_peminjaman', $id)
            ->update([
                'waktu_pembatalan' => $waktu,
                'status_pinjam' => 'Dibatalkan',
            ]);

        return redirect()->route('bookings.index')
            ->with('pesan_sukses', 'Booking ' . $id . ' cancelled.');
    }

    public function bookingsComplete(Request $request): RedirectResponse
    {
        $id = (string) $request->input('id_peminjaman');
        $waktu = (string) ($request->input('waktu_pengembalian') ?: Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s'));

        Booking::query()
            ->where('id_peminjaman', $id)
            ->update([
                'waktu_pengembalian' => $waktu,
                'status_pinjam' => 'Selesai',
            ]);

        return redirect()->route('bookings.index')
            ->with('pesan_sukses', 'Booking ' . $id . ' marked as completed.');
    }

    public function bookingsDestroy(Request $request): RedirectResponse
    {
        $id = (string) $request->input('id_peminjaman');
        Booking::query()->where('id_peminjaman', $id)->delete();

        return redirect()->route('bookings.index')
            ->with('pesan_sukses', 'Booking ' . $id . ' deleted.');
    }

    public function reportFilter(Request $request): View|RedirectResponse
    {
        $tglAwal = (string) $request->input('tgl_awal');
        $tglAkhir = (string) $request->input('tgl_akhir');

        if (! $tglAwal || ! $tglAkhir) {
            return redirect()->route('bookings.index');
        }

        $bookings = Booking::query()
            ->where('waktu_pengajuan', '>=', $tglAwal)
            ->where('waktu_pengajuan', '<=', $tglAkhir . ' 23:59:59')
            ->orderByDesc('id_peminjaman')
            ->get();

        return view('pages.report', [
            'hal' => 'Booking Report',
            'tb' => $bookings,
            'tanggal_awal' => $tglAwal,
            'tanggal_akhir' => $tglAkhir,
        ]);
    }

    public function accessHistory(): View
    {
        return view('pages.access-history', [
            'hal' => 'Room Access History',
            'tb' => RoomTap::query()->orderByDesc('id')->get(),
        ]);
    }

    public function downloadAccessHistory(): Response
    {
        $rows = RoomTap::query()->orderByDesc('id')->get();
        $filename = 'Room_Access_History_' . Carbon::now('Asia/Jakarta')->format('d-m-Y_H.i') . '.xls';

        return response()
            ->view('pages.export-access-history', ['tb' => $rows])
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    public function downloadReport(Request $request): Response
    {
        $tglAwal = (string) $request->input('tanggal_awal');
        $tglAkhir = (string) $request->input('tanggal_akhir');

        $rows = Booking::query()
            ->where('waktu_pengajuan', '>=', $tglAwal)
            ->where('waktu_pengajuan', '<=', $tglAkhir . ' 23:59:59')
            ->orderByDesc('id_peminjaman')
            ->get();

        $filename = 'Room_Booking_Report_' . Carbon::now('Asia/Jakarta')->format('d-m-Y_H.i') . '.xls';

        return response()
            ->view('pages.export-report', [
                'tb' => $rows,
                'tanggal_awal' => $tglAwal,
                'tanggal_akhir' => $tglAkhir,
            ])
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    public function processCheckIn(string $id): RedirectResponse
    {
        $user = Auth::user();
        $booking = Booking::query()->find($id);

        if (! $booking) {
            return redirect()->route('bookings.index')->with('pesan_error', 'Booking record not found.');
        }

        $isOwner = (strcasecmp(trim((string) $booking->peminjam), trim($user->fullname)) === 0)
            || ($booking->nama_peminjam && strcasecmp(trim((string) $booking->nama_peminjam), trim($user->fullname)) === 0);

        if (! $user->isAdmin() && ! $isOwner) {
            return redirect()->route('bookings.index')->with('pesan_error', 'You are not authorized to check in for this booking.');
        }

        if ($booking->status_pinjam !== 'Disetujui') {
            return redirect()->route('bookings.index')->with('pesan_error', 'Booking is not approved or is no longer active.');
        }

        if (! empty($booking->waktu_checkin)) {
            return redirect()->route('bookings.index')
                ->with('pesan_sukses', 'Room already checked in at ' . date('H:i', strtotime($booking->waktu_checkin)));
        }

        $now = Carbon::now('Asia/Jakarta');
        $today = $now->toDateString();
        $meetingStart = Carbon::parse($booking->tanggal_meeting . ' ' . $booking->jam_meeting, 'Asia/Jakarta');
        $toleranceLimit = $meetingStart->copy()->addMinutes(10);

        if ($booking->tanggal_meeting !== $today || $now->lt($meetingStart)) {
            return redirect()->route('bookings.index')
                ->with('pesan_error', 'Check-in is not open yet. Check-in is only available on the meeting date starting at ' . substr((string) $booking->jam_meeting, 0, 5) . '.');
        }

        if ($now->gt($toleranceLimit)) {
            $booking->update([
                'status_pinjam' => 'Dibatalkan',
                'waktu_pembatalan' => $now->format('Y-m-d H:i:s'),
                'keterangan' => $booking->keterangan . ' [Auto-Cancel: Missed 10-min check-in window]',
            ]);

            return redirect()->route('bookings.index')
                ->with('pesan_error', 'Sorry, the 10-minute check-in window has expired. Booking cancelled automatically.');
        }

        $nowStr = $now->format('Y-m-d H:i:s');
        $booking->update(['waktu_checkin' => $nowStr]);

        RoomTap::query()->create([
            'id_kartu' => 'CHECKIN-' . substr((string) $booking->peminjam, 0, 10),
            'nama_ruangan' => $booking->ruangan_dipinjam,
            'waktu_akses' => $nowStr,
            'status_akses' => 'Dibuka',
        ]);

        return redirect()->route('bookings.index')
            ->with('pesan_sukses', 'Check-in verified! Room ' . $booking->ruangan_dipinjam . ' is now officially in use.');
    }

    public function scanQr(string $roomKey): RedirectResponse
    {
        $room = Room::query()->where('room_qr_key', $roomKey)->first();
        if (! $room) {
            abort(400, 'Invalid Room QR Code!');
        }

        $user = Auth::user();
        $now = Carbon::now('Asia/Jakarta');
        $today = $now->toDateString();

        $query = Booking::query()
            ->where('ruangan_dipinjam', $room->nama_ruangan)
            ->where('tanggal_meeting', $today)
            ->where('status_pinjam', 'Disetujui')
            ->whereNull('waktu_checkin');

        if (! $user->isAdmin()) {
            $query->where('peminjam', $user->fullname);
        }

        $activeBooking = $query->first();

        if (! $activeBooking) {
            return redirect()->route('bookings.index')
                ->with('pesan_error', 'No active booking requires check-in for ' . $room->nama_ruangan . '.');
        }

        $meetingStart = Carbon::parse($activeBooking->tanggal_meeting . ' ' . $activeBooking->jam_meeting, 'Asia/Jakarta');
        $toleranceLimit = $meetingStart->copy()->addMinutes(10);

        if ($now->lt($meetingStart)) {
            return redirect()->route('bookings.index')
                ->with('pesan_error', 'Check-in is not open yet. Check-in starts at ' . substr((string) $activeBooking->jam_meeting, 0, 5) . '.');
        }

        if ($now->gt($toleranceLimit)) {
            $activeBooking->update([
                'status_pinjam' => 'Dibatalkan',
                'waktu_pembatalan' => $now->format('Y-m-d H:i:s'),
                'keterangan' => $activeBooking->keterangan . ' [Auto-Cancel: Missed 10-min check-in window]',
            ]);

            return redirect()->route('bookings.index')
                ->with('pesan_error', '10-minute check-in window expired. Booking cancelled.');
        }

        $nowStr = $now->format('Y-m-d H:i:s');
        $activeBooking->update(['waktu_checkin' => $nowStr]);

        RoomTap::query()->create([
            'id_kartu' => 'QR-' . substr((string) $activeBooking->peminjam, 0, 10),
            'nama_ruangan' => $room->nama_ruangan,
            'waktu_akses' => $nowStr,
            'status_akses' => 'Dibuka',
        ]);

        return redirect()->route('bookings.index')
            ->with('pesan_sukses', 'QR Check-in successful for ' . $room->nama_ruangan . '!');
    }

    public function showRoomQr(string $roomKey): View
    {
        $room = Room::query()
            ->where('room_qr_key', $roomKey)
            ->orWhere('id_ruangan', $roomKey)
            ->firstOrFail();

        return view('pages.qr-room', [
            'hal' => 'Room QR Code - ' . $room->nama_ruangan,
            'room' => $room,
        ]);
    }

    public function googleCalendar(string $id): RedirectResponse
    {
        $booking = Booking::query()->find($id);
        if (! $booking) {
            return redirect()->route('bookings.index');
        }

        $jam = $booking->jam_meeting ?: '09:00:00';
        $tgl = $booking->tanggal_meeting ?: Carbon::now('Asia/Jakarta')->toDateString();
        $start = Carbon::parse($tgl . ' ' . $jam, 'Asia/Jakarta');
        $end = $start->copy()->addHour();

        $peminjamLabel = $booking->nama_peminjam ?: $booking->peminjam;
        $deptLabel = $booking->departemen_peminjam ?: 'General';

        $title = 'Meeting: ' . $booking->keterangan . ' (' . $booking->ruangan_dipinjam . ')';
        $details = "Meeting Agenda: {$booking->keterangan}\n"
            . "Booked By: {$peminjamLabel} ({$deptLabel})\n"
            . "Room: {$booking->ruangan_dipinjam}\n"
            . "Booking ID: {$booking->id_peminjaman}\n"
            . "PT Medquest Jaya Global Meeting Room Booking System";
        $loc = $booking->ruangan_dipinjam . ' Room, PT Medquest Jaya Global';

        $url = 'https://calendar.google.com/calendar/render?action=TEMPLATE'
            . '&text=' . urlencode($title)
            . '&dates=' . $start->utc()->format('Ymd\THis\Z') . '/' . $end->utc()->format('Ymd\THis\Z')
            . '&details=' . urlencode($details)
            . '&location=' . urlencode($loc);

        return redirect()->away($url);
    }

    public function icsCalendar(string $id): Response|RedirectResponse
    {
        $booking = Booking::query()->find($id);
        if (! $booking) {
            return redirect()->route('bookings.index');
        }

        $jam = $booking->jam_meeting ?: '09:00:00';
        $tgl = $booking->tanggal_meeting ?: Carbon::now('Asia/Jakarta')->toDateString();
        $start = Carbon::parse($tgl . ' ' . $jam, 'Asia/Jakarta');
        $end = $start->copy()->addHour();

        $peminjamLabel = $booking->nama_peminjam ?: $booking->peminjam;
        $deptLabel = $booking->departemen_peminjam ?: 'General';

        $summary = 'Meeting: ' . $booking->keterangan . ' (' . $booking->ruangan_dipinjam . ')';
        $desc = 'Agenda: ' . $booking->keterangan . '\\nBooked By: ' . $peminjamLabel . ' (' . $deptLabel . ')\\nID: ' . $booking->id_peminjaman . '\\nPT Medquest Jaya Global';
        $loc = $booking->ruangan_dipinjam . ' Room, PT Medquest Jaya Global';

        $ics = "BEGIN:VCALENDAR\r\n"
            . "VERSION:2.0\r\n"
            . "PRODID:-//PT Medquest Jaya Global//Meeting Room Booking//EN\r\n"
            . "CALSCALE:GREGORIAN\r\n"
            . "METHOD:PUBLISH\r\n"
            . "BEGIN:VEVENT\r\n"
            . "UID:booking-{$booking->id_peminjaman}@medquest.co.id\r\n"
            . 'DTSTAMP:' . gmdate('Ymd\THis\Z') . "\r\n"
            . 'DTSTART:' . $start->utc()->format('Ymd\THis\Z') . "\r\n"
            . 'DTEND:' . $end->utc()->format('Ymd\THis\Z') . "\r\n"
            . 'SUMMARY:' . str_replace(["\r", "\n"], ' ', $summary) . "\r\n"
            . 'DESCRIPTION:' . str_replace(["\r", "\n"], ['', '\\n'], $desc) . "\r\n"
            . "LOCATION:{$loc}\r\n"
            . "STATUS:CONFIRMED\r\n"
            . "END:VEVENT\r\n"
            . "END:VCALENDAR\r\n";

        return response($ics, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="Meeting-Medquest-' . $booking->id_peminjaman . '.ics"',
        ]);
    }

    public function exportExcel(Request $request): Response|StreamedResponse
    {
        Booking::autoCancelNoShow();

        $user = Auth::user();
        $now = Carbon::now('Asia/Jakarta');
        $periode = (string) $request->query('periode', 'semua');
        if (! in_array($periode, ['hari_ini', 'kemarin', 'semua'], true)) {
            $periode = 'semua';
        }

        $query = Booking::query()->orderByDesc('tanggal_meeting')->orderByDesc('jam_meeting');
        if ($user->level === 'Pengguna') {
            $query->where('peminjam', $user->fullname);
        }
        if ($periode === 'hari_ini') {
            $query->where('tanggal_meeting', $now->toDateString());
        } elseif ($periode === 'kemarin') {
            $query->where('tanggal_meeting', $now->copy()->subDay()->toDateString());
        }

        $data = $query->get();
        $filename = 'Room_Booking_Report_Medquest_' . $periode . '.csv';

        return response()->streamDownload(function () use ($data) {
            $output = fopen('php://output', 'w');
            fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fwrite($output, "sep=;\r\n");

            fputcsv($output, [
                'No',
                'Booking ID',
                'Meeting Date',
                'Start Time',
                'Meeting Room',
                'Agenda / Notes',
                'Requester Name',
                'Department',
                'Phone Number',
                'Status',
                'Check-In Time',
                'Submitted At',
                'Approved At',
                'Cancelled At',
            ], ';');

            $no = 1;
            foreach ($data as $row) {
                $pem = $row->nama_peminjam ?: $row->peminjam;
                $dept = $row->departemen_peminjam ?: '-';
                $telp = $row->telepon_peminjam ?: '-';
                $tgl = $row->tanggal_meeting ? date('d/m/Y', strtotime($row->tanggal_meeting)) : '-';
                $jam = $row->jam_meeting ? substr((string) $row->jam_meeting, 0, 5) . ' WIB' : '-';
                $checkin = $row->waktu_checkin ? date('d/m/Y H:i', strtotime($row->waktu_checkin)) : 'Not Checked In';
                $ajukan = $row->waktu_pengajuan ? date('d/m/Y H:i', strtotime($row->waktu_pengajuan)) : '-';
                $setuju = $row->waktu_penyetujuan ? date('d/m/Y H:i', strtotime($row->waktu_penyetujuan)) : '-';
                $batal = $row->waktu_pembatalan ? date('d/m/Y H:i', strtotime($row->waktu_pembatalan)) : '-';

                fputcsv($output, [
                    $no++,
                    $row->id_peminjaman,
                    $tgl,
                    $jam,
                    $row->ruangan_dipinjam,
                    $row->keterangan,
                    $pem,
                    $dept,
                    $telp,
                    $row->statusLabel(),
                    $checkin,
                    $ajukan,
                    $setuju,
                    $batal,
                ], ';');
            }

            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function printReport(Request $request): View
    {
        Booking::autoCancelNoShow();

        $user = Auth::user();
        $now = Carbon::now('Asia/Jakarta');
        $periode = (string) $request->query('periode', 'semua');
        if (! in_array($periode, ['hari_ini', 'kemarin', 'semua'], true)) {
            $periode = 'semua';
        }

        $query = Booking::query()->orderByDesc('tanggal_meeting')->orderByDesc('jam_meeting');
        if ($user->level === 'Pengguna') {
            $query->where('peminjam', $user->fullname);
        }
        if ($periode === 'hari_ini') {
            $query->where('tanggal_meeting', $now->toDateString());
        } elseif ($periode === 'kemarin') {
            $query->where('tanggal_meeting', $now->copy()->subDay()->toDateString());
        }

        return view('pages.print-report', [
            'peminjaman' => $query->get(),
            'periode' => $periode,
            'tanggal_cetak' => $now->format('d F Y, H:i') . ' WIB',
            'dicetak_oleh' => $user->fullname . ' (' . $user->roleLabel() . ')',
        ]);
    }

    public function guide(): View
    {
        Booking::autoCancelNoShow();

        return view('pages.guide', [
            'hal' => 'User Guide',
        ]);
    }
}
