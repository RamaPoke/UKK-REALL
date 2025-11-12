import '../models/lokasi.dart';
import '../models/item.dart';
import 'api_service.dart';

class MasterDataService {
  final ApiService _apiService;

  MasterDataService(this._apiService);

  /// Get all lokasi
  Future<List<Lokasi>> getAllLokasi() async {
    try {
      final response = await _apiService.get('/lokasi');
      return (response['data'] as List)
          .map((json) => Lokasi.fromJson(json))
          .toList();
    } catch (e) {
      throw ApiException('Gagal mendapatkan list lokasi: ${e.toString()}', 500);
    }
  }

  /// Get sub lokasi by lokasi id
  Future<List<ListLokasi>> getSubLokasi(int idLokasi) async {
    try {
      final response = await _apiService.get('/lokasi/$idLokasi/sub-lokasi');
      return (response['data'] as List)
          .map((json) => ListLokasi.fromJson(json))
          .toList();
    } catch (e) {
      throw ApiException(
        'Gagal mendapatkan list sub lokasi: ${e.toString()}',
        500,
      );
    }
  }

  /// Get items by sub lokasi id
  Future<List<Item>> getItemsBySubLokasi(int idSubLokasi) async {
    try {
      final response = await _apiService.get(
        '/item/sub-lokasi/$idSubLokasi/items',
      );
      return (response['data'] as List)
          .map((json) => Item.fromJson(json))
          .toList();
    } catch (e) {
      throw ApiException('Gagal mendapatkan list item: ${e.toString()}', 500);
    }
  }

  /// Get all items
  Future<List<Item>> getAllItems() async {
    try {
      final response = await _apiService.get('/item');
      final data = response['data'];
      return (data['data'] as List).map((json) => Item.fromJson(json)).toList();
    } catch (e) {
      throw ApiException('Gagal mendapatkan list item: ${e.toString()}', 500);
    }
  }
}
