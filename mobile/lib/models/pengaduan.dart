import 'user.dart';
import 'lokasi.dart';
import 'item.dart';

class Pengaduan {
  final int idPengaduan;
  final String namaPengaduan;
  final String deskripsi;
  final String? deskripsiMasalah;
  final String? lokasi;
  final int? idLokasi;
  final int? idSubLokasi;
  final String? foto;
  final String status;
  final int idUser;
  final int? idPetugas;
  final int? idItem;
  final int? idTemporary;
  final bool isTemporary;
  final DateTime tglPengaduan;
  final DateTime? tglDiproses;
  final DateTime? tglSelesai;
  final String? saranPetugas;
  final DateTime createdAt;
  final DateTime updatedAt;

  // Relations
  final User? user;
  final User? petugas;
  final Lokasi? lokasiDetail;
  final ListLokasi? subLokasiDetail;
  final Item? itemDetail;

  Pengaduan({
    required this.idPengaduan,
    required this.namaPengaduan,
    required this.deskripsi,
    this.deskripsiMasalah,
    this.lokasi,
    this.idLokasi,
    this.idSubLokasi,
    this.foto,
    required this.status,
    required this.idUser,
    this.idPetugas,
    this.idItem,
    this.idTemporary,
    required this.isTemporary,
    required this.tglPengaduan,
    this.tglDiproses,
    this.tglSelesai,
    this.saranPetugas,
    required this.createdAt,
    required this.updatedAt,
    this.user,
    this.petugas,
    this.lokasiDetail,
    this.subLokasiDetail,
    this.itemDetail,
  });

  factory Pengaduan.fromJson(Map<String, dynamic> json) {
    try {
      print('🔍 Parsing Pengaduan from JSON: ${json.keys}');
      
      return Pengaduan(
        idPengaduan: json['id_pengaduan'] is int 
            ? json['id_pengaduan'] 
            : int.parse(json['id_pengaduan'].toString()),
        namaPengaduan: json['nama_pengaduan'] as String,
        deskripsi: json['deskripsi'] as String,
        deskripsiMasalah: json['deskripsi_masalah'] as String?,
        lokasi: json['lokasi'] as String?,
        idLokasi: json['id_lokasi'] != null
            ? (json['id_lokasi'] is int 
                ? json['id_lokasi'] 
                : int.parse(json['id_lokasi'].toString()))
            : null,
        idSubLokasi: json['id_sub_lokasi'] != null
            ? (json['id_sub_lokasi'] is int 
                ? json['id_sub_lokasi'] 
                : int.parse(json['id_sub_lokasi'].toString()))
            : null,
        foto: json['foto_url'] as String? ?? json['foto'] as String?,
        status: json['status'] as String,
        idUser: json['id_user'] is int 
            ? json['id_user'] 
            : int.parse(json['id_user'].toString()),
        idPetugas: json['id_petugas'] != null
            ? (json['id_petugas'] is int 
                ? json['id_petugas'] 
                : int.parse(json['id_petugas'].toString()))
            : null,
        idItem: json['id_item'] != null
            ? (json['id_item'] is int 
                ? json['id_item'] 
                : int.parse(json['id_item'].toString()))
            : null,
        idTemporary: json['id_temporary'] != null
            ? (json['id_temporary'] is int 
                ? json['id_temporary'] 
                : int.parse(json['id_temporary'].toString()))
            : null,
        isTemporary: json['is_temporary'] == 1 || json['is_temporary'] == true,
        tglPengaduan: DateTime.parse(json['tgl_pengaduan']),
        tglDiproses: json['tgl_diproses'] != null
            ? DateTime.parse(json['tgl_diproses'])
            : null,
        tglSelesai: json['tgl_selesai'] != null
            ? DateTime.parse(json['tgl_selesai'])
            : null,
        saranPetugas: json['saran_petugas'] as String?,
        createdAt: DateTime.parse(json['created_at']),
        updatedAt: DateTime.parse(json['updated_at']),
        user: json['user'] != null ? User.fromJson(json['user']) : null,
        petugas: json['petugas'] != null ? User.fromJson(json['petugas']) : null,
        lokasiDetail: json['lokasi_detail'] != null
            ? Lokasi.fromJson(json['lokasi_detail'])
            : null,
        subLokasiDetail: json['sub_lokasi_detail'] != null
            ? ListLokasi.fromJson(json['sub_lokasi_detail'])
            : null,
        itemDetail: json['item_detail'] != null
            ? Item.fromJson(json['item_detail'])
            : null,
      );
    } catch (e, stackTrace) {
      print('❌ Error parsing Pengaduan: $e');
      print('📄 JSON data: $json');
      print('📚 Stack trace: $stackTrace');
      rethrow;
    }
  }

  Map<String, dynamic> toJson() {
    return {
      'id_pengaduan': idPengaduan,
      'nama_pengaduan': namaPengaduan,
      'deskripsi': deskripsi,
      'deskripsi_masalah': deskripsiMasalah,
      'lokasi': lokasi,
      'id_lokasi': idLokasi,
      'id_sub_lokasi': idSubLokasi,
      'foto': foto,
      'status': status,
      'id_user': idUser,
      'id_petugas': idPetugas,
      'id_item': idItem,
      'id_temporary': idTemporary,
      'is_temporary': isTemporary,
      'tgl_pengaduan': tglPengaduan.toIso8601String(),
      'tgl_diproses': tglDiproses?.toIso8601String(),
      'tgl_selesai': tglSelesai?.toIso8601String(),
      'saran_petugas': saranPetugas,
      'created_at': createdAt.toIso8601String(),
      'updated_at': updatedAt.toIso8601String(),
      'user': user?.toJson(),
      'petugas': petugas?.toJson(),
      'lokasi_detail': lokasiDetail?.toJson(),
      'sub_lokasi_detail': subLokasiDetail?.toJson(),
      'item_detail': itemDetail?.toJson(),
    };
  }

  // Status constants
  static const String statusDiajukan = 'Diajukan';
  static const String statusMenungguValidasi = 'Menunggu Validasi Admin';
  static const String statusDisetujui = 'Disetujui';
  static const String statusDitolak = 'Ditolak';
  static const String statusDiproses = 'Diproses';
  static const String statusPerluRevisi = 'Perlu Revisi';
  static const String statusSelesai = 'Selesai';

  // Helper methods
  bool get isDiajukan => status == statusDiajukan;
  bool get isMenungguValidasi => status == statusMenungguValidasi;
  bool get isDisetujui => status == statusDisetujui;
  bool get isDitolak => status == statusDitolak;
  bool get isDiproses => status == statusDiproses;
  bool get isPerluRevisi => status == statusPerluRevisi;
  bool get isSelesai => status == statusSelesai;

  String? get fotoUrl {
    if (foto != null && foto!.isNotEmpty) {
      // Jika foto sudah berupa URL lengkap, langsung return
      if (foto!.startsWith('http')) {
        return foto;
      }
      // Jika hanya nama file, construct URL
      // Backend sekarang mengirim foto_url, tapi kita fallback ke construct manual
      return foto;
    }
    return null;
  }

  Pengaduan copyWith({
    int? idPengaduan,
    String? namaPengaduan,
    String? deskripsi,
    String? deskripsiMasalah,
    String? lokasi,
    int? idLokasi,
    int? idSubLokasi,
    String? foto,
    String? status,
    int? idUser,
    int? idPetugas,
    int? idItem,
    int? idTemporary,
    bool? isTemporary,
    DateTime? tglPengaduan,
    DateTime? tglDiproses,
    DateTime? tglSelesai,
    String? saranPetugas,
    DateTime? createdAt,
    DateTime? updatedAt,
    User? user,
    User? petugas,
    Lokasi? lokasiDetail,
    ListLokasi? subLokasiDetail,
    Item? itemDetail,
  }) {
    return Pengaduan(
      idPengaduan: idPengaduan ?? this.idPengaduan,
      namaPengaduan: namaPengaduan ?? this.namaPengaduan,
      deskripsi: deskripsi ?? this.deskripsi,
      deskripsiMasalah: deskripsiMasalah ?? this.deskripsiMasalah,
      lokasi: lokasi ?? this.lokasi,
      idLokasi: idLokasi ?? this.idLokasi,
      idSubLokasi: idSubLokasi ?? this.idSubLokasi,
      foto: foto ?? this.foto,
      status: status ?? this.status,
      idUser: idUser ?? this.idUser,
      idPetugas: idPetugas ?? this.idPetugas,
      idItem: idItem ?? this.idItem,
      idTemporary: idTemporary ?? this.idTemporary,
      isTemporary: isTemporary ?? this.isTemporary,
      tglPengaduan: tglPengaduan ?? this.tglPengaduan,
      tglDiproses: tglDiproses ?? this.tglDiproses,
      tglSelesai: tglSelesai ?? this.tglSelesai,
      saranPetugas: saranPetugas ?? this.saranPetugas,
      createdAt: createdAt ?? this.createdAt,
      updatedAt: updatedAt ?? this.updatedAt,
      user: user ?? this.user,
      petugas: petugas ?? this.petugas,
      lokasiDetail: lokasiDetail ?? this.lokasiDetail,
      subLokasiDetail: subLokasiDetail ?? this.subLokasiDetail,
      itemDetail: itemDetail ?? this.itemDetail,
    );
  }
}
