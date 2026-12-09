import 'package:dio/dio.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../core/network/dio_client.dart';
import '../../../core/services/push_notification_service.dart';
import '../models/user_session.dart';

class AuthState {
  final bool isLoading;
  final UserSession? user;
  final String? error;
  final String? demoOtp;

  const AuthState({
    this.isLoading = false,
    this.user,
    this.error,
    this.demoOtp,
  });

  AuthState copyWith({
    bool? isLoading,
    UserSession? user,
    String? error,
    String? demoOtp,
    bool clearUser = false,
  }) {
    return AuthState(
      isLoading: isLoading ?? this.isLoading,
      user: clearUser ? null : (user ?? this.user),
      error: error,
      demoOtp: demoOtp,
    );
  }
}

class AuthNotifier extends StateNotifier<AuthState> {
  final Ref _ref;

  AuthNotifier(this._ref) : super(const AuthState(isLoading: true)) {
    restoreSession();
  }

  Dio get _dio => _ref.read(dioProvider);

  Future<void> restoreSession() async {
    final storage = _ref.read(secureStorageProvider);
    final token = await storage.read(key: kJwtTokenKey);
    if (token == null || token.isEmpty) {
      state = const AuthState(isLoading: false);
      return;
    }

    try {
      final res = await _dio.get('/verified/me');
      final user = UserSession.fromJson(res.data as Map<String, dynamic>);
      state = AuthState(isLoading: false, user: user);
      await _ref.read(pushNotificationServiceProvider).initializeAndSyncToken();
    } catch (_) {
      await storage.delete(key: kJwtTokenKey);
      state = const AuthState(isLoading: false);
    }
  }

  Future<void> loginWithPassword(String email, String password) async {
    state = state.copyWith(isLoading: true, error: null);
    try {
      final res = await _dio.post('/auth/login', data: {'email': email, 'password': password});
      await _handleAuthResponse(res.data as Map<String, dynamic>);
    } on DioException catch (e) {
      state = state.copyWith(
        isLoading: false,
        error: (e.response?.data as Map?)?['message']?.toString() ?? 'Login failed',
      );
    }
  }

  Future<void> sendOtp(String identifier) async {
    state = state.copyWith(isLoading: true, error: null);
    try {
      final res = await _dio.post('/auth/send-otp', data: {'identifier': identifier});
      final data = res.data as Map<String, dynamic>;
      state = state.copyWith(isLoading: false, demoOtp: data['demo_otp']?.toString());
    } on DioException catch (e) {
      state = state.copyWith(
        isLoading: false,
        error: (e.response?.data as Map?)?['message']?.toString() ?? 'Failed to send OTP',
      );
    }
  }

  Future<void> verifyOtp(String identifier, String otp) async {
    state = state.copyWith(isLoading: true, error: null);
    try {
      final res = await _dio.post('/auth/verify-otp', data: {'identifier': identifier, 'otp': otp});
      await _handleAuthResponse(res.data as Map<String, dynamic>);
    } on DioException catch (e) {
      state = state.copyWith(
        isLoading: false,
        error: (e.response?.data as Map?)?['message']?.toString() ?? 'Invalid OTP',
      );
    }
  }

  Future<void> _handleAuthResponse(Map<String, dynamic> data) async {
    final token = data['access_token'] as String;
    final storage = _ref.read(secureStorageProvider);
    await storage.write(key: kJwtTokenKey, value: token);
    final user = UserSession.fromJson(data['user'] as Map<String, dynamic>);
    state = AuthState(isLoading: false, user: user);
    await _ref.read(pushNotificationServiceProvider).initializeAndSyncToken();
  }

  Future<void> logout() async {
    try {
      await _dio.post('/verified/logout');
    } catch (_) {}
    await _ref.read(secureStorageProvider).delete(key: kJwtTokenKey);
    state = const AuthState(isLoading: false);
  }
}

final authProvider = StateNotifierProvider<AuthNotifier, AuthState>((ref) {
  return AuthNotifier(ref);
});
