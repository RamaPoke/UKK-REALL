import '../models/models.dart';
import 'api_service.dart';

/// Authentication Service
class AuthService {
  final ApiService _apiService = ApiService();

  /// Login
  Future<AuthResponse> login({
    required String username,
    required String password,
  }) async {
    try {
      final response = await _apiService.post(ApiEndpoints.login, {
        'email':
            username, // Laravel expects 'email' field but accepts email or username
        'password': password,
      });

      // Laravel response: { "success": true, "data": { "user": {...}, "token": "...", "token_type": "Bearer" } }
      // Extract data object
      final data = response['data'] as Map<String, dynamic>;
      final authResponse = AuthResponse.fromJson(data);

      // Save token
      _apiService.setToken(authResponse.token);

      return authResponse;
    } catch (e) {
      rethrow;
    }
  }

  /// Register
  Future<AuthResponse> register({
    required String name,
    required String username,
    required String email,
    required String password,
    required String passwordConfirmation,
  }) async {
    try {
      final response = await _apiService.post(ApiEndpoints.register, {
        'name': name,
        'username': username,
        'email': email,
        'password': password,
        'password_confirmation': passwordConfirmation,
      });

      // Laravel response: { "success": true, "data": { "user": {...}, "token": "...", "token_type": "Bearer" } }
      // Extract data object
      final data = response['data'] as Map<String, dynamic>;
      final authResponse = AuthResponse.fromJson(data);

      // Save token
      _apiService.setToken(authResponse.token);

      return authResponse;
    } catch (e) {
      rethrow;
    }
  }

  /// Logout
  Future<void> logout() async {
    try {
      await _apiService.post(ApiEndpoints.logout, {});
    } finally {
      // Clear token even if request fails
      _apiService.clearToken();
    }
  }

  /// Get current user
  Future<User> me() async {
    try {
      final response = await _apiService.get(ApiEndpoints.me);
      return User.fromJson(response['data'] as Map<String, dynamic>);
    } catch (e) {
      rethrow;
    }
  }

  /// Update user profile
  Future<User> updateProfile({
    String? name,
    String? username,
    String? email,
    String? nomorIdentitas,
    String? noTelp,
    String? password,
  }) async {
    try {
      final data = <String, dynamic>{};

      if (name != null) data['name'] = name;
      if (username != null) data['username'] = username;
      if (email != null) data['email'] = email;
      if (nomorIdentitas != null) data['nomor_identitas'] = nomorIdentitas;
      if (noTelp != null) data['no_telp'] = noTelp;
      if (password != null) data['password'] = password;

      final response = await _apiService.put(ApiEndpoints.updateProfile, data);

      return User.fromJson(response['data'] as Map<String, dynamic>);
    } catch (e) {
      rethrow;
    }
  }

  /// Check if user is logged in
  bool get isLoggedIn => _apiService.token != null;

  /// Get current token
  String? get token => _apiService.token;
}
