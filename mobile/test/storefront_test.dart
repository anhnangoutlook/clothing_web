import 'package:flutter_test/flutter_test.dart';
import 'package:kakashop_mobile/main.dart';

void main() {
  testWidgets('storefront starts with API and account sign-in fields', (tester) async {
    await tester.pumpWidget(const KakaShopApp());

    expect(find.text('KAKASHOP'), findsOneWidget);
    expect(find.text('Store API URL'), findsOneWidget);
    expect(find.text('Email'), findsOneWidget);
    expect(find.text('Password'), findsOneWidget);
    expect(find.text('Sign in'), findsOneWidget);
  });
}
