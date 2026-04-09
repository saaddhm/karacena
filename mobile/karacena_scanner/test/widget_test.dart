import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';

import 'package:karacena_scanner/main.dart';

void main() {
  testWidgets('MaterialApp se construit', (WidgetTester tester) async {
    await tester.pumpWidget(const KaracenaScannerApp());
    expect(find.byType(MaterialApp), findsOneWidget);
  });
}
