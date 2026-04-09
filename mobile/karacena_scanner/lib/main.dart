import 'package:flutter/material.dart';

import 'screens/scanner_screen.dart';

void main() {
  WidgetsFlutterBinding.ensureInitialized();
  runApp(const KaracenaScannerApp());
}

class KaracenaScannerApp extends StatelessWidget {
  const KaracenaScannerApp({super.key});

  static const _gold = Color(0xFFF3A704);

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Karacena Scanner',
      theme: ThemeData(
        colorScheme: ColorScheme.fromSeed(seedColor: _gold, brightness: Brightness.light),
        useMaterial3: true,
      ),
      darkTheme: ThemeData(
        colorScheme: ColorScheme.fromSeed(seedColor: _gold, brightness: Brightness.dark),
        useMaterial3: true,
      ),
      themeMode: ThemeMode.system,
      home: const ScannerScreen(),
    );
  }
}
