import 'package:firebase_core/firebase_core.dart';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'features/auth/providers/auth_provider.dart';
import 'features/auth/screens/login_screen.dart';
import 'features/parent/screens/parent_home_screen.dart';
import 'features/teacher/screens/teacher_home_screen.dart';

Future<void> main() async {
  WidgetsFlutterBinding.ensureInitialized();
  try {
    await Firebase.initializeApp();
  } catch (_) {
    // Allow running without google-services.json in local dev
  }
  runApp(const ProviderScope(child: SchoolManagementApp()));
}

class SchoolManagementApp extends ConsumerWidget {
  const SchoolManagementApp({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final authState = ref.watch(authProvider);

    Widget home;
    if (authState.isLoading && authState.user == null) {
      home = const Scaffold(body: Center(child: CircularProgressIndicator()));
    } else if (authState.user == null) {
      home = const LoginScreen();
    } else if (authState.user!.isTeacher) {
      home = const TeacherHomeScreen();
    } else {
      home = const ParentHomeScreen();
    }

    return MaterialApp(
      title: 'Kalam International School',
      debugShowCheckedModeBanner: false,
      theme: ThemeData(
        colorScheme: ColorScheme.fromSeed(seedColor: const Color(0xFF4F46E5)),
        useMaterial3: true,
      ),
      home: home,
    );
  }
}
