<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $passwordHash = Hash::make('123123');

        $users = [
            ['username' => 'ryan', 'fullname' => 'Ryan', 'password' => $passwordHash, 'level' => 'Admin'],
            ['username' => 'operator', 'fullname' => 'Operations Receptionist', 'password' => $passwordHash, 'level' => 'Resepsionis'],
            ['username' => 'resepsionis', 'fullname' => 'Front Desk Medquest', 'password' => $passwordHash, 'level' => 'Resepsionis'],
            ['username' => 'nawal', 'fullname' => 'Nawwal Fadhil', 'password' => $passwordHash, 'level' => 'Pengguna'],
        ];

        foreach ($users as $user) {
            DB::table('tb_user')->updateOrInsert(
                ['username' => $user['username']],
                $user
            );
        }

        $rooms = [
            ['id_ruangan' => 'R001', 'nama_ruangan' => 'Pulau Jawa', 'status' => 'Tersedia', 'kapasitas' => 5, 'room_qr_key' => '425df689b3da49a46d8cca03ea61d525'],
            ['id_ruangan' => 'R002', 'nama_ruangan' => 'Pulau Bali', 'status' => 'Tersedia', 'kapasitas' => 6, 'room_qr_key' => 'ac21c50087cad0659cb183baff9aa63e'],
            ['id_ruangan' => 'R003', 'nama_ruangan' => 'Pulau Papua', 'status' => 'Tersedia', 'kapasitas' => 10, 'room_qr_key' => 'e508f4e4b5ae301725c43aa005070b3b'],
            ['id_ruangan' => 'R004', 'nama_ruangan' => 'Pulau Sumatra', 'status' => 'Tersedia', 'kapasitas' => 15, 'room_qr_key' => 'df39d8e0a2144bc7c7b111093bac81fa'],
            ['id_ruangan' => 'R005', 'nama_ruangan' => 'Pulau Kalimantan', 'status' => 'Tersedia', 'kapasitas' => 7, 'room_qr_key' => 'd97cbc1e96b14db386d7d205b813a62f'],
        ];

        foreach ($rooms as $room) {
            DB::table('tb_ruangan')->updateOrInsert(
                ['id_ruangan' => $room['id_ruangan']],
                $room
            );
        }

        if (DB::table('tb_peminjaman')->count() === 0) {
            DB::table('tb_peminjaman')->insert([
                [
                    'id_peminjaman' => 'DPK-00016',
                    'peminjam' => 'Ryan',
                    'ruangan_dipinjam' => 'Pulau Bali',
                    'keterangan' => 'IT Infrastructure Review',
                    'waktu_pengajuan' => '2026-10-26 15:54:10',
                    'waktu_penyetujuan' => '2026-10-26 15:54:53',
                    'waktu_pembatalan' => null,
                    'waktu_pengembalian' => '2026-10-27 10:57:22',
                    'verifikasi_bp' => '-',
                    'verifikasi_kabag' => '-',
                    'status_pinjam' => 'Selesai',
                    'tanggal_meeting' => '2026-10-28',
                    'jam_meeting' => '14:00:00',
                    'nama_peminjam' => 'Ryan',
                    'departemen_peminjam' => 'IT',
                    'telepon_peminjam' => '081200000001',
                    'waktu_checkin' => '2026-10-28 14:01:00',
                ],
                [
                    'id_peminjaman' => 'DPK-00020',
                    'peminjam' => 'Nawwal Fadhil',
                    'ruangan_dipinjam' => 'Pulau Jawa',
                    'keterangan' => 'Marketing Campaign Sync',
                    'waktu_pengajuan' => '2026-10-27 09:28:45',
                    'waktu_penyetujuan' => '2026-10-27 09:28:45',
                    'waktu_pembatalan' => null,
                    'waktu_pengembalian' => '2026-10-27 10:11:28',
                    'verifikasi_bp' => 'OK',
                    'verifikasi_kabag' => 'OK',
                    'status_pinjam' => 'Selesai',
                    'tanggal_meeting' => '2026-10-27',
                    'jam_meeting' => '09:40:00',
                    'nama_peminjam' => 'Nawwal Fadhil',
                    'departemen_peminjam' => 'Marketing',
                    'telepon_peminjam' => '08123456789',
                    'waktu_checkin' => '2026-10-27 09:43:20',
                ],
            ]);
        }

        if (DB::table('tb_tap')->count() === 0) {
            DB::table('tb_tap')->insert([
                [
                    'id_kartu' => 'CHECKIN-Nawwal',
                    'nama_ruangan' => 'Pulau Jawa',
                    'waktu_akses' => '2026-10-27 09:43:20',
                    'waktu_tutup' => '2026-10-27 10:11:28',
                    'status_akses' => 'Ditutup',
                ],
            ]);
        }
    }
}
