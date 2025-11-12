/// Notification model
class NotificationModel {
  final int idNotification;
  final int userId;
  final String type;
  final String title;
  final String message;
  final int? relatedId;
  final String? relatedType;
  final bool isRead;
  final DateTime? readAt;
  final DateTime createdAt;
  final DateTime updatedAt;

  NotificationModel({
    required this.idNotification,
    required this.userId,
    required this.type,
    required this.title,
    required this.message,
    this.relatedId,
    this.relatedType,
    required this.isRead,
    this.readAt,
    required this.createdAt,
    required this.updatedAt,
  });

  factory NotificationModel.fromJson(Map<String, dynamic> json) {
    return NotificationModel(
      idNotification: json['id_notification'] as int,
      userId: json['user_id'] as int,
      type: json['type'] as String,
      title: json['title'] as String,
      message: json['message'] as String,
      relatedId: json['related_id'] as int?,
      relatedType: json['related_type'] as String?,
      isRead: json['is_read'] == 1 || json['is_read'] == true,
      readAt: json['read_at'] != null ? DateTime.parse(json['read_at'] as String) : null,
      createdAt: DateTime.parse(json['created_at'] as String),
      updatedAt: DateTime.parse(json['updated_at'] as String),
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id_notification': idNotification,
      'user_id': userId,
      'type': type,
      'title': title,
      'message': message,
      'related_id': relatedId,
      'related_type': relatedType,
      'is_read': isRead,
      'read_at': readAt?.toIso8601String(),
      'created_at': createdAt.toIso8601String(),
      'updated_at': updatedAt.toIso8601String(),
    };
  }

  String getFormattedTime() {
    final now = DateTime.now();
    final difference = now.difference(createdAt);
    if (difference.inDays > 7) {
      return '${createdAt.day}/${createdAt.month}/${createdAt.year}';
    } else if (difference.inDays > 0) {
      return '${difference.inDays} hari yang lalu';
    } else if (difference.inHours > 0) {
      return '${difference.inHours} jam yang lalu';
    } else if (difference.inMinutes > 0) {
      return '${difference.inMinutes} menit yang lalu';
    } else {
      return 'Baru saja';
    }
  }

  String getIcon() {
    switch (type) {
      case 'pengaduan_created':
        return 'add_circle';
      case 'pengaduan_updated':
        return 'update';
      case 'pengaduan_processed':
        return 'settings';
      case 'pengaduan_completed':
        return 'check_circle';
      case 'pengaduan_rejected':
        return 'cancel';
      case 'temp_item_approved':
        return 'check';
      case 'temp_item_rejected':
        return 'close';
      default:
        return 'notifications';
    }
  }

  String getColor() {
    switch (type) {
      case 'pengaduan_created':
        return '#3B82F6';
      case 'pengaduan_updated':
        return '#F59E0B';
      case 'pengaduan_processed':
        return '#8B5CF6';
      case 'pengaduan_completed':
        return '#10B981';
      case 'pengaduan_rejected':
        return '#EF4444';
      case 'temp_item_approved':
        return '#10B981';
      case 'temp_item_rejected':
        return '#EF4444';
      default:
        return '#6B7280';
    }
  }
}
