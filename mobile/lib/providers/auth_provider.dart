import 'package:flutter/foundation.dart';
import 'package:mobile/models/models.dart';
import 'package:mobile/services/services.dart';

enum AuthStatus { initial, loading, authenticated, unauthenticated, error }

class AuthProvider with ChangeNotifier {
  final ApiService _apiService = ApiService();
  final AuthService _authService = AuthService();

  AuthStatus _status = AuthStatus.initial;
  User? _user;
  String? _errorMessage;
  bool _isLoading = false;

  // Getters
  AuthStatus get status => _status;
  User? get user => _user;
  String? get errorMessage => _errorMessage;
  bool get isLoading => _isLoading;
  bool get isAuthenticated => _status == AuthStatus.authenticated;
  bool get isAdmin => _user?.isAdmin ?? false;
  bool get isPetugas => _user?.isPetugas ?? false;
  bool get isPengguna => _user?.isPengguna ?? false;

  /// Initialize - check if user already logged in
  Future<void> initialize() async {
    try {
      _status = AuthStatus.loading;
      notifyListeners();

      if (_apiService.isLoggedIn) {
        final response = await _apiService.get(ApiEndpoints.me);
        _user = User.fromJson(response['data'] as Map<String, dynamic>);
        _status = AuthStatus.authenticated;
        _errorMessage = null;
      } else {
        _status = AuthStatus.unauthenticated;
      }
    } catch (e) {
      debugPrint('Initialize error: $e');
      _status = AuthStatus.unauthenticated;
      _errorMessage = null; // Don't show error on initialization
    } finally {
      notifyListeners();
    }
  }

  /// Login
  Future<bool> login({required String email, required String password}) async {
    try {
      _setLoading(true);
      _errorMessage = null;

      debugPrint('🔐 AuthProvider: Starting login...');
      final response = await _apiService.post(ApiEndpoints.login, {
        'email':
            email, // Backend expects 'email' field (can be username or email)
        'password': password,
      });

      debugPrint('✅ AuthProvider: Login successful');

      // Backend returns: {success, message, data: {user, token, token_type}}
      final data = response['data'] as Map<String, dynamic>;
      final authResponse = AuthResponse.fromJson(data);

      // Save token
      _apiService.setToken(authResponse.token);

      _user = authResponse.user;
      _status = AuthStatus.authenticated;
      _setLoading(false);

      debugPrint('✅ AuthProvider: State updated, returning true');
      return true;
    } on ValidationException catch (e) {
      debugPrint('❌ AuthProvider: Validation error - ${e.getFirstError()}');
      _errorMessage = e.getFirstError() ?? 'Validation error';
      _status = AuthStatus.error;
      _setLoading(false);
      return false;
    } on ApiException catch (e) {
      debugPrint('❌ AuthProvider: API error - ${e.message}');
      _errorMessage = e.message;
      _status = AuthStatus.error;
      _setLoading(false);
      return false;
    } catch (e) {
      debugPrint('❌ AuthProvider: Unknown error - $e');
      _errorMessage = 'Login gagal: $e';
      _status = AuthStatus.error;
      _setLoading(false);
      return false;
    }
  }

  /// Register
  Future<bool> register({
    required String name,
    required String username,
    required String email,
    required String password,
  }) async {
    try {
      _setLoading(true);
      _errorMessage = null;

      debugPrint('🔐 AuthProvider: Starting registration...');
      final response = await _apiService.post(ApiEndpoints.register, {
        'name': name,
        'username': username,
        'email': email,
        'password': password,
      });

      debugPrint('✅ AuthProvider: Registration successful');
      debugPrint('🔍 Full response: $response');
      debugPrint('🔍 Response type: ${response.runtimeType}');
      debugPrint('🔍 Response keys: ${response.keys}');

      // Backend returns: {success, message, data: {user, token, token_type}}
      final data = response['data'] as Map<String, dynamic>;
      debugPrint('🔍 Data object: $data');
      debugPrint('🔍 Data keys: ${data.keys}');

      final authResponse = AuthResponse.fromJson(data);

      // Save token
      _apiService.setToken(authResponse.token);

      _user = authResponse.user;
      _status = AuthStatus.authenticated;
      _setLoading(false);

      return true;
    } on ValidationException catch (e) {
      debugPrint('❌ AuthProvider: Validation error - ${e.getFirstError()}');
      _errorMessage = e.getFirstError() ?? 'Validation error';
      _status = AuthStatus.error;
      _setLoading(false);
      return false;
    } on ApiException catch (e) {
      debugPrint('❌ AuthProvider: API error - ${e.message}');
      _errorMessage = e.message;
      _status = AuthStatus.error;
      _setLoading(false);
      return false;
    } catch (e) {
      debugPrint('❌ AuthProvider: Unknown error - $e');
      _errorMessage = 'Register gagal: $e';
      _status = AuthStatus.error;
      _setLoading(false);
      return false;
    }
  }

  /// Logout
  Future<void> logout() async {
    try {
      await _apiService.post(ApiEndpoints.logout, {});
    } catch (e) {
      debugPrint('Logout error: $e');
    } finally {
      _apiService.clearToken();
      _user = null;
      _status = AuthStatus.unauthenticated;
      _errorMessage = null;
      notifyListeners();
    }
  }

  /// Refresh user data
  Future<void> refreshUser() async {
    if (!_apiService.isLoggedIn) return;

    try {
      final response = await _apiService.get(ApiEndpoints.me);
      _user = User.fromJson(response['data'] as Map<String, dynamic>);
      notifyListeners();
    } catch (e) {
      debugPrint('Refresh user error: $e');
    }
  }

  /// Update profile
  Future<bool> updateProfile({
    String? name,
    String? username,
    String? email,
    String? nomorIdentitas,
    String? noTelp,
    String? password,
  }) async {
    try {
      _setLoading(true);
      _errorMessage = null;

      final updatedUser = await _authService.updateProfile(
        name: name,
        username: username,
        email: email,
        nomorIdentitas: nomorIdentitas,
        noTelp: noTelp,
        password: password,
      );

      _user = updatedUser;
      _setLoading(false);
      return true;
    } on ValidationException catch (e) {
      _errorMessage = e.getFirstError() ?? 'Validation error';
      _setLoading(false);
      return false;
    } on ApiException catch (e) {
      _errorMessage = e.message;
      _setLoading(false);
      return false;
    } catch (e) {
      _errorMessage = 'Update profile gagal: $e';
      _setLoading(false);
      return false;
    }
  }

  /// Clear error
  void clearError() {
    _errorMessage = null;
    if (_status == AuthStatus.error) {
      _status = _apiService.isLoggedIn
          ? AuthStatus.authenticated
          : AuthStatus.unauthenticated;
    }
    notifyListeners();
  }

  void _setLoading(bool value) {
    _isLoading = value;
    notifyListeners();
  }
}
