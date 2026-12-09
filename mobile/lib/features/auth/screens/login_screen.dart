import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../providers/auth_provider.dart';

class LoginScreen extends ConsumerStatefulWidget {
  const LoginScreen({super.key});

  @override
  ConsumerState<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends ConsumerState<LoginScreen> {
  final _identifierCtrl = TextEditingController(text: 'parent@app.com');
  final _passwordCtrl = TextEditingController(text: 'password');
  final _otpCtrl = TextEditingController();
  bool _useOtpMode = false;
  bool _otpSent = false;

  @override
  void dispose() {
    _identifierCtrl.dispose();
    _passwordCtrl.dispose();
    _otpCtrl.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final authState = ref.watch(authProvider);

    return Scaffold(
      backgroundColor: const Color(0xFFF8FAFC),
      body: SafeArea(
        child: Center(
          child: SingleChildScrollView(
            padding: const EdgeInsets.all(24),
            child: Card(
              elevation: 2,
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(20)),
              child: Padding(
                padding: const EdgeInsets.all(24),
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  crossAxisAlignment: CrossAxisAlignment.stretch,
                  children: [
                    const Icon(Icons.school_rounded, size: 48, color: Color(0xFF4F46E5)),
                    const SizedBox(height: 12),
                    const Text(
                      'Kalam International School',
                      textAlign: TextAlign.center,
                      style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold),
                    ),
                    const SizedBox(height: 4),
                    const Text(
                      'Parents & Teachers Portal',
                      textAlign: TextAlign.center,
                      style: TextStyle(color: Colors.black54, fontSize: 13),
                    ),
                    const SizedBox(height: 20),
                    SegmentedButton<bool>(
                      segments: const [
                        ButtonSegment(value: false, label: Text('Password')),
                        ButtonSegment(value: true, label: Text('OTP Login')),
                      ],
                      selected: {_useOtpMode},
                      onSelectionChanged: (s) => setState(() => _useOtpMode = s.first),
                    ),
                    const SizedBox(height: 16),
                    TextField(
                      controller: _identifierCtrl,
                      decoration: const InputDecoration(
                        labelText: 'Email or Phone',
                        border: OutlineInputBorder(),
                      ),
                    ),
                    const SizedBox(height: 12),
                    if (!_useOtpMode)
                      TextField(
                        controller: _passwordCtrl,
                        obscureText: true,
                        decoration: const InputDecoration(
                          labelText: 'Password',
                          border: OutlineInputBorder(),
                        ),
                      )
                    else if (_otpSent)
                      TextField(
                        controller: _otpCtrl,
                        keyboardType: TextInputType.number,
                        decoration: InputDecoration(
                          labelText: 'Enter 6-digit OTP',
                          helperText: authState.demoOtp != null ? 'Demo OTP: ${authState.demoOtp}' : null,
                          border: const OutlineInputBorder(),
                        ),
                      ),
                    if (authState.error != null) ...[
                      const SizedBox(height: 10),
                      Text(authState.error!, style: const TextStyle(color: Colors.red, fontSize: 13)),
                    ],
                    const SizedBox(height: 16),
                    FilledButton(
                      onPressed: authState.isLoading
                          ? null
                          : () async {
                              if (!_useOtpMode) {
                                await ref.read(authProvider.notifier).loginWithPassword(
                                      _identifierCtrl.text.trim(),
                                      _passwordCtrl.text,
                                    );
                              } else if (!_otpSent) {
                                await ref.read(authProvider.notifier).sendOtp(_identifierCtrl.text.trim());
                                setState(() => _otpSent = true);
                              } else {
                                await ref.read(authProvider.notifier).verifyOtp(
                                      _identifierCtrl.text.trim(),
                                      _otpCtrl.text.trim(),
                                    );
                              }
                            },
                      child: authState.isLoading
                          ? const SizedBox(height: 18, width: 18, child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                          : Text(!_useOtpMode ? 'Sign In' : (_otpSent ? 'Verify OTP' : 'Send OTP')),
                    ),
                    const SizedBox(height: 16),
                    const Divider(),
                    const Text('Quick Demo Credentials (password: password)', style: TextStyle(fontSize: 11, color: Colors.black54)),
                    const SizedBox(height: 8),
                    Row(
                      children: [
                        Expanded(
                          child: OutlinedButton(
                            onPressed: () {
                              _identifierCtrl.text = 'parent@app.com';
                              _passwordCtrl.text = 'password';
                            },
                            child: const Text('Parent'),
                          ),
                        ),
                        const SizedBox(width: 8),
                        Expanded(
                          child: OutlinedButton(
                            onPressed: () {
                              _identifierCtrl.text = 'teacher@app.com';
                              _passwordCtrl.text = 'password';
                            },
                            child: const Text('Teacher'),
                          ),
                        ),
                      ],
                    ),
                  ],
                ),
              ),
            ),
          ),
        ),
      ),
    );
  }
}
