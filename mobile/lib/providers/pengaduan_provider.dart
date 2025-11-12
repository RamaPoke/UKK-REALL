import 'package:flutter/foundation.dart';
import 'package:image_picker/image_picker.dart';
import 'package:mobile/models/models.dart';
import 'package:mobile/services/services.dart';

enum PengaduanLoadingState { initial, loading, loaded, error }

class PengaduanProvider with ChangeNotifier {
  final PengaduanService _pengaduanService = PengaduanService();

  PengaduanLoadingState _state = PengaduanLoadingState.initial;
  List<Pengaduan> _pengaduanList = [];
  Map<String, dynamic>? _paginatedData;
  Map<String, int>? _statistics;
  String? _errorMessage;
  bool _isLoading = false;
  int _currentPage = 1;

  // Getters
  PengaduanLoadingState get state => _state;
  List<Pengaduan> get pengaduanList => _pengaduanList;
  Map<String, dynamic>? get paginatedData => _paginatedData;
  Map<String, int>? get statistics => _statistics;
  String? get errorMessage => _errorMessage;
  bool get isLoading => _isLoading;
  bool get isEmpty =>
      _pengaduanList.isEmpty && _state == PengaduanLoadingState.loaded;
  int get currentPage => _currentPage;

  /// Get all pengaduan (paginated)
  Future<void> getAllPengaduan({int page = 1}) async {
    try {
      _setLoading(true);
      _errorMessage = null;
      _currentPage = page;

      final response = await _pengaduanService.getAllPengaduan(page: page);

      // Extract list from pagination data
      final data = response['data'] as List;
      final pengaduanList = data
          .map((json) => Pengaduan.fromJson(json as Map<String, dynamic>))
          .toList();

      if (page == 1) {
        _pengaduanList = pengaduanList;
      } else {
        _pengaduanList.addAll(pengaduanList);
      }

      _paginatedData = response;
      _state = PengaduanLoadingState.loaded;
    } catch (e) {
      debugPrint('Error getAllPengaduan: $e');
      _errorMessage = 'Gagal memuat data: $e';
      _state = PengaduanLoadingState.error;
    } finally {
      _setLoading(false);
    }
  }

  /// Get pengaduan by ID
  Future<Pengaduan?> getPengaduanById(int id) async {
    try {
      return await _pengaduanService.getPengaduan(id);
    } catch (e) {
      debugPrint('Error getPengaduanById: $e');
      _errorMessage = 'Gagal memuat detail: $e';
      return null;
    }
  }

  /// Get statistics
  Future<void> getStatistics() async {
    try {
      _statistics = await _pengaduanService.getStatistics();
      notifyListeners();
    } catch (e) {
      debugPrint('Error getStatistics: $e');
      _errorMessage = 'Gagal memuat statistik: $e';
    }
  }

  /// Create pengaduan
  Future<bool> createPengaduan({
    required String namaPengaduan,
    required String deskripsi,
    int? idItem,
    int? idTemporary,
    XFile? foto, // Changed from fotoPath to XFile
  }) async {
    try {
      _errorMessage = null;

      final pengaduan = await _pengaduanService.createPengaduan(
        namaPengaduan: namaPengaduan,
        deskripsi: deskripsi,
        idItem: idItem,
        idTemporary: idTemporary,
        foto: foto, // Pass XFile directly
      );

      // Add to list
      _pengaduanList.insert(0, pengaduan);
      notifyListeners();

      return true;
    } on ValidationException catch (e) {
      debugPrint('Validation error: ${e.getFirstError()}');
      _errorMessage = e.getFirstError() ?? 'Validation error';
      notifyListeners();
      return false;
    } on ApiException catch (e) {
      debugPrint('API error: ${e.message}');
      _errorMessage = e.message;
      notifyListeners();
      return false;
    } catch (e) {
      debugPrint('Error createPengaduan: $e');
      _errorMessage = 'Gagal membuat pengaduan: $e';
      notifyListeners();
      return false;
    }
  }

  /// Update pengaduan (only if status = Diajukan)
  Future<bool> updatePengaduan({
    required int id,
    String? namaPengaduan,
    String? deskripsi,
    XFile? foto, // Changed from fotoPath to XFile
  }) async {
    try {
      _errorMessage = null;

      final updatedPengaduan = await _pengaduanService.updatePengaduan(
        id: id,
        namaPengaduan: namaPengaduan,
        deskripsi: deskripsi,
        foto: foto, // Pass XFile directly
      );

      // Update in list
      final index = _pengaduanList.indexWhere((p) => p.idPengaduan == id);
      if (index != -1) {
        _pengaduanList[index] = updatedPengaduan;
        notifyListeners();
      }

      return true;
    } on ValidationException catch (e) {
      debugPrint('Validation error: ${e.getFirstError()}');
      _errorMessage = e.getFirstError() ?? 'Validation error';
      notifyListeners();
      return false;
    } on ApiException catch (e) {
      debugPrint('API error: ${e.message}');
      _errorMessage = e.message;
      notifyListeners();
      return false;
    } catch (e) {
      debugPrint('Error updatePengaduan: $e');
      _errorMessage = 'Gagal update pengaduan: $e';
      notifyListeners();
      return false;
    }
  }

  /// Delete pengaduan (only if status = Diajukan or Ditolak)
  Future<bool> deletePengaduan(int id) async {
    try {
      _errorMessage = null;

      await _pengaduanService.deletePengaduan(id);

      // Remove from list
      _pengaduanList.removeWhere((p) => p.idPengaduan == id);
      notifyListeners();

      return true;
    } on ApiException catch (e) {
      debugPrint('API error: ${e.message}');
      _errorMessage = e.message;
      notifyListeners();
      return false;
    } catch (e) {
      debugPrint('Error deletePengaduan: $e');
      _errorMessage = 'Gagal hapus pengaduan: $e';
      notifyListeners();
      return false;
    }
  }

  /// Filter by status
  List<Pengaduan> filterByStatus(String status) {
    return _pengaduanList.where((p) => p.status == status).toList();
  }

  /// Search pengaduan
  List<Pengaduan> search(String query) {
    final lowercaseQuery = query.toLowerCase();
    return _pengaduanList.where((p) {
      return p.namaPengaduan.toLowerCase().contains(lowercaseQuery) ||
          p.deskripsi.toLowerCase().contains(lowercaseQuery);
    }).toList();
  }

  /// Load more (next page)
  Future<void> loadMore() async {
    if (_paginatedData != null) {
      final currentPage = _paginatedData!['current_page'] as int;
      final lastPage = _paginatedData!['last_page'] as int;

      if (currentPage < lastPage) {
        await getAllPengaduan(page: currentPage + 1);
      }
    }
  }

  /// Refresh
  Future<void> refresh() async {
    await getAllPengaduan(page: 1);
  }

  /// Clear error
  void clearError() {
    _errorMessage = null;
    notifyListeners();
  }

  /// Clear data
  void clear() {
    _pengaduanList = [];
    _paginatedData = null;
    _statistics = null;
    _errorMessage = null;
    _state = PengaduanLoadingState.initial;
    _currentPage = 1;
    notifyListeners();
  }

  void _setLoading(bool value) {
    _isLoading = value;
    notifyListeners();
  }
}
