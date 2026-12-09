class ApiConfig {
  // Use 10.0.2.2 for Android Emulator, or your machine's LAN IP for physical devices.
  static const String baseUrl = String.fromEnvironment(
    'API_BASE_URL',
    defaultValue: 'http://10.0.2.2:8000/api',
  );
}
