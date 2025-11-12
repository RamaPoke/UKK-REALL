import 'lokasi.dart';

class TemporaryItem {
  final int idTemporary;
  final String namaBarangBaru;
  final String lokasiBarangBaru;
  final int idList;
  final int userId;
  final String kondisi;
  final String? foto;
  final String
  validationStatus; // pending, petugas_approved, admin_approved, rejected
  final DateTime createdAt;
  final DateTime updatedAt;

  // Relations
  final ListLokasi? listLokasi;

  TemporaryItem({
    required this.idTemporary,
    required this.namaBarangBaru,
    required this.lokasiBarangBaru,
    required this.idList,
    required this.userId,
    required this.kondisi,
    this.foto,
    required this.validationStatus,
    required this.createdAt,
    required this.updatedAt,
    this.listLokasi,
  });

  factory TemporaryItem.fromJson(Map<String, dynamic> json) {
    // Safe parsing for integer fields
    int parseIntSafe(dynamic value) {
      if (value == null) return 0;
      if (value is int) return value;
      if (value is String) return int.tryParse(value) ?? 0;
      return 0;
    }

    return TemporaryItem(
      idTemporary: parseIntSafe(json['id_temporary']),
      namaBarangBaru: json['nama_barang_baru']?.toString() ?? '',
      lokasiBarangBaru: json['lokasi_barang_baru']?.toString() ?? '',
      idList: parseIntSafe(json['id_list']),
      userId: parseIntSafe(json['user_id']),
      kondisi: json['kondisi']?.toString() ?? 'baik',
      foto: json['foto_url'] as String? ?? json['foto'] as String?,
      validationStatus: json['validation_status']?.toString() ?? 'pending',
      createdAt: json['created_at'] is String
          ? DateTime.parse(json['created_at'])
          : DateTime.now(),
      updatedAt: json['updated_at'] is String
          ? DateTime.parse(json['updated_at'])
          : DateTime.now(),
      listLokasi: json['list_lokasi'] != null
          ? ListLokasi.fromJson(json['list_lokasi'] as Map<String, dynamic>)
          : null,
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id_temporary': idTemporary,
      'nama_barang_baru': namaBarangBaru,
      'lokasi_barang_baru': lokasiBarangBaru,
      'id_list': idList,
      'user_id': userId,
      'kondisi': kondisi,
      'foto': foto,
      'validation_status': validationStatus,
      'created_at': createdAt.toIso8601String(),
      'updated_at': updatedAt.toIso8601String(),
      if (listLokasi != null) 'list_lokasi': listLokasi!.toJson(),
    };
  }

  String? get fotoUrl {
    if (foto != null && foto!.isNotEmpty) {
      if (foto!.startsWith('http')) {
        return foto;
      }
      return 'http://localhost:8000/storage/temporary_items/$foto';
    }
    return null;
  }

  bool get isPending => validationStatus == 'pending';
  bool get isPetugasApproved => validationStatus == 'petugas_approved';
  bool get isAdminApproved => validationStatus == 'admin_approved';
  bool get isRejected => validationStatus == 'rejected';

  String get statusText {
    switch (validationStatus) {
      case 'pending':
        return 'Menunggu Validasi';
      case 'petugas_approved':
        return 'Disetujui Petugas';
      case 'admin_approved':
        return 'Disetujui Admin';
      case 'rejected':
        return 'Ditolak';
      default:
        return validationStatus;
    }
  }
}
