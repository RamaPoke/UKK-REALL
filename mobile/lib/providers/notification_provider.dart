import 'package:flutter/foundation.dart';
import 'package:mobile/models/models.dart';
import 'package:mobile/services/services.dart';

class NotificationProvider with ChangeNotifier {
  final NotificationService _notificationService = NotificationService();

  List<NotificationModel> _notifications = [];
  int _unreadCount = 0;
  bool _isLoading = false;
  String? _errorMessage;
  int _currentPage = 1;
  bool _hasMore = true;

  // Getters
  List<NotificationModel> get notifications => _notifications;
  int get unreadCount => _unreadCount;
  bool get isLoading => _isLoading;
  String? get errorMessage => _errorMessage;
  bool get hasMore => _hasMore;

  // Load notifications (with pagination)
  Future<void> loadNotifications({bool refresh = false}) async {
    if (_isLoading) return;

    if (refresh) {
      _currentPage = 1;
      _notifications = [];
      _hasMore = true;
    }

    try {
      _isLoading = true;
      _errorMessage = null;
      notifyListeners();

      final result = await _notificationService.getNotifications(
        page: _currentPage,
      );

      final newNotifications = result['data'] as List;
      final pagination = result['pagination'] as Map<String, dynamic>;

      if (refresh) {
        _notifications = newNotifications.cast<NotificationModel>();
      } else {
        _notifications.addAll(newNotifications.cast<NotificationModel>());
      }

      _currentPage = pagination['current_page'] as int;
      final lastPage = pagination['last_page'] as int;
      _hasMore = _currentPage < lastPage;

      _isLoading = false;
      notifyListeners();
    } catch (e) {
      _errorMessage = e.toString();
      _isLoading = false;
      notifyListeners();
    }
  }

  // Load next page (for infinite scroll)
  Future<void> loadNextPage() async {
    if (_hasMore && !_isLoading) {
      _currentPage++;
      await loadNotifications();
    }
  }

  // Load unread count
  Future<void> loadUnreadCount() async {
    try {
      _unreadCount = await _notificationService.getUnreadCount();
      notifyListeners();
    } catch (e) {
      debugPrint('Error loading unread count: $e');
    }
  }

  // Mark a notification as read
  Future<void> markAsRead(int notificationId) async {
    try {
      final updatedNotification =
          await _notificationService.markAsRead(notificationId);

      final index = _notifications
          .indexWhere((n) => n.idNotification == notificationId);
      if (index != -1 && !_notifications[index].isRead) {
        _notifications[index] = updatedNotification;
        _unreadCount = (_unreadCount - 1).clamp(0, 999);
        notifyListeners();
      }
    } catch (e) {
      debugPrint('Error marking notification as read: $e');
    }
  }

  // Mark all notifications as read
  Future<void> markAllAsRead() async {
    try {
      await _notificationService.markAllAsRead();

      _notifications = _notifications.map((n) {
        return NotificationModel(
          idNotification: n.idNotification,
          userId: n.userId,
          type: n.type,
          title: n.title,
          message: n.message,
          relatedId: n.relatedId,
          relatedType: n.relatedType,
          isRead: true,
          readAt: DateTime.now(),
          createdAt: n.createdAt,
          updatedAt: n.updatedAt,
        );
      }).toList();

      _unreadCount = 0;
      notifyListeners();
    } catch (e) {
      debugPrint('Error marking all as read: $e');
    }
  }

  // Delete a notification
  Future<void> deleteNotification(int notificationId) async {
    try {
      await _notificationService.deleteNotification(notificationId);
      _notifications.removeWhere((n) => n.idNotification == notificationId);
      notifyListeners();
      await loadUnreadCount();
    } catch (e) {
      debugPrint('Error deleting notification: $e');
    }
  }

  // Clear error message
  void clearError() {
    _errorMessage = null;
    notifyListeners();
  }
}
