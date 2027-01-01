<?php

namespace App\Console\Commands;

use App\Models\Admin;
use App\Models\Dokter;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class AturAkunKlinik extends Command
{
    protected $signature = 'klinik:atur-akun
        {--role= : Jenis akun (admin atau perawat)}
        {--username= : Username login akun}
        {--nama= : Nama tampilan (khusus akun perawat/dokter)}
        {--password= : Kata sandi baru (minimal 10 karakter)}';

    protected $description = 'Membuat atau memperbarui akun Admin Central dan Perawat Central untuk operasional produksi';

    public function handle(): int
    {
        $roleInput = strtolower(trim((string) $this->option('role')));
        if ($roleInput === '') {
            $roleInput = (string) $this->choice(
                'Pilih jenis akun yang ingin diatur',
                ['admin', 'perawat'],
                0
            );
        }

        if ($roleInput === 'dokter') {
            $roleInput = 'perawat';
        }

        if (! in_array($roleInput, ['admin', 'perawat'], true)) {
            $this->error('Pilihan --role tidak valid. Gunakan "admin" atau "perawat".');

            return self::FAILURE;
        }

        $defaultUsername = $roleInput === 'admin' ? 'Admin Central' : 'Perawat Central';
        $username = trim((string) $this->option('username'));
        if ($username === '') {
            $username = trim((string) $this->ask('Username login', $defaultUsername));
        }

        if ($username === '' || mb_strlen($username) > 100) {
            $this->error('Username wajib diisi dan maksimal 100 karakter.');

            return self::FAILURE;
        }

        $nama = trim((string) $this->option('nama'));
        if ($roleInput === 'perawat' && $nama === '') {
            $nama = trim((string) $this->ask('Nama tampilan akun', 'Perawat Central'));
            if ($nama === '') {
                $nama = 'Perawat Central';
            }
        }

        $password = (string) $this->option('password');
        if ($password === '') {
            $password = (string) $this->secret('Kata sandi baru (minimal 10 karakter)');
            $konfirmasi = (string) $this->secret('Ulangi kata sandi baru');
            if ($password !== $konfirmasi) {
                $this->error('Konfirmasi kata sandi tidak cocok.');

                return self::FAILURE;
            }
        }

        if (mb_strlen($password) < 10) {
            $this->error('Kata sandi terlalu pendek. Minimal 10 karakter demi keamanan data klinik.');

            return self::FAILURE;
        }

        if ($roleInput === 'admin') {
            if (Dokter::where('username', $username)->exists()) {
                $this->error("Username \"{$username}\" sudah dipakai pada akun perawat/dokter.");

                return self::FAILURE;
            }

            $admin = Admin::where('username', $username)->first() ?? Admin::first();
            if ($admin) {
                $admin->update([
                    'username' => $username,
                    'password' => $password,
                ]);
                $aksi = 'diperbarui';
            } else {
                $admin = Admin::create([
                    'username' => $username,
                    'password' => $password,
                ]);
                $aksi = 'dibuat';
            }

            Log::channel('security')->info('account_configured_cli', [
                'role' => 'admin',
                'user_id' => $admin->id_admin,
                'username' => $admin->username,
                'action' => $aksi,
            ]);

            $this->info("Akun Admin Central (username: {$admin->username}) berhasil {$aksi}.");

            return self::SUCCESS;
        }

        if (Admin::where('username', $username)->exists()) {
            $this->error("Username \"{$username}\" sudah dipakai pada akun admin.");

            return self::FAILURE;
        }

        $perawat = Dokter::where('username', $username)->first() ?? Dokter::first();
        if ($perawat) {
            $perawat->update([
                'nama_lengkap' => $nama,
                'username' => $username,
                'password' => $password,
            ]);
            $aksi = 'diperbarui';
        } else {
            $perawat = Dokter::create([
                'nama_lengkap' => $nama,
                'username' => $username,
                'password' => $password,
            ]);
            $aksi = 'dibuat';
        }

        Log::channel('security')->info('account_configured_cli', [
            'role' => 'perawat',
            'user_id' => $perawat->id_dokter,
            'username' => $perawat->username,
            'nama_lengkap' => $perawat->nama_lengkap,
            'action' => $aksi,
        ]);

        $this->info("Akun {$perawat->nama_lengkap} (username: {$perawat->username}) berhasil {$aksi}.");

        return self::SUCCESS;
    }
}
