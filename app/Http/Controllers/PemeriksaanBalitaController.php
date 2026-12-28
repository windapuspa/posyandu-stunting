<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\SesiPertemuan;
use App\Models\PemeriksaanBalita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class PemeriksaanBalitaController extends Controller
{
    public function index()
    {
        $pemeriksaans = PemeriksaanBalita::with([
            'balita', 'sesi', 'kader'
        ])->latest('tanggal_pemeriksaan')->paginate(10);

        return view('pemeriksaan-balita.index', compact('pemeriksaans'));
    }

    public function create()
    {
        $balitas = Balita::orderBy('nama')->get();

        $sesis = SesiPertemuan::whereIn(
            'jenis_pemeriksaan',
            ['balita', 'keduanya']
        )->orderByDesc('tanggal_pertemuan')->get();

        return view('pemeriksaan-balita.create', compact('balitas', 'sesis'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'balita_id' => 'required|exists:balita,id',
            'sesi_pertemuan_id' => 'required|exists:sesi_pertemuan,id',
            'tanggal_pemeriksaan' => 'required|date',
            'berat_badan' => 'required|numeric|min:0.5|max:100',
            'tinggi_badan' => 'required|numeric|min:30|max:200',
            'lingkar_lengan' => 'required|numeric|min:5|max:50',
            'lingkar_kepala' => 'required|numeric|min:20|max:70',
            'cara_pengukuran' => 'required|in:berdiri,terlentang',
            'catatan' => 'nullable|string',
        ]);

        $balita = Balita::findOrFail($data['balita_id']);

        $hasil = $this->hitungZScore($balita, $data);

        if (!isset($hasil['z_lhfa']) || !is_numeric($hasil['z_lhfa'])) {
            throw ValidationException::withMessages([
                'tinggi_badan' => 'Z-score tidak berhasil dihitung. Periksa umur dan tinggi badan balita.'
            ]);
        }

        if (!empty($hasil['errors'])) {
            throw ValidationException::withMessages([
                'tinggi_badan' => implode(', ', $hasil['errors'])
            ]);
        }

        if (($hasil['flag_lhfa'] ?? 0) == 1) {
            throw ValidationException::withMessages([
                'tinggi_badan' => 'Hasil pengukuran berada di luar batas kewajaran dan perlu diperiksa kembali.'
            ]);
        }

        $z = (float) $hasil['z_lhfa'];

        $status = match (true) {
            $z < -3 => 'Stunting Berat',
            $z < -2 => 'Stunting Sedang',
            default => 'Normal',
        };

        $data['kader_id'] = Auth::id();
        $data['z_score_tb_u'] = round($z, 2);
        $data['status_stunting'] = $status;

        PemeriksaanBalita::create($data);

        return redirect()->route('pemeriksaan-balita.index')
            ->with('success', 'Pemeriksaan berhasil disimpan. Z-score TB/U: ' . round($z, 2) . ' (' . $status . ').');
    }

    private function hitungZScore(Balita $balita, array $data): array
    {
        if (Carbon::parse($balita->tanggal_lahir)
            ->greaterThan(Carbon::parse($data['tanggal_pemeriksaan']))) {
            throw ValidationException::withMessages([
                'tanggal_pemeriksaan' => 'Tanggal pemeriksaan tidak boleh sebelum tanggal lahir.'
            ]);
        }

        $input = [
            'mode' => 'day',
            'sex' => $balita->jenis_kelamin === 'L' ? 'male' : 'female',
            'dob' => Carbon::parse($balita->tanggal_lahir)->format('Y-m-d'),
            'measured' => $data['tanggal_pemeriksaan'],
            'height_cm' => (float) $data['tinggi_badan'],
            'measure' => $data['cara_pengukuran'] === 'terlentang' ? 'L' : 'H',
        ];

        $script = base_path('scripts/hitung-zscore.cjs');

        if (!file_exists($script) || !function_exists('proc_open')) {
            throw ValidationException::withMessages([
                'tinggi_badan' => 'File penghitung Z-score atau fungsi proc_open tidak tersedia.'
            ]);
        }

        $descriptors = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $process = proc_open(
            ['node', $script],
            $descriptors,
            $pipes,
            base_path()
        );

        if (!is_resource($process)) {
            throw ValidationException::withMessages([
                'tinggi_badan' => 'Proses perhitungan Z-score gagal dijalankan.'
            ]);
        }

        fwrite($pipes[0], json_encode($input, JSON_THROW_ON_ERROR));
        fclose($pipes[0]);

        $output = stream_get_contents($pipes[1]);
        fclose($pipes[1]);

        $error = stream_get_contents($pipes[2]);
        fclose($pipes[2]);

        $exitCode = proc_close($process);

        $hasil = json_decode($output, true);

        if ($exitCode !== 0 || !is_array($hasil) || isset($hasil['error'])) {
            throw ValidationException::withMessages([
                'tinggi_badan' => 'Perhitungan Z-score gagal: ' . ($hasil['error'] ?? $error)
            ]);
        }

        if (($hasil['age_days'] ?? 0) > 1826) {
            throw ValidationException::withMessages([
                'balita_id' => 'Standar WHO ini digunakan untuk anak sampai usia 60 bulan.'
            ]);
        }

        return $hasil;
    }
}