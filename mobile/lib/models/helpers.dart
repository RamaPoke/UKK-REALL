import 'constants.dart';

/// Helper functions for models
///
/// This file contains utility functions for working with models

class ModelHelpers {
  ModelHelpers._();

  /// Format date to Indonesian format
  /// Example: "15 Januari 2024"
  static String formatDateIndonesian(DateTime date) {
    final months = [
      'Januari',
      'Februari',
      'Maret',
      'April',
      'Mei',
      'Juni',
      'Juli',
      'Agustus',
      'September',
      'Oktober',
      'November',
      'Desember',
    ];

    return '${date.day} ${months[date.month - 1]} ${date.year}';
  }

  /// Format date time to Indonesian format with time
  /// Example: "15 Januari 2024, 10:30"
  static String formatDateTimeIndonesian(DateTime dateTime) {
    final date = formatDateIndonesian(dateTime);
    final time =
        '${dateTime.hour.toString().padLeft(2, '0')}:${dateTime.minute.toString().padLeft(2, '0')}';
    return '$date, $time';
  }

  /// Format relative time (e.g., "2 hours ago", "3 days ago")
  static String formatRelativeTime(DateTime dateTime) {
    final now = DateTime.now();
    final difference = now.difference(dateTime);

    if (difference.inSeconds < 60) {
      return 'Baru saja';
    } else if (difference.inMinutes < 60) {
      return '${difference.inMinutes} menit yang lalu';
    } else if (difference.inHours < 24) {
      return '${difference.inHours} jam yang lalu';
    } else if (difference.inDays < 7) {
      return '${difference.inDays} hari yang lalu';
    } else if (difference.inDays < 30) {
      return '${(difference.inDays / 7).floor()} minggu yang lalu';
    } else if (difference.inDays < 365) {
      return '${(difference.inDays / 30).floor()} bulan yang lalu';
    } else {
      return '${(difference.inDays / 365).floor()} tahun yang lalu';
    }
  }

  /// Get full image URL from relative path
  static String getImageUrl(String? imagePath) {
    if (imagePath == null || imagePath.isEmpty) {
      return '${AppConstants.storageUrl}/default-image.png';
    }

    if (imagePath.startsWith('http://') || imagePath.startsWith('https://')) {
      return imagePath;
    }

    return '${AppConstants.storageUrl}/$imagePath';
  }

  /// Get initials from name (for avatar placeholder)
  /// Example: "John Doe" -> "JD"
  static String getInitials(String name) {
    if (name.isEmpty) return '?';

    final parts = name.trim().split(' ');
    if (parts.length == 1) {
      return parts[0][0].toUpperCase();
    }

    return '${parts[0][0]}${parts[parts.length - 1][0]}'.toUpperCase();
  }

  /// Truncate text with ellipsis
  static String truncateText(String text, int maxLength) {
    if (text.length <= maxLength) return text;
    return '${text.substring(0, maxLength)}...';
  }

  /// Validate email format
  static bool isValidEmail(String email) {
    final emailRegex = RegExp(
      r'^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$',
    );
    return emailRegex.hasMatch(email);
  }

  /// Validate phone number (Indonesian format)
  static bool isValidPhoneNumber(String phone) {
    final phoneRegex = RegExp(r'^(\+62|62|0)[0-9]{9,12}$');
    return phoneRegex.hasMatch(phone);
  }

  /// Format phone number to Indonesian format
  /// Example: "08123456789" -> "+62 812 3456 789"
  static String formatPhoneNumber(String phone) {
    if (phone.startsWith('0')) {
      phone = '+62${phone.substring(1)}';
    } else if (phone.startsWith('62')) {
      phone = '+$phone';
    }

    // Add spaces for readability
    if (phone.length >= 4) {
      phone = '${phone.substring(0, 3)} ${phone.substring(3)}';
    }
    if (phone.length >= 8) {
      phone = '${phone.substring(0, 8)} ${phone.substring(8)}';
    }
    if (phone.length >= 13) {
      phone = '${phone.substring(0, 13)} ${phone.substring(13)}';
    }

    return phone;
  }

  /// Get file extension from path
  static String getFileExtension(String filePath) {
    final parts = filePath.split('.');
    return parts.isNotEmpty ? parts.last.toLowerCase() : '';
  }

  /// Check if file is image based on extension
  static bool isImageFile(String filePath) {
    final extension = getFileExtension(filePath);
    return ValidationRules.allowedImageFormats.contains(extension);
  }

  /// Format file size to human readable format
  /// Example: 1024 -> "1 KB", 1048576 -> "1 MB"
  static String formatFileSize(int bytes) {
    if (bytes < 1024) {
      return '$bytes B';
    } else if (bytes < 1024 * 1024) {
      return '${(bytes / 1024).toStringAsFixed(1)} KB';
    } else if (bytes < 1024 * 1024 * 1024) {
      return '${(bytes / (1024 * 1024)).toStringAsFixed(1)} MB';
    } else {
      return '${(bytes / (1024 * 1024 * 1024)).toStringAsFixed(1)} GB';
    }
  }

  /// Calculate progress percentage
  static double calculateProgress(int current, int total) {
    if (total == 0) return 0.0;
    return (current / total * 100).clamp(0.0, 100.0);
  }

  /// Parse color from hex string
  /// Example: "#FF0000" -> Color(0xFFFF0000)
  static int parseColor(String hexColor) {
    hexColor = hexColor.replaceAll('#', '');
    if (hexColor.length == 6) {
      hexColor = 'FF$hexColor';
    }
    return int.parse(hexColor, radix: 16);
  }

  /// Generate random color (for placeholders)
  static String generateRandomColor() {
    final colors = [
      '#EF4444', // Red
      '#F59E0B', // Amber
      '#10B981', // Green
      '#3B82F6', // Blue
      '#8B5CF6', // Purple
      '#EC4899', // Pink
      '#F97316', // Orange
      '#06B6D4', // Cyan
    ];
    return colors[DateTime.now().millisecond % colors.length];
  }

  /// Check if date is today
  static bool isToday(DateTime date) {
    final now = DateTime.now();
    return date.year == now.year &&
        date.month == now.month &&
        date.day == now.day;
  }

  /// Check if date is yesterday
  static bool isYesterday(DateTime date) {
    final yesterday = DateTime.now().subtract(const Duration(days: 1));
    return date.year == yesterday.year &&
        date.month == yesterday.month &&
        date.day == yesterday.day;
  }

  /// Get smart date label (Today, Yesterday, or date)
  static String getSmartDateLabel(DateTime date) {
    if (isToday(date)) {
      return 'Hari ini';
    } else if (isYesterday(date)) {
      return 'Kemarin';
    } else {
      return formatDateIndonesian(date);
    }
  }

  /// Sanitize string (remove special characters)
  static String sanitizeString(String input) {
    return input.replaceAll(RegExp(r'[^\w\s-]'), '');
  }

  /// Convert string to slug
  /// Example: "Hello World" -> "hello-world"
  static String toSlug(String text) {
    return text
        .toLowerCase()
        .trim()
        .replaceAll(RegExp(r'\s+'), '-')
        .replaceAll(RegExp(r'[^\w-]'), '');
  }

  /// Check if string is null or empty
  static bool isNullOrEmpty(String? text) {
    return text == null || text.isEmpty;
  }

  /// Get greeting based on time of day
  static String getGreeting() {
    final hour = DateTime.now().hour;
    if (hour < 11) {
      return 'Selamat Pagi';
    } else if (hour < 15) {
      return 'Selamat Siang';
    } else if (hour < 18) {
      return 'Selamat Sore';
    } else {
      return 'Selamat Malam';
    }
  }

  /// Format currency (Indonesian Rupiah)
  /// Example: 100000 -> "Rp 100.000"
  static String formatCurrency(double amount) {
    final formatter = amount.toStringAsFixed(0);
    final parts = <String>[];
    var value = formatter;

    while (value.length > 3) {
      parts.insert(0, value.substring(value.length - 3));
      value = value.substring(0, value.length - 3);
    }
    parts.insert(0, value);

    return 'Rp ${parts.join('.')}';
  }

  /// Generate unique ID (timestamp based)
  static String generateUniqueId() {
    return DateTime.now().millisecondsSinceEpoch.toString();
  }

  /// Debounce function (useful for search)
  static Future<void> debounce(
    Function() action, {
    Duration delay = const Duration(milliseconds: 500),
  }) async {
    await Future.delayed(delay);
    action();
  }
}
