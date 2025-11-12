import 'package:mobile/models/models.dart';
import 'api_service.dart';

class NotificationService {
  final ApiService _apiService = ApiService();

  /// Get all notifications with pagination
  Future<Map<String, dynamic>> getNotifications({
    int page = 1,
    int perPage = 20,
  }) async {
    try {
      final response = await _apiService.get(
        '/notifications?page=$page&per_page=$perPage',
      );

      final notifications = (response['data'] as List)
          .map((json) => NotificationModel.fromJson(json))
          .toList();

      return {
        'data': notifications,
        'pagination': response['pagination'] ?? {},
      };
    } catch (e) {
      throw Exception('Failed to load notifications: $e');
    }
  }

  /// Get recent notifications (last 5)
  Future<List<NotificationModel>> getRecentNotifications() async {
    try {
      final response = await _apiService.get('/notifications/recent');

      return (response['data'] as List)
          .map((json) => NotificationModel.fromJson(json))
          .toList();
    } catch (e) {
      throw Exception('Failed to load recent notifications: $e');
    }
  }

  /// Get unread notification count
  Future<int> getUnreadCount() async {
    try {
      final response = await _apiService.get('/notifications/unread-count');
      return response['data']['unread_count'] as int? ?? 0;
    } catch (e) {
      throw Exception('Failed to get unread count: $e');
    }
  }

  /// Mark notification as read
  Future<NotificationModel> markAsRead(int notificationId) async {
    try {
      final response = await _apiService.post(
        '/notifications/$notificationId/read',
        {},
      );

      return NotificationModel.fromJson(response['data']);
    } catch (e) {
      throw Exception('Failed to mark as read: $e');
    }
  }

  /// Mark all notifications as read
  Future<void> markAllAsRead() async {
    try {
      await _apiService.post('/notifications/read-all', {});
    } catch (e) {
      throw Exception('Failed to mark all as read: $e');
    }
  }

  /// Delete notification
  Future<void> deleteNotification(int notificationId) async {
    try {
      await _apiService.delete('/notifications/$notificationId');
    } catch (e) {
      throw Exception('Failed to delete notification: $e');
    }
  }
}
