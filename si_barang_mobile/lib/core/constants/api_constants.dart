import 'dart:io' show Platform;
import 'package:flutter/foundation.dart' show kIsWeb;

class ApiConstants {
  /// Mendapatkan Base URL secara dinamis berdasarkan platform (Web / Emulator Android / dsb)
  static String get baseUrl {
    // 1. Jika dijalankan di Web (misal Chrome)
    if (kIsWeb) {
      // Karena server Laravel jalan di 127.0.0.1:8000
      return 'http://127.0.0.1:8000/api/v1';
    } 
    // 2. Jika dijalankan di Emulator Android, local address adalah 10.0.2.2
    else if (Platform.isAndroid) {
      return 'http://10.0.2.2:8000/api/v1';
    } 
    // 3. Fallback (iOS emulator atau device asli yang berada di network sama)
    // NOTE: Untuk device asli, ganti IP ini dengan IP Local PC Anda (misal 192.168.1.x)
    else {
      return 'http://127.0.0.1:8000/api/v1';
    }
  }

  // Endpoints
  static const String login = '/auth/login';
  static const String logout = '/auth/logout';
  static const String me = '/auth/me';
  
  static const String kategori = '/kategori';
  static const String barang = '/barang';
}
