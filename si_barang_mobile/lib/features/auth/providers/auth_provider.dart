import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:dio/dio.dart';
import '../../../core/network/api_client.dart';
import '../../../core/constants/api_constants.dart';

// State Enum
enum AuthStatus { initial, authenticated, unauthenticated, loading }

// State Class
class AuthState {
  final AuthStatus status;
  final String? error;

  AuthState({required this.status, this.error});
}

// Auth Notifier
class AuthNotifier extends Notifier<AuthState> {
  @override
  AuthState build() {
    checkAuth();
    return AuthState(status: AuthStatus.loading);
  }

  Future<void> checkAuth() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final token = prefs.getString('auth_token');
      if (token != null) {
        state = AuthState(status: AuthStatus.authenticated);
      } else {
        state = AuthState(status: AuthStatus.unauthenticated);
      }
    } catch (e) {
      state = AuthState(status: AuthStatus.unauthenticated);
    }
  }

  Future<bool> login(String email, String password) async {
    state = AuthState(status: AuthStatus.loading);
    try {
      final response = await ApiClient.instance.post(
        ApiConstants.login,
        data: {
          'email': email,
          'password': password,
        },
      );

      final token = response.data['data']['token'];
      final prefs = await SharedPreferences.getInstance();
      await prefs.setString('auth_token', token);

      state = AuthState(status: AuthStatus.authenticated);
      return true;
    } on DioException catch (e) {
      String errMsg = 'Terjadi kesalahan saat login';
      if (e.response != null && e.response!.data != null) {
        errMsg = e.response!.data['message'] ?? errMsg;
      }
      state = AuthState(status: AuthStatus.unauthenticated, error: errMsg);
      return false;
    } catch (e) {
      state = AuthState(status: AuthStatus.unauthenticated, error: e.toString());
      return false;
    }
  }

  Future<void> logout() async {
    try {
      await ApiClient.instance.post(ApiConstants.logout);
    } catch (_) {}
    
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove('auth_token');
    state = AuthState(status: AuthStatus.unauthenticated);
  }
}

// Provider
final authProvider = NotifierProvider<AuthNotifier, AuthState>(() {
  return AuthNotifier();
});
