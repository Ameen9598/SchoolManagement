import 'package:dio/dio.dart';
import 'package:firebase_messaging/firebase_messaging.dart';
import 'package:flutter/foundation.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../network/dio_client.dart';

final pushNotificationServiceProvider = Provider<PushNotificationService>((ref) {
  return PushNotificationService(ref.watch(dioProvider));
});

class PushNotificationService {
  final Dio _dio;
  PushNotificationService(this._dio);

  Future<void> initializeAndSyncToken() async {
    try {
      final messaging = FirebaseMessaging.instance;
      await messaging.requestPermission();
      final token = await messaging.getToken();
      if (token != null) {
        await _dio.post('/verified/fcm-token', data: {'fcm_token': token});
      }

      FirebaseMessaging.onMessage.listen((RemoteMessage message) {
        debugPrint('FCM Foreground Message: ${message.notification?.title}');
      });
    } catch (e) {
      // Gracefully skip when Firebase is not configured on local emulator/desktop
      debugPrint('FCM init skipped: $e');
    }
  }
}
