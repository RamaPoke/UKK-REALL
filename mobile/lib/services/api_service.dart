import 'dart:convert';
import 'package:flutter/foundation.dart' show kIsWeb;
import 'package:http/http.dart' as http;
import '../models/models.dart';
import '../config/environment.dart';

/// Base API Service untuk HTTP requests
class ApiService {
  // Singleton pattern
  static final ApiService _instance = ApiService._internal();
  factory ApiService() => _instance;
  ApiService._internal();

  String? _token;

  /// Set token untuk authentication
  void setToken(String? token) {
    _token = token;
  }

  /// Get current token
  String? get token => _token;

  /// Check if user is logged in
  bool get isLoggedIn => _token != null;

  /// Clear token (logout)
  void clearToken() {
    _token = null;
  }

  /// Get headers untuk request
  Map<String, String> _getHeaders({bool isMultipart = false}) {
    final headers = <String, String>{'Accept': 'application/json'};

    if (!isMultipart) {
      headers['Content-Type'] = 'application/json';
    }

    if (_token != null) {
      headers['Authorization'] = 'Bearer $_token';
    }

    return headers;
  }

  /// GET request
  Future<Map<String, dynamic>> get(String endpoint) async {
    try {
      final url = Uri.parse('${AppConstants.baseUrl}$endpoint');

      if (Environment.developmentConfig.enableLogging) {
        print('GET: $url');
      }

      final response = await http.get(url, headers: _getHeaders());

      if (Environment.developmentConfig.enableLogging) {
        print('Response: ${response.statusCode}');
        print('Body: ${response.body}');
      }

      return _handleResponse(response);
    } catch (e) {
      throw _handleError(e);
    }
  }

  /// POST request
  Future<Map<String, dynamic>> post(
    String endpoint,
    Map<String, dynamic> data,
  ) async {
    try {
      final url = Uri.parse('${AppConstants.baseUrl}$endpoint');

      if (Environment.developmentConfig.enableLogging) {
        print('POST: $url');
        print('Data: ${jsonEncode(data)}');
      }

      final response = await http.post(
        url,
        headers: _getHeaders(),
        body: jsonEncode(data),
      );

      if (Environment.developmentConfig.enableLogging) {
        print('Response: ${response.statusCode}');
        // Don't print full body - can be very long
        // print('Body: ${response.body}');
      }

      return _handleResponse(response);
    } catch (e) {
      throw _handleError(e);
    }
  }

  /// PUT request
  Future<Map<String, dynamic>> put(
    String endpoint,
    Map<String, dynamic> data,
  ) async {
    try {
      final url = Uri.parse('${AppConstants.baseUrl}$endpoint');

      if (Environment.developmentConfig.enableLogging) {
        print('PUT: $url');
        print('Data: ${jsonEncode(data)}');
      }

      final response = await http.put(
        url,
        headers: _getHeaders(),
        body: jsonEncode(data),
      );

      if (Environment.developmentConfig.enableLogging) {
        print('Response: ${response.statusCode}');
        print('Body: ${response.body}');
      }

      return _handleResponse(response);
    } catch (e) {
      throw _handleError(e);
    }
  }

  /// DELETE request
  Future<Map<String, dynamic>> delete(String endpoint) async {
    try {
      final url = Uri.parse('${AppConstants.baseUrl}$endpoint');

      if (Environment.developmentConfig.enableLogging) {
        print('DELETE: $url');
      }

      final response = await http.delete(url, headers: _getHeaders());

      if (Environment.developmentConfig.enableLogging) {
        print('Response: ${response.statusCode}');
        print('Body: ${response.body}');
      }

      return _handleResponse(response);
    } catch (e) {
      throw _handleError(e);
    }
  }

  /// POST with multipart (untuk upload file)
  ///
  /// - files: Map with fieldName as key and filePath or XFile as value
  Future<Map<String, dynamic>> postMultipart(
    String endpoint,
    Map<String, String> fields,
    Map<String, dynamic>
    files, // key: field name, value: file path (String) or XFile
  ) async {
    try {
      final url = Uri.parse('${AppConstants.baseUrl}$endpoint');

      if (Environment.developmentConfig.enableLogging) {
        print('POST MULTIPART: $url');
        print('Fields: $fields');
        print('Files: $files');
      }

      final request = http.MultipartRequest('POST', url);
      request.headers.addAll(_getHeaders(isMultipart: true));
      request.fields.addAll(fields);

      // Add files
      for (var entry in files.entries) {
        final fieldName = entry.key;
        final fileValue = entry.value;

        if (fileValue is String) {
          // Legacy: file path as String
          if (kIsWeb) {
            throw Exception(
              'Cannot use file path on Web platform. Use XFile instead.',
            );
          }
          final file = await http.MultipartFile.fromPath(fieldName, fileValue);
          request.files.add(file);
        } else {
          // XFile or dynamic - read as bytes (Web compatible)
          final bytes = await fileValue.readAsBytes();
          final fileName = fileValue.name ?? 'file';
          final file = http.MultipartFile.fromBytes(
            fieldName,
            bytes,
            filename: fileName,
          );
          request.files.add(file);
        }
      }

      final streamedResponse = await request.send();
      final response = await http.Response.fromStream(streamedResponse);

      if (Environment.developmentConfig.enableLogging) {
        print('Response: ${response.statusCode}');
        print('Body: ${response.body}');
      }

      return _handleResponse(response);
    } catch (e) {
      throw _handleError(e);
    }
  }

  /// PUT with multipart (untuk update dengan file)
  ///
  /// - files: Map with fieldName as key and filePath or XFile as value
  Future<Map<String, dynamic>> putMultipart(
    String endpoint,
    Map<String, String> fields,
    Map<String, dynamic>
    files, // key: field name, value: file path (String) or XFile
  ) async {
    try {
      final url = Uri.parse('${AppConstants.baseUrl}$endpoint');

      if (Environment.developmentConfig.enableLogging) {
        print('PUT MULTIPART: $url');
        print('Fields: $fields');
        print('Files: $files');
      }

      // Laravel workaround: use POST with _method=PUT
      final request = http.MultipartRequest('POST', url);
      request.headers.addAll(_getHeaders(isMultipart: true));
      request.fields.addAll(fields);
      request.fields['_method'] = 'PUT'; // Laravel method spoofing

      // Add files
      for (var entry in files.entries) {
        final fieldName = entry.key;
        final fileValue = entry.value;

        if (fileValue is String) {
          // Legacy: file path as String
          if (kIsWeb) {
            throw Exception(
              'Cannot use file path on Web platform. Use XFile instead.',
            );
          }
          final file = await http.MultipartFile.fromPath(fieldName, fileValue);
          request.files.add(file);
        } else {
          // XFile or dynamic - read as bytes (Web compatible)
          final bytes = await fileValue.readAsBytes();
          final fileName = fileValue.name ?? 'file';
          final file = http.MultipartFile.fromBytes(
            fieldName,
            bytes,
            filename: fileName,
          );
          request.files.add(file);
        }
      }

      final streamedResponse = await request.send();
      final response = await http.Response.fromStream(streamedResponse);

      if (Environment.developmentConfig.enableLogging) {
        print('Response: ${response.statusCode}');
        print('Body: ${response.body}');
      }

      return _handleResponse(response);
    } catch (e) {
      throw _handleError(e);
    }
  }

  /// Handle HTTP response
  Map<String, dynamic> _handleResponse(http.Response response) {
    if (response.statusCode >= 200 && response.statusCode < 300) {
      if (response.body.isEmpty) {
        return {'success': true, 'message': 'Success'};
      }

      try {
        // Parse JSON
        final decoded = jsonDecode(response.body);

        // Handle array response: [{...}] -> {...}
        if (decoded is List) {
          if (decoded.isEmpty) {
            return {'success': false, 'message': 'Empty response'};
          }

          final firstElement = decoded[0];
          if (firstElement is Map<String, dynamic>) {
            return firstElement;
          }

          throw FormatException(
            'Invalid array element type: ${firstElement.runtimeType}',
          );
        }

        // Handle object response: {...}
        if (decoded is Map<String, dynamic>) {
          return decoded;
        }

        throw FormatException('Invalid response type: ${decoded.runtimeType}');
      } catch (e) {
        if (Environment.developmentConfig.enableLogging) {
          print('❌ JSON Parse Error: $e');
          print('Body type: ${response.body.runtimeType}');
          print(
            'Body starts with: ${response.body.substring(0, response.body.length > 100 ? 100 : response.body.length)}',
          );
        }
        rethrow;
      }
    } else if (response.statusCode == 401) {
      // Unauthorized - clear token
      clearToken();
      throw ApiException('Unauthorized. Please login again.', 401);
    } else if (response.statusCode == 422) {
      // Validation error
      final decoded = jsonDecode(response.body);
      final body = decoded is List ? decoded.first : decoded;
      throw ValidationException(
        body['message'] as String? ?? 'Validation failed',
        body['errors'] as Map<String, dynamic>?,
      );
    } else {
      final decoded = response.body.isNotEmpty
          ? jsonDecode(response.body)
          : <String, dynamic>{};
      final body = decoded is List && decoded.isNotEmpty
          ? decoded.first
          : decoded;

      throw ApiException(
        body['message'] as String? ?? 'Request failed',
        response.statusCode,
      );
    }
  }

  /// Handle errors
  Exception _handleError(dynamic error) {
    if (error is ApiException) {
      return error;
    } else if (error is ValidationException) {
      return error;
    } else {
      return ApiException('Network error: ${error.toString()}', 0);
    }
  }
}

/// API Exception
class ApiException implements Exception {
  final String message;
  final int statusCode;

  ApiException(this.message, this.statusCode);

  @override
  String toString() => message;
}

/// Validation Exception
class ValidationException implements Exception {
  final String message;
  final Map<String, dynamic>? errors;

  ValidationException(this.message, this.errors);

  @override
  String toString() {
    if (errors != null) {
      final errorMessages = errors!.entries
          .map((e) => '${e.key}: ${e.value}')
          .join(', ');
      return '$message ($errorMessages)';
    }
    return message;
  }

  /// Get first error message
  String? getFirstError() {
    if (errors == null || errors!.isEmpty) return null;
    final firstError = errors!.values.first;
    if (firstError is List) {
      return firstError.first.toString();
    }
    return firstError.toString();
  }
}
