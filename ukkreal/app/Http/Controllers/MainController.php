<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Pengaduan;

class MainController extends Controller
{
    /**
     * Show the application dashboard based on user role.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function dashboard()
    {
        $user = Auth::user();

        // Redirect ke dashboard sesuai role
        switch ($user->role) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'petugas':
                return redirect()->route('petugas.dashboard');
            case 'pengguna':
                return redirect()->route('pengguna.dashboard');
            default:
                Auth::logout();
                return redirect()->route('login')->with('error', 'Role tidak dikenali!');
        }
    }

    /**
     * Dashboard untuk Admin
     *
     * @return \Illuminate\View\View
     */
    public function adminDashboard()
    {
        // Statistik untuk Admin (sesuai dengan variable di view)
        $data = [
            'totalUser' => User::count(),
            'totalPengguna' => User::where('role', 'pengguna')->count(),
            'totalPetugas' => User::where('role', 'petugas')->count(),
            'totalPengaduan' => Pengaduan::count(),
            'pengaduanBaru' => Pengaduan::where('status', 'Diajukan')->count(), // Status dari pengguna
            'pengaduanProses' => Pengaduan::where('status', 'diproses')->count(),
            'pengaduanSelesai' => Pengaduan::where('status', 'selesai')->count()
        ];

        return view('admin.dashboard', $data);
    }

    /**
     * Dashboard untuk Petugas
     *
     * @return \Illuminate\View\View
     */
    public function petugasDashboard()
    {
        $petugas = Auth::user()->petugas;

        if (!$petugas) {
            return redirect()->route('login')->with('error', 'Data petugas tidak ditemukan');
        }

        // Statistik untuk Petugas
        $data = [
            'pengaduanBelumDitangani' => Pengaduan::where('status', 'disetujui')
                ->whereNull('id_petugas')
                ->count(),

            'pengaduanMenungguApproval' => Pengaduan::where('status', 'Diajukan')->count(), // Yang masih menunggu admin approve

            'pengaduanSedangDitangani' => Pengaduan::where('id_petugas', $petugas->id_petugas)
                ->where('status', 'diproses')
                ->count(),

            'pengaduanSelesaiDitangani' => Pengaduan::where('id_petugas', $petugas->id_petugas)
                ->where('status', 'selesai')
                ->count(),

            'totalDitangani' => Pengaduan::where('id_petugas', $petugas->id_petugas)->count()
        ];

        return view('petugas.dashboard', $data);
    }

    /**
     * Dashboard untuk Pengguna
     *
     * @return \Illuminate\View\View
     */
    public function penggunaDashboard()
    {
        // Statistik untuk Pengguna (sesuai dengan variable di view)
        $data = [
            'totalPengaduan' => Pengaduan::where('id_user', Auth::id())->count(),
            'pengaduanMenunggu' => Pengaduan::where('id_user', Auth::id())
                ->whereIn('status', ['Diajukan', 'Menunggu Validasi Admin']) // Termasuk yang menunggu admin
                ->count(),
            'pengaduanProses' => Pengaduan::where('id_user', Auth::id())
                ->whereIn('status', ['Disetujui', 'Diproses']) // Sudah disetujui atau sedang diproses
                ->count(),
            'pengaduanSelesai' => Pengaduan::where('id_user', Auth::id())
                ->where('status', 'Selesai')
                ->count(),
            'pengaduanDitolak' => Pengaduan::where('id_user', Auth::id())
                ->where('status', 'Ditolak')
                ->count()
        ];

        // Ambil pengaduan terbaru untuk ditampilkan
        $pengaduanTerbaru = Pengaduan::where('id_user', Auth::id())
            ->with(['item'])
            ->latest('tgl_pengaduan')
            ->take(5)
            ->get();

        $data['pengaduanTerbaru'] = $pengaduanTerbaru;

        return view('pengguna.dashboard', $data);
    }
}
