<?php

namespace App\Http\Controllers;

use App\Models\BuktiVideo;
use App\Models\JadwalTtd;
use App\Models\KonsumsiTtd;
use App\Models\User;
use App\Support\JendelaPengumpulan;
use App\Support\SiklusDosis;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Dashboard untuk petugas.
     */
    public function admin()
    {
        // Statistik keseluruhan.
        $totalRemaja = User::where('role', 'remaja')->count();

        $totalJadwal = JadwalTtd::count();

        $totalKonsumsi = KonsumsiTtd::count();

        // Satu query agregat untuk status verifikasi (dipakai kartu statistik
        // sekaligus donut chart).
        $statusBuktiRaw = BuktiVideo::query()
            ->selectRaw('status_verifikasi, COUNT(*) as jumlah')
            ->groupBy('status_verifikasi')
            ->get()
            ->pluck('jumlah', 'status_verifikasi');

        $menungguVerifikasi = (int) ($statusBuktiRaw['menunggu_verifikasi'] ?? 0);
        $videoTerverifikasi = (int) ($statusBuktiRaw['terverifikasi'] ?? 0);
        $perluUnggahUlang = (int) ($statusBuktiRaw['perlu_unggahan_ulang'] ?? 0);
        $totalBukti = $menungguVerifikasi + $videoTerverifikasi + $perluUnggahUlang;

        $statusBukti = [
            [
                'label' => 'Terverifikasi',
                'jumlah' => $videoTerverifikasi,
                'warna' => '#2F6B4F',
            ],
            [
                'label' => 'Menunggu Verifikasi',
                'jumlah' => $menungguVerifikasi,
                'warna' => '#A96A14',
            ],
            [
                'label' => 'Perlu Kirim Ulang',
                'jumlah' => $perluUnggahUlang,
                'warna' => '#A82A1E',
            ],
        ];

        foreach ($statusBukti as $index => $status) {
            $statusBukti[$index]['persen'] = $totalBukti > 0
                ? round($status['jumlah'] / $totalBukti * 100, 1)
                : 0;
        }

        // Gradien donut dihitung di sini agar Blade tetap sederhana. Segmen
        // terakhir dipaksa berakhir di 100% untuk menghindari celah pembulatan.
        $donutSegments = [];
        $offset = 0.0;
        $statusTerakhir = count($statusBukti) - 1;

        foreach ($statusBukti as $index => $status) {
            $end = $index === $statusTerakhir ? 100.0 : $offset + $status['persen'];
            $donutSegments[] = sprintf(
                '%s %.2F%% %.2F%%',
                $status['warna'],
                $offset,
                $end
            );
            $offset = $end;
        }

        $donutGradient = implode(', ', $donutSegments);

        // Pertumbuhan peserta: pendaftar baru per bulan (6 bulan terakhir)
        // sekaligus total kumulatifnya. Agregasi dilakukan di PHP agar
        // portabel antara MySQL dan SQLite (test).
        $bulanAwal = now()->startOfMonth()->subMonths(5);

        $pendaftarPerBulan = User::where('role', 'remaja')
            ->where('created_at', '>=', $bulanAwal)
            ->pluck('created_at')
            ->countBy(fn ($tanggal) => $tanggal->format('Y-m'));

        $pesertaSebelumnya = User::where('role', 'remaja')
            ->where('created_at', '<', $bulanAwal)
            ->count();

        $pesertaPerBulan = collect(range(0, 5))
            ->map(function ($offsetBulan) use ($bulanAwal, $pendaftarPerBulan, &$pesertaSebelumnya) {
                $bulan = $bulanAwal->copy()->addMonths($offsetBulan);
                $baru = (int) ($pendaftarPerBulan[$bulan->format('Y-m')] ?? 0);
                $pesertaSebelumnya += $baru;

                return [
                    'label' => $bulan->translatedFormat('M'),
                    'baru' => $baru,
                    'kumulatif' => $pesertaSebelumnya,
                    'tinggi' => 0,
                ];
            });

        $maksPendaftar = max(1, (int) $pesertaPerBulan->max('baru'));

        $pesertaPerBulan = $pesertaPerBulan
            ->map(function ($bulan) use ($maksPendaftar) {
                $bulan['tinggi'] = round($bulan['baru'] / $maksPendaftar * 100, 1);

                return $bulan;
            })
            ->values();

        // Partisipasi per jadwal: peserta unik yang mengirim bukti pada tiap
        // jadwal terakhir, dibandingkan dengan total peserta terdaftar.
        $partisipasiJadwal = JadwalTtd::query()
            ->withCount([
                'konsumsi as pengirim_bukti' => fn ($query) => $query->whereHas('buktiVideo'),
            ])
            ->whereDate('tanggal_jadwal', '<=', today())
            ->orderByDesc('tanggal_jadwal')
            ->orderByDesc('jam_jadwal')
            ->take(6)
            ->get()
            ->reverse()
            ->values()
            ->map(function (JadwalTtd $jadwal) use ($totalRemaja) {
                $pengirim = (int) $jadwal->pengirim_bukti;

                return [
                    'label' => $jadwal->tanggal_jadwal->translatedFormat('d M'),
                    'pengirim' => $pengirim,
                    'total' => $totalRemaja,
                    'persen' => $totalRemaja > 0
                        ? round(min(100, $pengirim / $totalRemaja * 100), 1)
                        : 0,
                ];
            });

        // Jadwal mendatang.
        $jadwals = JadwalTtd::where('is_active', 1)
            ->whereDate('tanggal_jadwal', '>=', today())
            ->orderBy('tanggal_jadwal', 'asc')
            ->orderBy('jam_jadwal', 'asc')
            ->take(5)
            ->get();

        // Video terbaru dari seluruh remaja.
        $videos = BuktiVideo::with([
            'user',
            'konsumsi.jadwal',
        ])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalRemaja',
            'totalJadwal',
            'totalKonsumsi',
            'menungguVerifikasi',
            'videoTerverifikasi',
            'perluUnggahUlang',
            'jadwals',
            'videos',
            'pesertaPerBulan',
            'statusBukti',
            'totalBukti',
            'donutGradient',
            'partisipasiJadwal'
        ));
    }

    /**
     * Dashboard untuk remaja.
     */
    public function remaja()
    {
        $userId = Auth::id();

        // Statistik bukti milik remaja yang login.
        $menungguVerifikasi = BuktiVideo::where('user_id', $userId)
            ->where('status_verifikasi', 'menunggu_verifikasi')
            ->count();

        $videoTerverifikasi = BuktiVideo::where('user_id', $userId)
            ->where('status_verifikasi', 'terverifikasi')
            ->count();

        $perluUnggahUlang = BuktiVideo::where('user_id', $userId)
            ->where('status_verifikasi', 'perlu_unggahan_ulang')
            ->count();

        // Jadwal terdekat yang jendelanya belum ditutup. Jika jadwal hari
        // ini sudah lewat, misi diarahkan ke jadwal berikutnya, sedangkan
        // jadwal yang terlewat tetap terlihat di kalender.
        $jadwalTerdekat = JadwalTtd::where('is_active', 1)
            ->whereDate('tanggal_jadwal', '>=', today())
            ->orderBy('tanggal_jadwal', 'asc')
            ->orderBy('jam_jadwal', 'asc')
            ->get()
            ->first(fn (JadwalTtd $jadwal) => JendelaPengumpulan::selesai($jadwal)->greaterThanOrEqualTo(now()));

        $misi = null;

        if ($jadwalTerdekat) {
            $buktiTerdekat = BuktiVideo::where('user_id', $userId)
                ->whereHas('konsumsi', fn ($query) => $query->where('jadwal_ttd_id', $jadwalTerdekat->id))
                ->latest()
                ->first();

            $misi = SiklusDosis::untuk($jadwalTerdekat, $buktiTerdekat);
        }

        // Kalender 12 minggu terakhir (termasuk jadwal hari ini).
        $kalenderJadwals = JadwalTtd::where('is_active', 1)
            ->whereDate('tanggal_jadwal', '<=', today())
            ->orderByDesc('tanggal_jadwal')
            ->orderByDesc('jam_jadwal')
            ->take(12)
            ->get()
            ->sortBy(fn (JadwalTtd $jadwal) => $jadwal->tanggal_jadwal->format('Y-m-d').' '.$jadwal->jam_jadwal)
            ->values();

        $buktiKalender = BuktiVideo::query()
            ->where('user_id', $userId)
            ->with('konsumsi')
            ->whereHas('konsumsi', function ($query) use ($kalenderJadwals) {
                $query->whereIn('jadwal_ttd_id', $kalenderJadwals->pluck('id'));
            })
            ->latest()
            ->get()
            ->keyBy(fn (BuktiVideo $bukti) => $bukti->konsumsi?->jadwal_ttd_id);

        $siklusKalender = $kalenderJadwals->map(
            fn (JadwalTtd $jadwal) => SiklusDosis::untuk($jadwal, $buktiKalender->get($jadwal->id))
        );

        $streak = SiklusDosis::hitungStreak($siklusKalender);

        // Riwayat video milik remaja.
        $videos = BuktiVideo::with([
            'konsumsi.jadwal',
            'verifikasi',
        ])
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        return view('remaja.dashboard', compact(
            'menungguVerifikasi',
            'videoTerverifikasi',
            'perluUnggahUlang',
            'misi',
            'siklusKalender',
            'streak',
            'videos'
        ));
    }
}
