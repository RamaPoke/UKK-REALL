import 'lokasi.dart';

class Item {
  final int idItem;
  final String namaItem;
  final String? kodeItem;
  final String? deskripsi;
  final String? lokasi;
  final String? foto;
  final int idList;
  final String? kondisi;
  final String? keterangan;
  final DateTime createdAt;
  final DateTime updatedAt;

  // Relations
  final ListLokasi? listLokasi;

  Item({
    required this.idItem,
    required this.namaItem,
    this.kodeItem,
    this.deskripsi,
    this.lokasi,
    this.foto,
    required this.idList,
    this.kondisi,
    this.keterangan,
    required this.createdAt,
    required this.updatedAt,
    this.listLokasi,
  });

  factory Item.fromJson(Map<String, dynamic> json) {
    try {
      print('🔍 Parsing Item from JSON: ${json.keys}');
      print('📊 id_item type: ${json['id_item'].runtimeType}, value: ${json['id_item']}');
      print('📊 id_list type: ${json['id_list'].runtimeType}, value: ${json['id_list']}');
      
      return Item(
        idItem: json['id_item'] is int 
            ? json['id_item'] 
            : int.parse(json['id_item'].toString()),
        namaItem: json['nama_item'] as String,
        kodeItem: json['kode_item'] as String?,
        deskripsi: json['deskripsi'] as String?,
        lokasi: json['lokasi'] as String?,
        foto: json['foto_url'] as String? ?? json['foto'] as String?,
        idList: json['id_list'] is int 
            ? json['id_list'] 
            : int.parse(json['id_list'].toString()),
        kondisi: json['kondisi'] as String?,
        keterangan: json['keterangan'] as String?,
        createdAt: json['created_at'] is String
            ? DateTime.parse(json['created_at'])
            : DateTime.now(),
        updatedAt: json['updated_at'] is String
            ? DateTime.parse(json['updated_at'])
            : DateTime.now(),
        listLokasi: json['list_lokasi'] != null
            ? ListLokasi.fromJson(json['list_lokasi'])
            : null,
      );
    } catch (e, stackTrace) {
      print('❌ Error parsing Item: $e');
      print('📄 JSON data: $json');
      print('📚 Stack trace: $stackTrace');
      rethrow;
    }
  }

  Map<String, dynamic> toJson() {
    return {
      'id_item': idItem,
      'nama_item': namaItem,
      'kode_item': kodeItem,
      'deskripsi': deskripsi,
      'lokasi': lokasi,
      'foto': foto,
      'id_list': idList,
      'kondisi': kondisi,
      'keterangan': keterangan,
      'created_at': createdAt.toIso8601String(),
      'updated_at': updatedAt.toIso8601String(),
      'list_lokasi': listLokasi?.toJson(),
    };
  }

  String? get fotoUrl {
    if (foto != null && foto!.isNotEmpty) {
      return foto!.startsWith('http')
          ? foto
          : 'http://your-api-url/storage/$foto';
    }
    return null;
  }

  Item copyWith({
    int? idItem,
    String? namaItem,
    String? kodeItem,
    String? deskripsi,
    String? lokasi,
    String? foto,
    int? idList,
    String? kondisi,
    String? keterangan,
    DateTime? createdAt,
    DateTime? updatedAt,
    ListLokasi? listLokasi,
  }) {
    return Item(
      idItem: idItem ?? this.idItem,
      namaItem: namaItem ?? this.namaItem,
      kodeItem: kodeItem ?? this.kodeItem,
      deskripsi: deskripsi ?? this.deskripsi,
      lokasi: lokasi ?? this.lokasi,
      foto: foto ?? this.foto,
      idList: idList ?? this.idList,
      kondisi: kondisi ?? this.kondisi,
      keterangan: keterangan ?? this.keterangan,
      createdAt: createdAt ?? this.createdAt,
      updatedAt: updatedAt ?? this.updatedAt,
      listLokasi: listLokasi ?? this.listLokasi,
    );
  }
}
