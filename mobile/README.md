# 📱 Mobile App - Sistem Pengaduan

Flutter mobile application untuk sistem pengaduan yang terhubung langsung ke Laravel backend.

---

## ✅ **Status: READY TO USE**

Semua komponen sudah dibuat dan siap digunakan:

- ✅ Models & Constants
- ✅ Services (API Connection)
- ✅ Providers (State Management)
- ✅ Screens (Login, Home, Create, Detail)
- ✅ Widgets (Reusable Components)

---

## 🚀 **Quick Start**

### **1. Install Dependencies**

```bash
cd "d:\Laravel\UKK REALL\mobile"
flutter pub get
```

### **2. Start Laravel Backend**

```bash
cd "d:\Laravel\UKK REALL\ukkreal"
php artisan serve
```

### **3. Run Flutter App**

```bash
flutter run
```

Pilih device:

- **Chrome** - untuk testing di browser
- **Android Emulator** - untuk testing Android
- **Windows** - untuk testing desktop

---

## 📂 **Struktur Aplikasi**

```
lib/
├── main.dart                    # Entry point & routing
├── config/
│   └── environment.dart         # API URL configuration
├── models/
│   ├── user.dart                # User & Petugas model
│   ├── pengaduan.dart           # Pengaduan model
│   ├── lokasi.dart              # Lokasi & SubLokasi model
│   ├── item.dart                # Item model
│   ├── notification.dart        # Notification model
│   ├── auth_response.dart       # API response models
│   ├── constants.dart           # App constants
│   ├── helpers.dart             # Helper functions
│   └── models.dart              # Export all models
├── services/
│   ├── api_service.dart         # Base HTTP service
│   ├── auth_service.dart        # Authentication
│   ├── pengaduan_service.dart   # Pengaduan CRUD
│   ├── notification_service.dart # Notifications
│   ├── lokasi_service.dart      # Lokasi & Items
│   └── services.dart            # Export all services
├── providers/
│   ├── auth_provider.dart       # Auth state management
│   ├── pengaduan_provider.dart  # Pengaduan state management
│   └── providers.dart           # Export all providers
├── screens/
│   ├── login_screen.dart        # Login page
│   ├── home_screen.dart         # List pengaduan
│   ├── create_pengaduan_screen.dart  # Create form
│   ├── detail_pengaduan_screen.dart  # Detail & update
│   └── screens.dart             # Export all screens
└── widgets/
    ├── pengaduan_card.dart      # PengaduanCard, StatusChip, LoadingButton
    └── widgets.dart             # Export all widgets
```

---

## 🔐 **Authentication**

### **Login Credentials (Default)**

| Role     | Username | Password |
| -------- | -------- | -------- |
| Admin    | admin    | password |
| Petugas  | petugas  | password |
| Pengguna | pengguna | password |

_Sesuaikan dengan data di database Laravel Anda_

---

## 🎨 **Fitur Aplikasi**

### **1. Splash Screen**

- Auto-check authentication
- Redirect ke Login atau Home

### **2. Login Screen**

- Form username & password
- Validation
- Error handling
- Loading state

### **3. Home Screen**

**Untuk Pengguna:**

- List pengaduan saya
- Filter by status
- Pull to refresh
- Floating button "Buat Pengaduan"

**Untuk Petugas/Admin:**

- List semua pengaduan
- Filter by status (dropdown)
- Pull to refresh
- Tap card untuk detail

### **4. Create Pengaduan Screen**

- Form: Nama, Deskripsi, Deskripsi Masalah
- Text field: Lokasi manual
- Dropdown: Lokasi → Sub Lokasi → Item
- Upload foto (Camera/Gallery)
- Preview & edit foto
- Submit button dengan loading

### **5. Detail Pengaduan Screen**

- View all details
- Show foto (jika ada)
- Timeline information
- Petugas info
- Saran petugas

**Untuk Petugas/Admin:**

- Update status dengan FilterChip
- Confirmation dialog

**Untuk Pengguna:**

- Delete pengaduan
- Confirmation dialog

---

## 🎉 **App is Ready!**

Aplikasi sudah lengkap dan siap digunakan. Untuk dokumentasi detail, lihat:

- **Services**: `lib/services/README.md`
- **Models**: Inline documentation di masing-masing file

**Tinggal jalankan dan test!** 🚀
