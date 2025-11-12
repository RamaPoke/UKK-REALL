// Environment Configuration
//
// Gunakan file ini untuk mengganti konfigurasi URL berdasarkan environment

/// Environment configuration class for managing API endpoints
class Environment {
  Environment._();

  /// Current environment
  /// Ubah ke: development, staging, atau production
  static const String current = 'development';

  /// Get base URL based on environment
  static String get baseUrl {
    switch (current) {
      case 'development':
        return developmentConfig.baseUrl;
      case 'staging':
        return stagingConfig.baseUrl;
      case 'production':
        return productionConfig.baseUrl;
      default:
        return developmentConfig.baseUrl;
    }
  }

  /// Get storage URL based on environment
  static String get storageUrl {
    switch (current) {
      case 'development':
        return developmentConfig.storageUrl;
      case 'staging':
        return stagingConfig.storageUrl;
      case 'production':
        return productionConfig.storageUrl;
      default:
        return developmentConfig.storageUrl;
    }
  }

  /// Development configuration
  static const EnvironmentConfig developmentConfig = EnvironmentConfig(
    // PILIH SALAH SATU sesuai device:
    // baseUrl: 'http://10.0.2.2:8000/api', // Android Emulator
    baseUrl: 'http://localhost:8000/api', // Chrome/Web/iOS Simulator
    // baseUrl: 'http://192.168.1.5:8000/api', // Real Device (ganti dengan IP Anda)

    // storageUrl: 'http://10.0.2.2:8000/storage',
    storageUrl: 'http://localhost:8000/storage',

    // storageUrl: 'http://192.168.1.5:8000/storage',
    enableLogging: true,
  );

  /// Staging configuration
  static const EnvironmentConfig stagingConfig = EnvironmentConfig(
    baseUrl: 'https://staging-api.yourdomain.com/api',
    storageUrl: 'https://staging-api.yourdomain.com/storage',
    enableLogging: true,
  );

  /// Production configuration
  static const EnvironmentConfig productionConfig = EnvironmentConfig(
    baseUrl: 'https://api.yourdomain.com/api',
    storageUrl: 'https://api.yourdomain.com/storage',
    enableLogging: false,
  );
}

/// Configuration class
class EnvironmentConfig {
  final String baseUrl;
  final String storageUrl;
  final bool enableLogging;

  const EnvironmentConfig({
    required this.baseUrl,
    required this.storageUrl,
    this.enableLogging = false,
  });
}

/// Helper untuk mendapatkan IP komputer (cara manual)
/// 
/// CARA MENDAPATKAN IP KOMPUTER:
/// 
/// Windows:
/// 1. Buka Command Prompt (cmd)
/// 2. Ketik: ipconfig
/// 3. Lihat "IPv4 Address" di bagian "Wireless LAN adapter Wi-Fi" atau "Ethernet adapter"
/// 4. Contoh: 192.168.1.5
/// 
/// Mac/Linux:
/// 1. Buka Terminal
/// 2. Ketik: ifconfig (Mac) atau ip addr (Linux)
/// 3. Lihat IP address di bagian "en0" (Wi-Fi) atau "eth0" (Ethernet)
/// 4. Contoh: 192.168.1.5
/// 
/// Setelah dapat IP, ganti:
/// baseUrl: 'http://192.168.1.5:8000/api'
/// storageUrl: 'http://192.168.1.5:8000/storage'
