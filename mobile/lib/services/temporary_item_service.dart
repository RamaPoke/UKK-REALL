import 'package:image_picker/image_picker.dart';
import '../models/temporary_item.dart';
import 'api_service.dart';

class TemporaryItemService {
  final ApiService _apiService;

  TemporaryItemService(this._apiService);

  /// Create temporary item baru
  Future<TemporaryItem> createTemporaryItem({
    required String namaBarang,
    required int idList,
    required String kondisi,
    XFile? foto, // Changed from fotoPath to XFile
  }) async {
    try {
      final fields = {
        'nama_barang': namaBarang,
        'id_list': idList.toString(),
        'kondisi': kondisi,
      };

      final files = foto != null ? {'foto': foto} : <String, dynamic>{}; // Changed type

      final response = await _apiService.postMultipart(
        '/temporary-item',
        fields,
        files,
      );

      return TemporaryItem.fromJson(response['data']);
    } catch (e) {
      throw ApiException('Gagal membuat item baru: ${e.toString()}', 500);
    }
  }

  /// Get list temporary items user
  Future<List<TemporaryItem>> getMyTemporaryItems({int page = 1}) async {
    try {
      final response = await _apiService.get('/temporary-item?page=$page');

      final data = response['data'];
      final items = (data['data'] as List)
          .map((json) => TemporaryItem.fromJson(json))
          .toList();

      return items;
    } catch (e) {
      throw ApiException('Gagal mendapatkan list item: ${e.toString()}', 500);
    }
  }

  /// Get detail temporary item
  Future<TemporaryItem> getTemporaryItem(int id) async {
    try {
      final response = await _apiService.get('/temporary-item/$id');
      return TemporaryItem.fromJson(response['data']);
    } catch (e) {
      throw ApiException('Gagal mendapatkan detail item: ${e.toString()}', 500);
    }
  }

  /// Update temporary item
  Future<TemporaryItem> updateTemporaryItem({
    required int id,
    String? namaBarang,
    int? idList,
    String? kondisi,
  }) async {
    try {
      final body = <String, dynamic>{};
      if (namaBarang != null) body['nama_barang'] = namaBarang;
      if (idList != null) body['id_list'] = idList;
      if (kondisi != null) body['kondisi'] = kondisi;

      final response = await _apiService.put('/temporary-item/$id', body);
      return TemporaryItem.fromJson(response['data']);
    } catch (e) {
      throw ApiException('Gagal update item: ${e.toString()}', 500);
    }
  }

  /// Delete temporary item
  Future<void> deleteTemporaryItem(int id) async {
    try {
      await _apiService.delete('/temporary-item/$id');
    } catch (e) {
      throw ApiException('Gagal hapus item: ${e.toString()}', 500);
    }
  }
}
