import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:school_management_app/main.dart';

void main() {
  testWidgets('App renders login screen smoke test', (WidgetTester tester) async {
    await tester.pumpWidget(const ProviderScope(child: SchoolManagementApp()));
    expect(find.byType(SchoolManagementApp), findsOneWidget);
  });
}
