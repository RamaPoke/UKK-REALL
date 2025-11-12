<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\Item;
use App\Models\TemporaryItem;
use App\Models\Lokasi;
use App\Models\ListLokasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use PhpParser\Node\NullableType;

class PengaduanController extends Controller
{
    public function index()
    {
        try {
            // Debug: log jika ada session flash messages
            if (session()->has('success') || session()->has('info') || session()->has('error')) {
                Log::info('Index called with flash messages:', [
                    'user_id' => Auth::id(),
                    'success' => session('success'),
                    'info' => session('info'),
                    'error' => session('error')
                ]);
            }

            // ✅ Gunakan paginate() alih-alih get() untuk mendukung hasPages()
            // ✅ Gunakan withTrashed() agar pengguna tetap bisa melihat riwayat pengaduan yang sudah dihapus oleh admin
            $pengaduans = Pengaduan::withTrashed()
                ->where('id_user', Auth::id())
                ->orderBy('created_at', 'desc') // Urutkan dari yang terbaru berdasarkan created_at
                ->paginate(10); // 10 items per halaman

            return view('pengguna.pengaduan.index', compact('pengaduans'));
        } catch (\Exception $e) {
            Log::error('Error in pengaduan index:', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);

            // Return with empty paginated collection
            $pengaduans = Pengaduan::where('id_user', -1)->paginate(10); // Empty result
            return view('pengguna.pengaduan.index', compact('pengaduans'))
                ->with('error', 'Terjadi kesalahan saat memuat data pengaduan.');
        }
    }

    public function create()
    {
        try {
            $items = Item::with('listLokasi')->get();
            $lokasi = Lokasi::with('listLokasi')->get(); // Load dengan sub lokasi

            // Debug data untuk memeriksa
            Log::info('Form create data:', [
                'items_count' => $items->count(),
                'lokasi_count' => $lokasi->count(),
                'first_lokasi' => $lokasi->first() ? [
                    'id_lokasi' => $lokasi->first()->id_lokasi,
                    'nama_lokasi' => $lokasi->first()->nama_lokasi
                ] : null,
                'sample_item' => $items->first() ? [
                    'id_item' => $items->first()->id_item,
                    'nama_item' => $items->first()->nama_item,
                    'id_list' => $items->first()->id_list,
                    'lokasi_from_relation' => $items->first()->listLokasi->id_lokasi ?? null
                ] : null
            ]);

            // Pastikan data tidak null
            if (!$items) $items = collect([]);
            if (!$lokasi) $lokasi = collect([]);

            return view('pengguna.pengaduan.create', compact('items', 'lokasi'));
        } catch (\Exception $e) {
            return redirect()->route('pengguna.pengaduan.index')
                ->withErrors(['error' => 'Terjadi kesalahan saat memuat form: ' . $e->getMessage()]);
        }
    }

    public function store(Request $request)
    {
        Log::info('Pengaduan store method called:', [
            'user_id' => Auth::id(),
            'item_option' => $request->item_option,
            'item_id' => $request->item_id,
            'item_id_type' => gettype($request->item_id),
            'all_request_data' => $request->except(['foto', '_token'])
        ]);

        try {
            // 🔹 VALIDASI BERDASARKAN 2 ALUR UTAMA
            $baseRules = [
                'nama_pengaduan' => 'required|string|max:255',
                'deskripsi' => 'required|string',
                'item_option' => 'required|in:existing,new',
                'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ];

            if ($request->item_option == 'existing') {
                // 🔹 ALUR 1: Item yang sudah ada di database
                $rules = array_merge($baseRules, [
                    'item_id' => 'required|string|not_in:new_item', // Harus ID item yang valid, bukan 'new_item'
                    'lokasi_id' => 'required|exists:lokasi,id_lokasi'
                ]);
            } else {
                // 🔹 ALUR 2: Barang baru (belum ada di database)  
                $rules = array_merge($baseRules, [
                    // Tidak perlu validasi item_id untuk barang baru
                    'nama_barang_baru' => 'required|string|max:255',
                    'sub_lokasi_id' => 'required|exists:list_lokasi,id_list',
                ]);
            }

            $request->validate($rules, [
                'item_id.required' => 'Silakan pilih item dari dropdown.',
                'item_id.not_in' => 'Pilih item yang valid dari dropdown.',
                'nama_barang_baru.required' => 'Nama barang baru harus diisi.',
                'sub_lokasi_id.required' => 'Sub lokasi harus dipilih.',
                'sub_lokasi_id.exists' => 'Sub lokasi yang dipilih tidak valid.',
                'lokasi_id.required' => 'Lokasi harus dipilih untuk item yang sudah ada.',
                'lokasi_id.exists' => 'Lokasi yang dipilih tidak valid.'
            ]);

            // 🔹 PROSES BERDASARKAN PILIHAN item_option
            if ($request->item_option == 'existing') {
                // ALUR 1: Item lama → langsung ke pengaduan
                return $this->handleExistingItem($request);
            } else {
                // ALUR 2: Item baru → ke temporary_item + pengaduan (id_item=NULL)
                return $this->handleNewItem($request);
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('Validation failed for pengaduan:', [
                'user_id' => Auth::id(),
                'errors' => $e->errors()
            ]);

            return redirect()->back()
                ->withInput()
                ->withErrors($e->errors());
        } catch (\Exception $e) {
            Log::error('Error in pengaduan store:', [
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
                'user_id' => Auth::id(),
                'request_data' => $request->except(['foto', 'password']) // Exclude sensitive data
            ]);

            // Untuk error umum, redirect ke index dengan pesan error
            return redirect()
                ->route('pengguna.pengaduan.index')
                ->with('error', 'Terjadi kesalahan saat mengirim pengaduan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        // ✅ Gunakan withTrashed() agar pengguna bisa melihat detail pengaduan yang sudah dihapus
        $pengaduan = Pengaduan::withTrashed()
            ->where('id_pengaduan', $id)
            ->firstOrFail();

        if ($pengaduan->id_user !== Auth::id()) {
            abort(403);
        }

        return view('pengguna.pengaduan.show', compact('pengaduan'));
    }

    /**
     * 🔹 ALUR 1: Handle pengaduan untuk item yang sudah ada di database
     * Data langsung masuk ke tabel pengaduan dengan id_item yang valid
     */
    private function handleExistingItem(Request $request)
    {
        $item = Item::find($request->item_id);
        $subLokasi = ListLokasi::with('lokasi')->find($request->sub_lokasi_id);

        $data = [
            'nama_pengaduan' => $request->nama_pengaduan,
            'id_item' => $request->item_id, // 🔹 ID ITEM VALID (LANGSUNG TERHUBUNG)
            'id_sub_lokasi' => $request->sub_lokasi_id,
            'lokasi' => $subLokasi ? ($subLokasi->lokasi->nama_lokasi . ' - ' . $subLokasi->nama_lokasi) : '-',
            'deskripsi' => $request->deskripsi,
            'id_user' => Auth::id(),
            'status' => 'Diajukan', // 🔹 BISA LANGSUNG DIPROSES
            'tgl_pengaduan' => now()->format('Y-m-d')
        ];

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('pengaduan-photos', 'public');
        }

        $pengaduanRecord = Pengaduan::create($data);

        // 🔔 Kirim notifikasi ke semua petugas
        \App\Services\NotificationService::notifyPetugasNewPengaduan(
            $request->nama_pengaduan,
            Auth::user()->name,
            $pengaduanRecord->id_pengaduan
        );

        Log::info('🔹 ALUR 1 - Pengaduan item lama:', [
            'user_id' => Auth::id(),
            'item_id' => $request->item_id,
            'item_name' => $item->nama_item ?? 'unknown',
            'pengaduan_id' => $pengaduanRecord->id_pengaduan ?? 'unknown',
            'status' => 'Bisa langsung diproses'
        ]);

        return redirect()
            ->route('pengguna.pengaduan.index')
            ->with('success', 'Pengaduan berhasil dikirim dan bisa langsung diproses oleh petugas!');
    }

    /**
     * 🔹 ALUR 2: Handle pengaduan untuk barang baru (belum ada di database)
     * Data masuk ke temporary_item + pengaduan dengan id_item = NULL
     * PETUGAS bisa langsung proses, ADMIN validasi barang secara terpisah
     */
    private function handleNewItem(Request $request)
    {
        Log::info('🔹 STARTING handleNewItem method:', [
            'user_id' => Auth::id(),
            'request_data' => $request->except(['foto', '_token'])
        ]);

        // 🔹 LANGKAH 1: Simpan barang baru ke temporary_item
        // id_item NULL = menunggu validasi admin untuk masuk ke daftar item resmi
        $tempData = [
            'nama_barang_baru' => $request->nama_barang_baru,
            'id_list' => $request->sub_lokasi_id,
            'deskripsi' => $request->deskripsi,
            'user_id' => Auth::id(),
            'id_item' => null // 🔹 BELUM ADA ID ITEM RESMI (menunggu validasi admin)
        ];

        Log::info('🔹 Temporary item data prepared:', ['data' => $tempData]);

        if ($request->hasFile('foto')) {
            $tempData['foto'] = $request->file('foto')->store('temporary-items', 'public');
            Log::info('🔹 Foto uploaded:', ['foto_path' => $tempData['foto']]);
        }

        try {
            $temporaryItem = TemporaryItem::create($tempData);

            // Load relasi user untuk notifikasi
            $temporaryItem->load('user');

            Log::info('✅ TemporaryItem CREATED successfully:', [
                'id_temporary' => $temporaryItem->id_temporary,
                'nama_barang_baru' => $temporaryItem->nama_barang_baru,
                'id_item' => $temporaryItem->id_item
            ]);
        } catch (\Exception $e) {
            Log::error('❌ Failed to create TemporaryItem:', [
                'error' => $e->getMessage(),
                'tempData' => $tempData
            ]);
            throw $e;
        }

        // 🔹 LANGKAH 2: Buat pengaduan dengan status 'Diajukan'
        // Petugas bisa LANGSUNG kelola pengaduan ini, tidak perlu tunggu validasi barang
        // Barang baru akan divalidasi admin secara TERPISAH untuk masuk ke master data
         $subLokasi = ListLokasi::with('lokasi')->find($request->sub_lokasi_id);

        $pengaduanData = [
            'nama_pengaduan' => $request->nama_pengaduan,
            'id_item' => null, // 🔹 NULL = Barang belum terdaftar resmi (temporary)
            'id_temporary' => $temporaryItem->id_temporary, // 🔹 Link ke temporary item
            'id_sub_lokasi' => $request->sub_lokasi_id, // 🔹 Sub lokasi yang dipilih user
            'lokasi' => $subLokasi ? ($subLokasi->lokasi->nama_lokasi . ' - ' . $subLokasi->nama_lokasi) : '-',
            // is_temporary DIHAPUS - gunakan id_temporary untuk cek (NOT NULL = temporary)
            'deskripsi' => $request->deskripsi,
            'id_user' => Auth::id(),
            'status' => 'Diajukan', // 🔹 PETUGAS BISA LANGSUNG KELOLA
            'tgl_pengaduan' => now()->format('Y-m-d')
        ];

        Log::info('🔹 Pengaduan data prepared:', ['data' => $pengaduanData]);

        try {
            $pengaduanRecord = Pengaduan::create($pengaduanData);

            Log::info('✅ Pengaduan CREATED successfully:', [
                'id_pengaduan' => $pengaduanRecord->id_pengaduan,
                'nama_pengaduan' => $pengaduanRecord->nama_pengaduan,
                'id_item' => $pengaduanRecord->id_item,
                'id_temporary' => $pengaduanRecord->id_temporary,
                'status' => $pengaduanRecord->status
            ]);

            // � Kirim notifikasi ke semua petugas
            \App\Services\NotificationService::notifyPetugasNewPengaduan(
                $request->nama_pengaduan,
                Auth::user()->name,
                $pengaduanRecord->id_pengaduan
            );

            // �🔹 NOTIFIKASI ADMIN: Ada barang baru yang perlu divalidasi
            $this->notifyAdminNewItem($temporaryItem);
        } catch (\Exception $e) {
            Log::error('❌ Failed to create Pengaduan:', [
                'error' => $e->getMessage(),
                'pengaduanData' => $pengaduanData
            ]);
            throw $e;
        }

        Log::info('🔹 ALUR 2 - Pengaduan barang baru:', [
            'user_id' => Auth::id(),
            'temporary_item_id' => $temporaryItem->id_temporary,
            'item_name' => $request->nama_barang_baru,
            'pengaduan_id' => $pengaduanRecord->id_pengaduan ?? 'unknown',
            'status' => 'Pengaduan bisa langsung dikelola petugas, barang menunggu validasi admin'
        ]);

        return redirect()
            ->route('pengguna.pengaduan.index')
            ->with('success', 'Pengaduan berhasil dikirim! Petugas akan segera menangani pengaduan Anda. Barang baru sedang dalam proses validasi admin.');
    }

    /**
     * Kirim notifikasi ke semua admin tentang barang baru yang perlu divalidasi
     */
    private function notifyAdminNewItem($temporaryItem)
    {
        try {
            // Ambil semua user dengan role admin
            $admins = \App\Models\User::where('role', 'admin')->get();

            foreach ($admins as $admin) {
                \App\Models\Notification::create([
                    'user_id' => $admin->id,
                    'title' => 'Barang Baru Perlu Validasi',
                    'message' => "Barang baru '{$temporaryItem->nama_barang_baru}' dari {$temporaryItem->user->name} memerlukan validasi Anda.",
                    'type' => 'validasi_barang',
                    'related_id' => $temporaryItem->id_temporary,
                    'is_read' => false
                ]);
            }

            Log::info('🔔 Notifikasi admin dikirim untuk barang baru:', [
                'temp_item_id' => $temporaryItem->id_temporary,
                'nama_barang' => $temporaryItem->nama_barang_baru,
                'admin_count' => $admins->count()
            ]);
        } catch (\Exception $e) {
            Log::error('❌ Gagal kirim notifikasi admin:', [
                'error' => $e->getMessage()
            ]);
            // Tidak throw error, notifikasi gagal tidak harus mengganggu flow utama
        }
    }

    /**
     * AJAX: Get items by sub lokasi
     */
    public function getItemsBySubLokasi($id_list)
    {
        try {
            $items = \App\Models\Item::where('id_list', $id_list)
                ->select('id_item', 'nama_item', 'deskripsi')
                ->orderBy('nama_item', 'asc')
                ->get();

            return response()->json([
                'success' => true,
                'items' => $items,
                'count' => $items->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data barang: ' . $e->getMessage()
            ], 500);
        }
    }
}
