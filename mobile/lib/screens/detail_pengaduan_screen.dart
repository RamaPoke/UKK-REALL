// ignore_for_file: deprecated_member_use

import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:mobile/models/models.dart';
import 'package:mobile/providers/providers.dart';
import 'package:mobile/services/services.dart';
import 'package:mobile/widgets/widgets.dart';
import 'package:intl/intl.dart';

class DetailPengaduanScreen extends StatefulWidget {
  final int pengaduanId;

  const DetailPengaduanScreen({super.key, required this.pengaduanId});

  @override
  State<DetailPengaduanScreen> createState() => _DetailPengaduanScreenState();
}

class _DetailPengaduanScreenState extends State<DetailPengaduanScreen> {
  Pengaduan? _pengaduan;
  bool _isLoading = true;
  String? _errorMessage;

  @override
  void initState() {
    super.initState();
    _loadDetail();
  }

  Future<void> _loadDetail() async {
    setState(() {
      _isLoading = true;
      _errorMessage = null;
    });

    try {
      final pengaduanService = PengaduanService();
      _pengaduan = await pengaduanService.getPengaduan(widget.pengaduanId);
    } catch (e) {
      _errorMessage = 'Gagal memuat detail: $e';
    } finally {
      setState(() => _isLoading = false);
    }
  }

  Future<void> _deletePengaduan() async {
    if (_pengaduan == null) return;

    // Show confirmation
    final confirmed = await showDialog<bool>(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text('Hapus Pengaduan'),
        content: const Text('Apakah Anda yakin ingin menghapus pengaduan ini?'),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context, false),
            child: const Text('Batal'),
          ),
          ElevatedButton(
            onPressed: () => Navigator.pop(context, true),
            style: ElevatedButton.styleFrom(backgroundColor: Colors.red),
            child: const Text('Hapus'),
          ),
        ],
      ),
    );

    if (confirmed != true) return;

    if (!mounted) return;

    // Delete
    final pengaduanProvider = context.read<PengaduanProvider>();
    final success = await pengaduanProvider.deletePengaduan(
      _pengaduan!.idPengaduan,
    );

    if (!mounted) return;

    if (success) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Pengaduan berhasil dihapus'),
          backgroundColor: Colors.green,
        ),
      );
      Navigator.pop(context, true);
    } else {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text(
            pengaduanProvider.errorMessage ?? 'Gagal hapus pengaduan',
          ),
          backgroundColor: Colors.red,
        ),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    final authProvider = context.watch<AuthProvider>();
    final isPetugas = authProvider.isPetugas || authProvider.isAdmin;

    return Scaffold(
      appBar: AppBar(
        title: const Text('Detail Pengaduan'),
        elevation: 0,
        backgroundColor: Colors.transparent,
        flexibleSpace: Container(
          decoration: BoxDecoration(
            gradient: LinearGradient(
              begin: Alignment.topLeft,
              end: Alignment.bottomRight,
              colors: [
                Theme.of(context).primaryColor,
                Theme.of(context).primaryColor.withOpacity(0.8),
              ],
            ),
          ),
        ),
        leading: IconButton(
          icon: Container(
            padding: const EdgeInsets.all(8),
            decoration: BoxDecoration(
              color: Colors.black.withOpacity(0.2),
              shape: BoxShape.circle,
            ),
            child: const Icon(Icons.arrow_back, color: Colors.white, size: 20),
          ),
          onPressed: () => Navigator.of(context).pop(),
        ),
        actions: [
          if (_pengaduan != null && authProvider.isPengguna)
            PopupMenuButton<String>(
              icon: Container(
                padding: const EdgeInsets.all(8),
                decoration: BoxDecoration(
                  color: Colors.black.withOpacity(0.2),
                  shape: BoxShape.circle,
                ),
                child: const Icon(
                  Icons.more_vert,
                  color: Colors.white,
                  size: 20,
                ),
              ),
              onSelected: (value) {
                if (value == 'delete') {
                  _deletePengaduan();
                }
              },
              itemBuilder: (context) => [
                const PopupMenuItem(
                  value: 'delete',
                  child: Row(
                    children: [
                      Icon(Icons.delete, color: Colors.red),
                      SizedBox(width: 8),
                      Text('Hapus'),
                    ],
                  ),
                ),
              ],
            ),
        ],
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : _errorMessage != null
          ? Center(
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  const Icon(Icons.error_outline, size: 64, color: Colors.red),
                  const SizedBox(height: 16),
                  Text(_errorMessage!),
                  const SizedBox(height: 16),
                  ElevatedButton(
                    onPressed: _loadDetail,
                    child: const Text('Coba Lagi'),
                  ),
                ],
              ),
            )
          : _pengaduan == null
          ? const Center(child: Text('Data tidak ditemukan'))
          : RefreshIndicator(
              onRefresh: _loadDetail,
              child: ListView(
                padding: const EdgeInsets.all(16),
                children: [
                  // Status
                  Row(
                    children: [
                      const Text(
                        'Status:',
                        style: TextStyle(
                          fontSize: 16,
                          fontWeight: FontWeight.bold,
                        ),
                      ),
                      const SizedBox(width: 12),
                      StatusChip(status: _pengaduan!.status),
                    ],
                  ),
                  const SizedBox(height: 24),

                  // Nama Pengaduan
                  _buildInfoCard(
                    title: 'Nama Pengaduan',
                    content: _pengaduan!.namaPengaduan,
                    icon: Icons.title,
                  ),
                  const SizedBox(height: 12),

                  // Deskripsi
                  _buildInfoCard(
                    title: 'Deskripsi',
                    content: _pengaduan!.deskripsi,
                    icon: Icons.description,
                  ),
                  const SizedBox(height: 12),

                  // Deskripsi Masalah
                  if (_pengaduan!.deskripsiMasalah != null)
                    _buildInfoCard(
                      title: 'Deskripsi Masalah',
                      content: _pengaduan!.deskripsiMasalah!,
                      icon: Icons.warning,
                    ),
                  if (_pengaduan!.deskripsiMasalah != null)
                    const SizedBox(height: 12),

                  // Lokasi
                  if (_pengaduan!.lokasi != null ||
                      _pengaduan!.lokasiDetail != null)
                    _buildInfoCard(
                      title: 'Lokasi',
                      content:
                          _pengaduan!.lokasiDetail?.namaLokasi ??
                          _pengaduan!.lokasi ??
                          '-',
                      icon: Icons.location_on,
                    ),
                  if (_pengaduan!.lokasi != null ||
                      _pengaduan!.lokasiDetail != null)
                    const SizedBox(height: 12),

                  // Sub Lokasi
                  if (_pengaduan!.subLokasiDetail != null)
                    _buildInfoCard(
                      title: 'Sub Lokasi',
                      content: _pengaduan!.subLokasiDetail!.namaLokasi,
                      icon: Icons.place,
                    ),
                  if (_pengaduan!.subLokasiDetail != null)
                    const SizedBox(height: 12),

                  // Item
                  if (_pengaduan!.itemDetail != null)
                    _buildInfoCard(
                      title: 'Item',
                      content:
                          '${_pengaduan!.itemDetail!.namaItem} (${_pengaduan!.itemDetail!.kondisi})',
                      icon: Icons.inventory,
                    ),
                  if (_pengaduan!.itemDetail != null)
                    const SizedBox(height: 12),

                  // Foto
                  if (_pengaduan!.foto != null)
                    Card(
                      child: Padding(
                        padding: const EdgeInsets.all(16),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            const Text(
                              'Foto',
                              style: TextStyle(
                                fontSize: 16,
                                fontWeight: FontWeight.bold,
                              ),
                            ),
                            const SizedBox(height: 12),
                            ClipRRect(
                              borderRadius: BorderRadius.circular(12),
                              child: Builder(
                                builder: (context) {
                                  final fotoUrl =
                                      _pengaduan!.fotoUrl ??
                                      _pengaduan!.foto ??
                                      '';
                                  print(
                                    '🖼️ Trying to load image from: $fotoUrl',
                                  );
                                  print('📸 foto field: ${_pengaduan!.foto}');

                                  return Image.network(
                                    fotoUrl,
                                    width: double.infinity,
                                    fit: BoxFit.cover,
                                    loadingBuilder: (context, child, progress) {
                                      if (progress == null) return child;
                                      return const Center(
                                        child: CircularProgressIndicator(),
                                      );
                                    },
                                    errorBuilder: (context, error, stack) {
                                      print('❌ Image load error: $error');
                                      return Container(
                                        height: 200,
                                        color: Colors.grey[200],
                                        child: Column(
                                          mainAxisAlignment:
                                              MainAxisAlignment.center,
                                          children: [
                                            const Icon(
                                              Icons.broken_image,
                                              size: 64,
                                            ),
                                            const SizedBox(height: 8),
                                            Text(
                                              'Gagal memuat foto',
                                              style: TextStyle(
                                                color: Colors.grey[600],
                                              ),
                                            ),
                                            Text(
                                              fotoUrl,
                                              style: TextStyle(
                                                color: Colors.grey[400],
                                                fontSize: 10,
                                              ),
                                              textAlign: TextAlign.center,
                                            ),
                                          ],
                                        ),
                                      );
                                    },
                                  );
                                },
                              ),
                            ),
                          ],
                        ),
                      ),
                    ),
                  if (_pengaduan!.foto != null) const SizedBox(height: 12),

                  // Tanggal
                  _buildInfoCard(
                    title: 'Tanggal Pengaduan',
                    content: DateFormat(
                      'dd MMMM yyyy, HH:mm',
                    ).format(_pengaduan!.tglPengaduan),
                    icon: Icons.calendar_today,
                  ),
                  const SizedBox(height: 12),

                  // Diajukan oleh
                  if (_pengaduan!.user != null)
                    _buildInfoCard(
                      title: 'Diajukan Oleh',
                      content: _pengaduan!.user!.name,
                      icon: Icons.person,
                    ),
                  if (_pengaduan!.user != null) const SizedBox(height: 12),

                  // Petugas & Saran
                  if (_pengaduan!.petugas != null) ...[
                    _buildInfoCard(
                      title: 'Ditangani Oleh',
                      content: _pengaduan!.petugas!.name,
                      icon: Icons.support_agent,
                    ),
                    const SizedBox(height: 12),
                  ],

                  if (_pengaduan!.saranPetugas != null) ...[
                    _buildInfoCard(
                      title: 'Saran Petugas',
                      content: _pengaduan!.saranPetugas!,
                      icon: Icons.comment,
                    ),
                    const SizedBox(height: 12),
                  ],

                  // Update Status (for Petugas/Admin)
                  if (isPetugas) ...[
                    const SizedBox(height: 24),
                    const Text(
                      'Update Status',
                      style: TextStyle(
                        fontSize: 16,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                    const SizedBox(height: 12),
                    // Status tidak bisa diupdate oleh user, hanya oleh admin/petugas
                    Card(
                      child: ListTile(
                        leading: Icon(Icons.info),
                        title: Text(
                          'Status pengaduan hanya bisa diubah oleh petugas',
                        ),
                        dense: true,
                      ),
                    ),
                  ],
                ],
              ),
            ),
    );
  }

  Widget _buildInfoCard({
    required String title,
    required String content,
    required IconData icon,
  }) {
    return Card(
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Row(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Icon(icon, color: Colors.grey[600]),
            const SizedBox(width: 12),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    title,
                    style: TextStyle(fontSize: 12, color: Colors.grey[600]),
                  ),
                  const SizedBox(height: 4),
                  Text(content, style: const TextStyle(fontSize: 16)),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}
