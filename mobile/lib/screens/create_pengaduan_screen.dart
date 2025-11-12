// ignore_for_file: deprecated_member_use

import 'dart:io';
import 'dart:typed_data';
import 'package:flutter/foundation.dart' show kIsWeb;
import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:image_picker/image_picker.dart';
import '../providers/providers.dart';
import '../models/models.dart';
import '../services/services.dart';
import '../widgets/widgets.dart';

enum ItemOption { existing, newItem }

class CreatePengaduanScreen extends StatefulWidget {
  final VoidCallback? onSuccess;

  const CreatePengaduanScreen({super.key, this.onSuccess});

  @override
  State<CreatePengaduanScreen> createState() => _CreatePengaduanScreenState();
}

class _CreatePengaduanScreenState extends State<CreatePengaduanScreen> {
  final _formKey = GlobalKey<FormState>();
  final _namaPengaduanController = TextEditingController();
  final _deskripsiController = TextEditingController();
  final _namaBarangBaruController = TextEditingController();

  // Option: existing or new
  ItemOption _itemOption = ItemOption.existing;

  // Untuk existing item
  Lokasi? _selectedLokasi;
  ListLokasi? _selectedSubLokasi;
  Item? _selectedItem;

  // Untuk new item
  ListLokasi? _newItemSubLokasi;
  String? _kondisi;

  // Data lists
  List<Lokasi> _lokasiList = [];
  List<ListLokasi> _subLokasiList = [];
  List<Item> _itemList = [];
  final List<ListLokasi> _allSubLokasiList = [];

  XFile? _selectedImage;
  bool _isLoading = false;
  bool _isSubmitting = false;

  final MasterDataService _masterDataService = MasterDataService(ApiService());
  final TemporaryItemService _tempItemService = TemporaryItemService(
    ApiService(),
  );

  final List<String> _kondisiOptions = ['baik', 'rusak', 'maintenance'];

  @override
  void initState() {
    super.initState();
    _loadMasterData();
  }

  @override
  void dispose() {
    _namaPengaduanController.dispose();
    _deskripsiController.dispose();
    _namaBarangBaruController.dispose();
    super.dispose();
  }

  Future<void> _loadMasterData() async {
    setState(() => _isLoading = true);
    try {
      _lokasiList = await _masterDataService.getAllLokasi();

      // Load all sub lokasi for new item flow
      for (var lokasi in _lokasiList) {
        final subLokasi = await _masterDataService.getSubLokasi(
          lokasi.idLokasi,
        );
        _allSubLokasiList.addAll(subLokasi);
      }

      setState(() {});
    } catch (e) {
      if (mounted) {
        _showError('Gagal memuat data: $e');
      }
    } finally {
      setState(() => _isLoading = false);
    }
  }

  Future<void> _loadSubLokasi(int idLokasi) async {
    try {
      _subLokasiList = await _masterDataService.getSubLokasi(idLokasi);
      setState(() {
        _selectedSubLokasi = null;
        _selectedItem = null;
        _itemList = [];
      });
    } catch (e) {
      _showError('Gagal memuat sub lokasi: $e');
    }
  }

  Future<void> _loadItems(int idSubLokasi) async {
    try {
      _itemList = await _masterDataService.getItemsBySubLokasi(idSubLokasi);
      setState(() {
        _selectedItem = null;
      });
    } catch (e) {
      _showError('Gagal memuat item: $e');
    }
  }

  // Build image widget yang kompatibel dengan semua platform
  Widget _buildImagePreview(XFile image, {double? height, BoxFit? fit}) {
    if (kIsWeb) {
      // Untuk Web: gunakan Image.network atau FutureBuilder dengan readAsBytes
      return FutureBuilder<Uint8List>(
        future: image.readAsBytes(),
        builder: (context, snapshot) {
          if (snapshot.hasData) {
            return Image.memory(
              snapshot.data!,
              height: height,
              width: double.infinity,
              fit: fit ?? BoxFit.cover,
            );
          }
          return Container(
            height: height,
            color: Colors.grey[300],
            child: const Center(child: CircularProgressIndicator()),
          );
        },
      );
    } else {
      // Untuk Mobile/Desktop: gunakan Image.file
      return Image.file(
        File(image.path),
        height: height,
        width: double.infinity,
        fit: fit ?? BoxFit.cover,
      );
    }
  }

  Future<void> _pickImage(ImageSource source) async {
    try {
      final ImagePicker picker = ImagePicker();
      final XFile? image = await picker.pickImage(
        source: source,
        maxWidth: 1024,
        maxHeight: 1024,
        imageQuality: 85,
      );

      if (image != null) {
        setState(() {
          _selectedImage = image;
        });
      }
    } catch (e) {
      _showError('Gagal memilih gambar: $e');
    }
  }

  void _showImageSourceDialog() {
    showModalBottomSheet(
      context: context,
      builder: (context) => SafeArea(
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            ListTile(
              leading: const Icon(Icons.camera_alt),
              title: const Text('Kamera'),
              onTap: () {
                Navigator.pop(context);
                _pickImage(ImageSource.camera);
              },
            ),
            ListTile(
              leading: const Icon(Icons.photo_library),
              title: const Text('Galeri'),
              onTap: () {
                Navigator.pop(context);
                _pickImage(ImageSource.gallery);
              },
            ),
          ],
        ),
      ),
    );
  }

  Future<void> _submit() async {
    if (!_formKey.currentState!.validate()) return;

    // Validasi sesuai item option
    if (_itemOption == ItemOption.existing) {
      if (_selectedItem == null) {
        _showError('Pilih item yang akan diadukan');
        return;
      }
    } else {
      // New item
      if (_namaBarangBaruController.text.trim().isEmpty) {
        _showError('Masukkan nama barang baru');
        return;
      }
      if (_newItemSubLokasi == null) {
        _showError('Pilih lokasi barang');
        return;
      }
      if (_kondisi == null) {
        _showError('Pilih kondisi barang');
        return;
      }
    }

    setState(() => _isSubmitting = true);

    try {
      int? idItem;
      int? idTemporary;

      // Handle existing or new item
      if (_itemOption == ItemOption.existing) {
        // Existing item flow
        idItem = _selectedItem!.idItem;
      } else {
        // New item flow - create temporary item first
        final tempItem = await _tempItemService.createTemporaryItem(
          namaBarang: _namaBarangBaruController.text.trim(),
          idList: _newItemSubLokasi!.idList,
          kondisi: _kondisi!,
          foto: _selectedImage, // Pass XFile directly
        );
        idTemporary = tempItem.idTemporary;
      }

      if (!mounted) return;

      // Create pengaduan
      final pengaduanProvider = context.read<PengaduanProvider>();
      final success = await pengaduanProvider.createPengaduan(
        namaPengaduan: _namaPengaduanController.text.trim(),
        deskripsi: _deskripsiController.text.trim(),
        idItem: idItem,
        idTemporary: idTemporary,
        foto: _itemOption == ItemOption.existing
            ? _selectedImage
            : null, // Pass XFile directly
      );

      if (!mounted) return;

      if (success) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(
            content: Text('Pengaduan berhasil dibuat'),
            backgroundColor: Colors.green,
            duration: Duration(seconds: 2),
          ),
        );
        // Reset form agar siap untuk pengaduan baru
        _resetForm();
        // Panggil callback onSuccess untuk kembali ke tab Riwayat dengan sedikit delay
        if (widget.onSuccess != null) {
          Future.delayed(const Duration(milliseconds: 300), () {
            if (mounted) {
              widget.onSuccess!();
            }
          });
        }
      } else if (!success && mounted) {
        // Show error from provider
        final error =
            pengaduanProvider.errorMessage ?? 'Gagal membuat pengaduan';
        _showError(error);
      }
    } catch (e) {
      _showError('Gagal membuat pengaduan: $e');
    } finally {
      setState(() => _isSubmitting = false);
    }
  }

  void _showError(String message) {
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(content: Text(message), backgroundColor: Colors.red),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Buat Pengaduan Baru')),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : SingleChildScrollView(
              padding: const EdgeInsets.all(16),
              child: Form(
                key: _formKey,
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.stretch,
                  children: [
                    // Item Option Selection
                    Card(
                      child: Padding(
                        padding: const EdgeInsets.all(16),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            const Text(
                              'Pilih Jenis Pengaduan',
                              style: TextStyle(
                                fontWeight: FontWeight.bold,
                                fontSize: 16,
                              ),
                            ),
                            const SizedBox(height: 12),
                            RadioListTile<ItemOption>(
                              value: ItemOption.existing,
                              groupValue: _itemOption,
                              title: const Text('Barang yang Sudah Ada'),
                              subtitle: const Text(
                                'Pilih dari daftar barang yang sudah terdaftar',
                              ),
                              onChanged: (value) {
                                setState(() {
                                  _itemOption = value!;
                                  _resetForm();
                                });
                              },
                            ),
                            RadioListTile<ItemOption>(
                              value: ItemOption.newItem,
                              groupValue: _itemOption,
                              title: const Text('Barang Baru'),
                              subtitle: const Text(
                                'Ajukan barang baru untuk divalidasi admin',
                              ),
                              onChanged: (value) {
                                setState(() {
                                  _itemOption = value!;
                                  _resetForm();
                                });
                              },
                            ),
                          ],
                        ),
                      ),
                    ),
                    const SizedBox(height: 16),

                    // Form Fields
                    if (_itemOption == ItemOption.existing)
                      _buildExistingItemForm()
                    else
                      _buildNewItemForm(),

                    const SizedBox(height: 16),

                    // Common Fields
                    TextFormField(
                      controller: _namaPengaduanController,
                      decoration: const InputDecoration(
                        labelText: 'Judul Pengaduan',
                        border: OutlineInputBorder(),
                        prefixIcon: Icon(Icons.title),
                      ),
                      validator: (value) {
                        if (value == null || value.trim().isEmpty) {
                          return 'Judul pengaduan harus diisi';
                        }
                        return null;
                      },
                    ),
                    const SizedBox(height: 16),

                    TextFormField(
                      controller: _deskripsiController,
                      decoration: const InputDecoration(
                        labelText: 'Deskripsi Pengaduan',
                        border: OutlineInputBorder(),
                        prefixIcon: Icon(Icons.description),
                      ),
                      maxLines: 4,
                      validator: (value) {
                        if (value == null || value.trim().isEmpty) {
                          return 'Deskripsi harus diisi';
                        }
                        return null;
                      },
                    ),
                    const SizedBox(height: 16),

                    // Photo Upload (only for existing item)
                    if (_itemOption == ItemOption.existing) ...[
                      Card(
                        child: Column(
                          children: [
                            if (_selectedImage != null)
                              Stack(
                                children: [
                                  _buildImagePreview(
                                    _selectedImage!,
                                    height: 200,
                                    fit: BoxFit.cover,
                                  ),
                                  Positioned(
                                    top: 8,
                                    right: 8,
                                    child: CircleAvatar(
                                      backgroundColor: Colors.red,
                                      child: IconButton(
                                        icon: const Icon(
                                          Icons.close,
                                          color: Colors.white,
                                        ),
                                        onPressed: () {
                                          setState(() {
                                            _selectedImage = null;
                                          });
                                        },
                                      ),
                                    ),
                                  ),
                                ],
                              ),
                            ListTile(
                              leading: const Icon(Icons.photo_camera),
                              title: const Text('Upload Foto (Opsional)'),
                              subtitle: _selectedImage == null
                                  ? const Text('Belum ada foto dipilih')
                                  : null,
                              trailing: const Icon(Icons.chevron_right),
                              onTap: _showImageSourceDialog,
                            ),
                          ],
                        ),
                      ),
                      const SizedBox(height: 24),
                    ],

                    // Submit Button
                    LoadingButton(
                      onPressed: _isSubmitting ? null : _submit,
                      text: 'Buat Pengaduan',
                      isLoading: _isSubmitting,
                    ),
                  ],
                ),
              ),
            ),
    );
  }

  Widget _buildExistingItemForm() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.stretch,
      children: [
        // Lokasi Dropdown
        DropdownButtonFormField<Lokasi>(
          value: _selectedLokasi,
          decoration: const InputDecoration(
            labelText: 'Lokasi',
            border: OutlineInputBorder(),
            prefixIcon: Icon(Icons.location_on),
          ),
          items: _lokasiList
              .map(
                (lokasi) => DropdownMenuItem(
                  value: lokasi,
                  child: Text(lokasi.namaLokasi),
                ),
              )
              .toList(),
          onChanged: (value) {
            setState(() {
              _selectedLokasi = value;
              _selectedSubLokasi = null;
              _selectedItem = null;
            });
            if (value != null) {
              _loadSubLokasi(value.idLokasi);
            }
          },
          validator: (value) => value == null ? 'Pilih lokasi' : null,
        ),
        const SizedBox(height: 16),

        // Sub Lokasi Dropdown
        DropdownButtonFormField<ListLokasi>(
          value: _selectedSubLokasi,
          decoration: const InputDecoration(
            labelText: 'Sub Lokasi',
            border: OutlineInputBorder(),
            prefixIcon: Icon(Icons.room),
          ),
          items: _subLokasiList
              .map(
                (subLokasi) => DropdownMenuItem(
                  value: subLokasi,
                  child: Text(subLokasi.namaLokasi),
                ),
              )
              .toList(),
          onChanged: _selectedLokasi == null
              ? null
              : (value) {
                  setState(() {
                    _selectedSubLokasi = value;
                    _selectedItem = null;
                  });
                  if (value != null) {
                    _loadItems(value.idList);
                  }
                },
          validator: (value) => value == null ? 'Pilih sub lokasi' : null,
        ),
        const SizedBox(height: 16),

        // Item Dropdown
        DropdownButtonFormField<Item>(
          value: _selectedItem,
          decoration: const InputDecoration(
            labelText: 'Item',
            border: OutlineInputBorder(),
            prefixIcon: Icon(Icons.inventory),
          ),
          items: _itemList
              .map(
                (item) =>
                    DropdownMenuItem(value: item, child: Text(item.namaItem)),
              )
              .toList(),
          onChanged: _selectedSubLokasi == null
              ? null
              : (value) {
                  setState(() {
                    _selectedItem = value;
                  });
                },
          validator: (value) => value == null ? 'Pilih item' : null,
        ),
      ],
    );
  }

  Widget _buildNewItemForm() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.stretch,
      children: [
        // Nama Barang Baru
        TextFormField(
          controller: _namaBarangBaruController,
          decoration: const InputDecoration(
            labelText: 'Nama Barang Baru',
            border: OutlineInputBorder(),
            prefixIcon: Icon(Icons.inventory_2),
          ),
          validator: (value) {
            if (value == null || value.trim().isEmpty) {
              return 'Nama barang harus diisi';
            }
            return null;
          },
        ),
        const SizedBox(height: 16),

        // Sub Lokasi Dropdown (from all sub lokasi)
        DropdownButtonFormField<ListLokasi>(
          value: _newItemSubLokasi,
          decoration: const InputDecoration(
            labelText: 'Lokasi Barang',
            border: OutlineInputBorder(),
            prefixIcon: Icon(Icons.place),
          ),
          items: _allSubLokasiList
              .map(
                (subLokasi) => DropdownMenuItem(
                  value: subLokasi,
                  child: Text(
                    '${subLokasi.lokasi?.namaLokasi ?? ''} - ${subLokasi.namaLokasi}',
                  ),
                ),
              )
              .toList(),
          onChanged: (value) {
            setState(() {
              _newItemSubLokasi = value;
            });
          },
          validator: (value) => value == null ? 'Pilih lokasi barang' : null,
        ),
        const SizedBox(height: 16),

        // Kondisi Dropdown
        DropdownButtonFormField<String>(
          value: _kondisi,
          decoration: const InputDecoration(
            labelText: 'Kondisi Barang',
            border: OutlineInputBorder(),
            prefixIcon: Icon(Icons.assessment),
          ),
          items: _kondisiOptions
              .map(
                (kondisi) =>
                    DropdownMenuItem(value: kondisi, child: Text(kondisi)),
              )
              .toList(),
          onChanged: (value) {
            setState(() {
              _kondisi = value;
            });
          },
          validator: (value) => value == null ? 'Pilih kondisi barang' : null,
        ),
        const SizedBox(height: 16),

        // Photo Upload for new item
        Card(
          child: Column(
            children: [
              if (_selectedImage != null)
                Stack(
                  children: [
                    _buildImagePreview(
                      _selectedImage!,
                      height: 200,
                      fit: BoxFit.cover,
                    ),
                    Positioned(
                      top: 8,
                      right: 8,
                      child: CircleAvatar(
                        backgroundColor: Colors.red,
                        child: IconButton(
                          icon: const Icon(Icons.close, color: Colors.white),
                          onPressed: () {
                            setState(() {
                              _selectedImage = null;
                            });
                          },
                        ),
                      ),
                    ),
                  ],
                ),
              ListTile(
                leading: const Icon(Icons.photo_camera),
                title: const Text('Upload Foto Barang (Opsional)'),
                subtitle: _selectedImage == null
                    ? const Text('Belum ada foto dipilih')
                    : null,
                trailing: const Icon(Icons.chevron_right),
                onTap: _showImageSourceDialog,
              ),
            ],
          ),
        ),
        const SizedBox(height: 8),
        const Text(
          'Catatan: Barang baru akan divalidasi oleh admin terlebih dahulu',
          style: TextStyle(
            fontSize: 12,
            color: Colors.orange,
            fontStyle: FontStyle.italic,
          ),
        ),
      ],
    );
  }

  void _resetForm() {
    _selectedLokasi = null;
    _selectedSubLokasi = null;
    _selectedItem = null;
    _newItemSubLokasi = null;
    _kondisi = null;
    _namaBarangBaruController.clear();
    _selectedImage = null;
    _subLokasiList = [];
    _itemList = [];
  }
}
