class User {
  final int id;
  final String name;
  final String username;
  final String email;
  final String role;
  final DateTime createdAt;
  final DateTime updatedAt;
  final Petugas? petugas;

  User({
    required this.id,
    required this.name,
    required this.username,
    required this.email,
    required this.role,
    required this.createdAt,
    required this.updatedAt,
    this.petugas,
  });

  factory User.fromJson(Map<String, dynamic> json) {
    // Debug logging
    print('🔍 User.fromJson - Input: $json');
    print(
      '🔍 created_at: ${json['created_at']} (${json['created_at']?.runtimeType})',
    );
    print(
      '🔍 updated_at: ${json['updated_at']} (${json['updated_at']?.runtimeType})',
    );

    return User(
      id: json['id'] as int,
      name: json['name'] as String,
      username: json['username'] as String,
      email: json['email'] as String,
      role: json['role'] as String? ?? 'pengguna',
      createdAt: json['created_at'] is String
          ? DateTime.parse(json['created_at'])
          : DateTime.now(),
      updatedAt: json['updated_at'] is String
          ? DateTime.parse(json['updated_at'])
          : DateTime.now(),
      petugas: json['petugas'] != null
          ? Petugas.fromJson(json['petugas'] as Map<String, dynamic>)
          : null,
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'name': name,
      'username': username,
      'email': email,
      'role': role,
      'created_at': createdAt.toIso8601String(),
      'updated_at': updatedAt.toIso8601String(),
      'petugas': petugas?.toJson(),
    };
  }

  bool get isAdmin => role == 'admin';
  bool get isPetugas => role == 'petugas';
  bool get isPengguna => role == 'pengguna';

  User copyWith({
    int? id,
    String? name,
    String? username,
    String? email,
    String? role,
    DateTime? createdAt,
    DateTime? updatedAt,
    Petugas? petugas,
  }) {
    return User(
      id: id ?? this.id,
      name: name ?? this.name,
      username: username ?? this.username,
      email: email ?? this.email,
      role: role ?? this.role,
      createdAt: createdAt ?? this.createdAt,
      updatedAt: updatedAt ?? this.updatedAt,
      petugas: petugas ?? this.petugas,
    );
  }
}

class Petugas {
  final int idPetugas;
  final int userId;
  final String? nip;
  final String nama;
  final String? telp;
  final DateTime createdAt;
  final DateTime updatedAt;

  Petugas({
    required this.idPetugas,
    required this.userId,
    this.nip,
    required this.nama,
    this.telp,
    required this.createdAt,
    required this.updatedAt,
  });

  factory Petugas.fromJson(Map<String, dynamic> json) {
    return Petugas(
      idPetugas: json['id_petugas'] as int,
      userId: json['user_id'] as int,
      nip: json['nip'] as String?,
      nama: json['nama'] as String,
      telp: json['telp'] as String?,
      createdAt: DateTime.parse(json['created_at']),
      updatedAt: DateTime.parse(json['updated_at']),
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id_petugas': idPetugas,
      'user_id': userId,
      'nip': nip,
      'nama': nama,
      'telp': telp,
      'created_at': createdAt.toIso8601String(),
      'updated_at': updatedAt.toIso8601String(),
    };
  }
}
