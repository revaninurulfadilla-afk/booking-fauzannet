<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Services\BookingRules;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

/** Otentikasi member (ID member / No HP + password). Sesi disimpan di session('member_id'). */
class MemberController extends Controller
{
    /** Member yang sedang masuk (atau null). */
    public static function aktif(): ?Pelanggan
    {
        $id = session('member_id');
        return $id ? Pelanggan::whereNotNull('id_member')->find($id) : null;
    }

    /** Dipanggil lewat fetch dari halaman Booking (JSON). */
    public function verifikasi(Request $request): JsonResponse
    {
        [$member, $pesan] = $this->cocokkan($request);
        if (!$member) {
            return response()->json(['message' => $pesan], 422);
        }
        return response()->json([
            'ok' => true,
            'nama' => $member->nama,
            'id_member' => $member->id_member,
            'saldo' => (int) $member->saldo,
            'saldo_label' => $member->saldo_label,
            'cukup' => $member->saldo >= BookingRules::MIN_SALDO_MEMBER,
        ]);
    }

    /** Form "Masuk member" di halaman Cek Status. */
    public function masuk(Request $request)
    {
        [$member, $pesan] = $this->cocokkan($request);
        if (!$member) {
            return back()->withInput($request->only('ident'))->withErrors(['member' => $pesan]);
        }
        return redirect()->route('status.form')->with('sukses', 'Berhasil masuk sebagai member ' . $member->nama . '.');
    }

    public function keluar()
    {
        session()->forget('member_id');
        return redirect()->route('status.form')->with('sukses', 'Anda sudah keluar dari akun member.');
    }

    /** @return array{0: ?Pelanggan, 1: ?string} */
    private function cocokkan(Request $request): array
    {
        $data = $request->validate([
            'ident' => 'required|string|max:30',
            'password' => 'required|string|max:100',
        ], [
            'ident.required' => 'ID member atau nomor HP wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $kunci = 'member|' . $request->ip();
        if (RateLimiter::tooManyAttempts($kunci, 5)) {
            return [null, 'Terlalu banyak percobaan. Coba lagi dalam ' . RateLimiter::availableIn($kunci) . ' detik.'];
        }

        $ident = trim($data['ident']);
        $hp = preg_replace('/\D/', '', $ident);

        $member = Pelanggan::whereNotNull('id_member')->whereNotNull('password')
            ->where(function ($q) use ($ident, $hp) {
                $q->where('id_member', strtoupper($ident));
                if ($hp !== '') {
                    $q->orWhere('no_hp', $hp);
                }
            })->first();

        if (!$member || !Hash::check($data['password'], $member->password)) {
            RateLimiter::hit($kunci, 60);
            return [null, 'ID member / nomor HP atau password salah.'];
        }

        RateLimiter::clear($kunci);
        session(['member_id' => $member->id]);
        return [$member, null];
    }
}