import 'package:shared_preferences/shared_preferences.dart';

class SettingsStore {
  static const _kBaseUrl = 'karacena_base_url';
  static const _kApiKey = 'karacena_scanner_api_key';

  Future<String?> getBaseUrl() async {
    final p = await SharedPreferences.getInstance();
    final s = p.getString(_kBaseUrl);
    return s != null && s.trim().isNotEmpty ? s.trim() : null;
  }

  Future<String?> getApiKey() async {
    final p = await SharedPreferences.getInstance();
    final s = p.getString(_kApiKey);
    return s != null && s.trim().isNotEmpty ? s.trim() : null;
  }

  Future<bool> isConfigured() async {
    final b = await getBaseUrl();
    final k = await getApiKey();
    return b != null && k != null;
  }

  Future<void> save({required String baseUrl, required String apiKey}) async {
    final p = await SharedPreferences.getInstance();
    await p.setString(_kBaseUrl, baseUrl.trim().replaceAll(RegExp(r'/+$'), ''));
    await p.setString(_kApiKey, apiKey.trim());
  }
}
