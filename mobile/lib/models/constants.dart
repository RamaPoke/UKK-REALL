// Constants used across the mobile application
//
// This file contains all constants for status, types, and other values

import '../config/environment.dart';

/// Application constants for status, types, and other values
class AppConstants {
  // Private constructor to prevent instantiation
  AppConstants._();

  /// Base URL for API (dari Environment Config)
  ///
  /// Untuk mengubah URL, edit file: lib/config/environment.dart
  ///
  /// DEVELOPMENT (pilih salah satu):
  /// - Android Emulator: 'http://10.0.2.2:8000/api'
  /// - iOS Simulator: 'http://localhost:8000/api'
  /// - Real Device: 'http://192.168.x.x:8000/api' (ganti dengan IP komputer Anda)
  ///
  /// PRODUCTION:
  /// - 'https://yourdomain.com/api'
  static String get baseUrl => Environment.baseUrl;

  /// Base URL for storage/assets
  static String get storageUrl => Environment.storageUrl;
}

/// Status constants for Pengaduan
class PengaduanStatus {
  PengaduanStatus._();

  static const String diajukan = 'Diajukan';
  static const String menungguValidasi = 'Menunggu Validasi Admin';
  static const String disetujui = 'Disetujui';
  static const String ditolak = 'Ditolak';
  static const String diproses = 'Diproses';
  static const String perluRevisi = 'Perlu Revisi';
  static const String selesai = 'Selesai';

  /// Get all available status
  static List<String> get allStatus => [
    diajukan,
    menungguValidasi,
    disetujui,
    ditolak,
    diproses,
    perluRevisi,
    selesai,
  ];

  /// Get color for status (hex color code)
  static String getColorForStatus(String status) {
    switch (status) {
      case diajukan:
        return '#F97316'; // Orange
      case menungguValidasi:
        return '#FBBF24'; // Yellow
      case disetujui:
        return '#10B981'; // Green
      case ditolak:
        return '#EF4444'; // Red
      case diproses:
        return '#3B82F6'; // Blue
      case perluRevisi:
        return '#F59E0B'; // Amber
      case selesai:
        return '#059669'; // Emerald
      default:
        return '#6B7280'; // Gray
    }
  }

  /// Get icon for status (Material Icon name)
  static String getIconForStatus(String status) {
    switch (status) {
      case diajukan:
        return 'send';
      case menungguValidasi:
        return 'schedule';
      case disetujui:
        return 'check_circle';
      case ditolak:
        return 'cancel';
      case diproses:
        return 'settings';
      case perluRevisi:
        return 'edit';
      case selesai:
        return 'done_all';
      default:
        return 'help';
    }
  }

  /// Get display text for status
  static String getDisplayText(String status) {
    switch (status) {
      case diajukan:
        return 'Diajukan';
      case menungguValidasi:
        return 'Menunggu Validasi';
      case disetujui:
        return 'Disetujui';
      case ditolak:
        return 'Ditolak';
      case diproses:
        return 'Sedang Diproses';
      case perluRevisi:
        return 'Perlu Revisi';
      case selesai:
        return 'Selesai';
      default:
        return status;
    }
  }
}

/// Role constants for User
class UserRole {
  UserRole._();

  static const String admin = 'admin';
  static const String petugas = 'petugas';
  static const String pengguna = 'pengguna';

  /// Get all available roles
  static List<String> get allRoles => [admin, petugas, pengguna];

  /// Get display text for role
  static String getDisplayText(String role) {
    switch (role) {
      case admin:
        return 'Administrator';
      case petugas:
        return 'Petugas';
      case pengguna:
        return 'Pengguna';
      default:
        return role;
    }
  }
}

/// Item condition constants
class ItemCondition {
  ItemCondition._();

  static const String baik = 'Baik';
  static const String rusak = 'Rusak';
  static const String perluPerbaikan = 'Perlu Perbaikan';
  static const String tidakLayak = 'Tidak Layak';

  /// Get all available conditions
  static List<String> get allConditions => [
    baik,
    rusak,
    perluPerbaikan,
    tidakLayak,
  ];

  /// Get color for condition
  static String getColorForCondition(String condition) {
    switch (condition) {
      case baik:
        return '#10B981'; // Green
      case rusak:
        return '#EF4444'; // Red
      case perluPerbaikan:
        return '#F59E0B'; // Amber
      case tidakLayak:
        return '#DC2626'; // Red-700
      default:
        return '#6B7280'; // Gray
    }
  }

  /// Get icon for condition
  static String getIconForCondition(String condition) {
    switch (condition) {
      case baik:
        return 'check_circle';
      case rusak:
        return 'error';
      case perluPerbaikan:
        return 'build';
      case tidakLayak:
        return 'block';
      default:
        return 'help';
    }
  }
}

/// API endpoints - Match dengan API Web
class ApiEndpoints {
  ApiEndpoints._();

  // Auth endpoints
  static const String login = '/login';
  static const String register = '/register';
  static const String logout = '/logout';
  static const String me = '/profile';
  static const String updateProfile = '/profile';

  // Pengaduan endpoints (RESTful)
  static const String pengaduan = '/pengaduan';
  static const String pengaduanStatistics = '/pengaduan/statistics/user';

  // Lokasi endpoints
  static const String lokasi = '/lokasi';
  static const String subLokasi = '/lokasi/{id_lokasi}/sub-lokasi';
  static const String allSubLokasi = '/lokasi/sub-lokasi/all';

  // Item endpoints
  static const String item = '/item';
  static const String itemLokasi = '/item/lokasi/all';
  static const String itemSubLokasi = '/item/lokasi/{id_lokasi}/sub';

  // Temporary Item endpoints
  static const String temporaryItem = '/temporary-item';

  // Notification endpoints
  static const String notifications = '/notifications';
  static const String notificationUnreadCount = '/notifications/unread-count';
  static const String notificationRecent = '/notifications/recent';
  static const String notificationMarkAllRead = '/notifications/mark-all-read';

  // Health check
  static const String health = '/health';

  /// Get full URL for endpoint
  static String getFullUrl(String endpoint) {
    return '${AppConstants.baseUrl}$endpoint';
  }
}

/// Storage keys for local storage
class StorageKeys {
  StorageKeys._();

  static const String token = 'auth_token';
  static const String user = 'user_data';
  static const String isLoggedIn = 'is_logged_in';
  static const String lastSync = 'last_sync';
  static const String theme = 'app_theme';
  static const String language = 'app_language';
}

/// Validation constants
class ValidationRules {
  ValidationRules._();

  static const int minPasswordLength = 8;
  static const int maxPasswordLength = 32;
  static const int minUsernameLength = 4;
  static const int maxUsernameLength = 20;
  static const int maxFileSize = 5 * 1024 * 1024; // 5MB
  static const List<String> allowedImageFormats = ['jpg', 'jpeg', 'png', 'gif'];
}

/// Pagination constants
class PaginationConstants {
  PaginationConstants._();

  static const int defaultPerPage = 10;
  static const int maxPerPage = 100;
}
