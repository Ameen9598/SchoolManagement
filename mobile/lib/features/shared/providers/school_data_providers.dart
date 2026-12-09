import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../core/network/dio_client.dart';

final attendanceProvider = FutureProvider.autoDispose<List<dynamic>>((ref) async {
  final res = await ref.watch(dioProvider).get('/verified/attendance');
  return (res.data['data'] as List<dynamic>?) ?? [];
});

final homeworkProvider = FutureProvider.autoDispose<List<dynamic>>((ref) async {
  final res = await ref.watch(dioProvider).get('/verified/homework');
  return (res.data['data'] as List<dynamic>?) ?? [];
});

final timetableProvider = FutureProvider.autoDispose<List<dynamic>>((ref) async {
  final res = await ref.watch(dioProvider).get('/verified/timetable');
  return (res.data['data'] as List<dynamic>?) ?? [];
});

final leavesProvider = FutureProvider.autoDispose<List<dynamic>>((ref) async {
  final res = await ref.watch(dioProvider).get('/verified/leaves');
  return (res.data['data'] as List<dynamic>?) ?? [];
});

final examsProvider = FutureProvider.autoDispose<List<dynamic>>((ref) async {
  final res = await ref.watch(dioProvider).get('/verified/exams');
  return (res.data['data'] as List<dynamic>?) ?? [];
});

final reportsProvider = FutureProvider.autoDispose<List<dynamic>>((ref) async {
  final res = await ref.watch(dioProvider).get('/verified/reports');
  return (res.data['data'] as List<dynamic>?) ?? [];
});

final feesProvider = FutureProvider.autoDispose<List<dynamic>>((ref) async {
  final res = await ref.watch(dioProvider).get('/verified/fees');
  return (res.data['data'] as List<dynamic>?) ?? [];
});

final ptmProvider = FutureProvider.autoDispose<List<dynamic>>((ref) async {
  final res = await ref.watch(dioProvider).get('/verified/ptm');
  return (res.data['data'] as List<dynamic>?) ?? [];
});

final newslettersProvider = FutureProvider.autoDispose<List<dynamic>>((ref) async {
  final res = await ref.watch(dioProvider).get('/verified/newsletters');
  return (res.data['data'] as List<dynamic>?) ?? [];
});

final eventsProvider = FutureProvider.autoDispose<List<dynamic>>((ref) async {
  final res = await ref.watch(dioProvider).get('/verified/events');
  return (res.data['data'] as List<dynamic>?) ?? [];
});

final holidaysProvider = FutureProvider.autoDispose<List<dynamic>>((ref) async {
  final res = await ref.watch(dioProvider).get('/verified/holidays');
  return (res.data['data'] as List<dynamic>?) ?? [];
});

final busTrackingProvider = FutureProvider.autoDispose<Map<String, dynamic>>((ref) async {
  final res = await ref.watch(dioProvider).get('/verified/bus-tracking');
  return (res.data['data'] as Map<String, dynamic>?) ?? {};
});
