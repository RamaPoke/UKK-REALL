import 'package:image_picker/image_picker.dart';
import '../models/models.dart';
import 'api_service.dart';

/// Pengaduan Service - Match dengan API Web
class PengaduanService {
  final ApiService _apiService = ApiService();

  /// Get all pengaduan for current user (paginated)
  /// Endpoint: GET /api/pengaduan?page={page}
  Future<Map<String, dynamic>> getAllPengaduan({int page = 1}) async {
    try {
      final response = await _apiService.get(
        '${ApiEndpoints.pengaduan}?page=$page',
      );
      // Response contains pagination: {data: [...], current_page, last_page, etc}
      return response['data'] as Map<String, dynamic>;
    } catch (e) {
      rethrow;
    }
  }

  /// Get pengaduan detail
  /// Endpoint: GET /api/pengaduan/{id}
  Future<Pengaduan> getPengaduan(int id) async {
    try {
      final response = await _apiService.get('${ApiEndpoints.pengaduan}/$id');
      print('📦 Pengaduan Detail Response: $response');
      print('📸 Foto field in response: ${response['data']['foto']}');
      print('🔗 Foto URL field in response: ${response['data']['foto_url']}');
      return Pengaduan.fromJson(response['data'] as Map<String, dynamic>);
    } catch (e) {
      rethrow;
    }
  }

  /// Create pengaduan baru
  /// Endpoint: POST /api/pengaduan
  /// Fields: nama_pengaduan, deskripsi, id_item (nullable), id_temporary (nullable), foto (nullable)
  Future<Pengaduan> createPengaduan({
    required String namaPengaduan,
    required String deskripsi,
    int? idItem,
    int? idTemporary,
    XFile? foto, // Changed from fotoPath to XFile
  }) async {
    try {
      Map<String, dynamic> response;

      if (foto != null) {
        // Use multipart if foto is provided
        response = await _apiService.postMultipart(
          ApiEndpoints.pengaduan,
          {
            'nama_pengaduan': namaPengaduan,
            'deskripsi': deskripsi,
            if (idItem != null) 'id_item': idItem.toString(),
            if (idTemporary != null) 'id_temporary': idTemporary.toString(),
          },
          {'foto': foto}, // Pass XFile directly
        );
      } else {
        // Regular POST
        final body = {
          'nama_pengaduan': namaPengaduan,
          'deskripsi': deskripsi,
          if (idItem != null) 'id_item': idItem,
          if (idTemporary != null) 'id_temporary': idTemporary,
        };
        response = await _apiService.post(ApiEndpoints.pengaduan, body);
      }

      return Pengaduan.fromJson(response['data'] as Map<String, dynamic>);
    } catch (e) {
      rethrow;
    }
  }

  /// Update pengaduan (only if status = Diajukan)
  /// Endpoint: PUT /api/pengaduan/{id}
  /// Fields: nama_pengaduan (optional), deskripsi (optional), foto (optional)
  Future<Pengaduan> updatePengaduan({
    required int id,
    String? namaPengaduan,
    String? deskripsi,
    XFile? foto, // Changed from fotoPath to XFile
  }) async {
    try {
      Map<String, dynamic> response;

      if (foto != null) {
        // Use putMultipart if foto is provided
        final fields = <String, String>{};
        if (namaPengaduan != null) fields['nama_pengaduan'] = namaPengaduan;
        if (deskripsi != null) fields['deskripsi'] = deskripsi;

        response = await _apiService.putMultipart(
          '${ApiEndpoints.pengaduan}/$id',
          fields,
          {'foto': foto}, // Pass XFile directly
        );
      } else {
        // Regular PUT
        response = await _apiService.put('${ApiEndpoints.pengaduan}/$id', {
          if (namaPengaduan != null) 'nama_pengaduan': namaPengaduan,
          if (deskripsi != null) 'deskripsi': deskripsi,
        });
      }

      return Pengaduan.fromJson(response['data'] as Map<String, dynamic>);
    } catch (e) {
      rethrow;
    }
  }

  /// Delete pengaduan (only if status = Diajukan or Ditolak)
  /// Endpoint: DELETE /api/pengaduan/{id}
  Future<void> deletePengaduan(int id) async {
    try {
      await _apiService.delete('${ApiEndpoints.pengaduan}/$id');
    } catch (e) {
      rethrow;
    }
  }

  /// Get statistik pengaduan user
  /// Endpoint: GET /api/pengaduan/statistics/user
  Future<Map<String, int>> getStatistics() async {
    try {
      final response = await _apiService.get(
        '${ApiEndpoints.pengaduan}/statistics/user',
      );
      final data = response['data'] as Map<String, dynamic>;

      return {
        'total': data['total'] as int,
        'diajukan': data['diajukan'] as int,
        'diproses': data['diproses'] as int,
        'selesai': data['selesai'] as int,
        'ditolak': data['ditolak'] as int,
      };
    } catch (e) {
      rethrow;
    }
  }
}
