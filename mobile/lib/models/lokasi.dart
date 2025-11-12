import 'item.dart';

class Lokasi {
  final int idLokasi;
  final String namaLokasi;
  final String? keterangan;
  final DateTime createdAt;
  final DateTime updatedAt;

  // Relations
  final List<ListLokasi>? listLokasi;

  Lokasi({
    required this.idLokasi,
    required this.namaLokasi,
    this.keterangan,
    required this.createdAt,
    required this.updatedAt,
    this.listLokasi,
  });

  factory Lokasi.fromJson(Map<String, dynamic> json) {
    try {
      print('🔍 Parsing Lokasi from JSON: ${json.keys}');
      print('📊 id_lokasi type: ${json['id_lokasi'].runtimeType}, value: ${json['id_lokasi']}');
      
      return Lokasi(
        idLokasi: json['id_lokasi'] is int 
            ? json['id_lokasi'] 
            : int.parse(json['id_lokasi'].toString()),
        namaLokasi: json['nama_lokasi'] as String,
        keterangan: json['keterangan'] as String?,
        createdAt: json['created_at'] is String
            ? DateTime.parse(json['created_at'])
            : DateTime.now(),
        updatedAt: json['updated_at'] is String
            ? DateTime.parse(json['updated_at'])
            : DateTime.now(),
        listLokasi: json['list_lokasi'] != null
            ? (json['list_lokasi'] as List)
                  .map((item) => ListLokasi.fromJson(item))
                  .toList()
            : null,
      );
    } catch (e, stackTrace) {
      print('❌ Error parsing Lokasi: $e');
      print('📄 JSON data: $json');
      print('📚 Stack trace: $stackTrace');
      rethrow;
    }
  }

  Map<String, dynamic> toJson() {
    return {
      'id_lokasi': idLokasi,
      'nama_lokasi': namaLokasi,
      'keterangan': keterangan,
      'created_at': createdAt.toIso8601String(),
      'updated_at': updatedAt.toIso8601String(),
      'list_lokasi': listLokasi?.map((item) => item.toJson()).toList(),
    };
  }

  Lokasi copyWith({
    int? idLokasi,
    String? namaLokasi,
    String? keterangan,
    DateTime? createdAt,
    DateTime? updatedAt,
    List<ListLokasi>? listLokasi,
  }) {
    return Lokasi(
      idLokasi: idLokasi ?? this.idLokasi,
      namaLokasi: namaLokasi ?? this.namaLokasi,
      keterangan: keterangan ?? this.keterangan,
      createdAt: createdAt ?? this.createdAt,
      updatedAt: updatedAt ?? this.updatedAt,
      listLokasi: listLokasi ?? this.listLokasi,
    );
  }
}

class ListLokasi {
  final int idList;
  final String namaLokasi;
  final int idLokasi;
  final DateTime createdAt;
  final DateTime updatedAt;

  // Relations
  final Lokasi? lokasi;
  final List<Item>? items;

  ListLokasi({
    required this.idList,
    required this.namaLokasi,
    required this.idLokasi,
    required this.createdAt,
    required this.updatedAt,
    this.lokasi,
    this.items,
  });

  factory ListLokasi.fromJson(Map<String, dynamic> json) {
    try {
      print('🔍 Parsing ListLokasi from JSON: ${json.keys}');
      print('📊 id_list type: ${json['id_list'].runtimeType}, value: ${json['id_list']}');
      print('📊 id_lokasi type: ${json['id_lokasi'].runtimeType}, value: ${json['id_lokasi']}');
      
      return ListLokasi(
        idList: json['id_list'] is int 
            ? json['id_list'] 
            : int.parse(json['id_list'].toString()),
        namaLokasi: json['nama_lokasi'] as String,
        idLokasi: json['id_lokasi'] is int 
            ? json['id_lokasi'] 
            : int.parse(json['id_lokasi'].toString()),
        createdAt: json['created_at'] is String
            ? DateTime.parse(json['created_at'])
            : DateTime.now(),
        updatedAt: json['updated_at'] is String
            ? DateTime.parse(json['updated_at'])
            : DateTime.now(),
        lokasi: json['lokasi'] != null ? Lokasi.fromJson(json['lokasi']) : null,
        items: json['items'] != null
            ? (json['items'] as List).map((item) => Item.fromJson(item)).toList()
            : null,
      );
    } catch (e, stackTrace) {
      print('❌ Error parsing ListLokasi: $e');
      print('📄 JSON data: $json');
      print('📚 Stack trace: $stackTrace');
      rethrow;
    }
  }

  Map<String, dynamic> toJson() {
    return {
      'id_list': idList,
      'nama_lokasi': namaLokasi,
      'id_lokasi': idLokasi,
      'created_at': createdAt.toIso8601String(),
      'updated_at': updatedAt.toIso8601String(),
      'lokasi': lokasi?.toJson(),
      'items': items?.map((item) => item.toJson()).toList(),
    };
  }

  ListLokasi copyWith({
    int? idList,
    String? namaLokasi,
    int? idLokasi,
    DateTime? createdAt,
    DateTime? updatedAt,
    Lokasi? lokasi,
    List<Item>? items,
  }) {
    return ListLokasi(
      idList: idList ?? this.idList,
      namaLokasi: namaLokasi ?? this.namaLokasi,
      idLokasi: idLokasi ?? this.idLokasi,
      createdAt: createdAt ?? this.createdAt,
      updatedAt: updatedAt ?? this.updatedAt,
      lokasi: lokasi ?? this.lokasi,
      items: items ?? this.items,
    );
  }
}
