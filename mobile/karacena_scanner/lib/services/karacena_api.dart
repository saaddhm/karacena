import 'dart:convert';

import 'package:http/http.dart' as http;

class KaracenaApi {
  KaracenaApi({required this.baseUrl, required this.apiKey});

  final String baseUrl;
  final String apiKey;

  Uri get validateUri {
    final b = baseUrl.replaceAll(RegExp(r'/+$'), '');
    return Uri.parse('$b/api/scan/valider');
  }

  Future<ValidateResult> validateTicket(String payload) async {
    final trimmed = payload.trim();
    if (trimmed.isEmpty) {
      return ValidateResult(
        statusCode: 422,
        body: {'ok': false, 'error': 'Contenu vide.'},
        parseError: null,
      );
    }

    late http.Response res;
    try {
      res = await http
          .post(
            validateUri,
            headers: {
              'Content-Type': 'application/json; charset=utf-8',
              'Accept': 'application/json',
              'X-Karacena-Scanner-Key': apiKey,
            },
            body: jsonEncode({'payload': trimmed}),
          )
          .timeout(const Duration(seconds: 25));
    } catch (e) {
      return ValidateResult(
        statusCode: 0,
        body: {'ok': false, 'error': 'Réseau : $e'},
        parseError: null,
      );
    }

    Map<String, dynamic> map;
    try {
      final decoded = jsonDecode(utf8.decode(res.bodyBytes));
      map = decoded is Map<String, dynamic>
          ? decoded
          : <String, dynamic>{'ok': false, 'error': 'Réponse invalide.'};
    } catch (e) {
      return ValidateResult(
        statusCode: res.statusCode,
        body: {'ok': false, 'error': 'Réponse non JSON (${res.statusCode}).'},
        parseError: e.toString(),
      );
    }

    return ValidateResult(statusCode: res.statusCode, body: map, parseError: null);
  }
}

class ValidateResult {
  ValidateResult({
    required this.statusCode,
    required this.body,
    required this.parseError,
  });

  final int statusCode;
  final Map<String, dynamic> body;
  final String? parseError;

  bool get ok => body['ok'] == true;
  String get error => (body['error'] as String?) ?? 'Erreur inconnue.';
  String? get message => body['message'] as String?;
  Map<String, dynamic>? get ticket {
    final t = body['ticket'];
    return t is Map<String, dynamic> ? t : null;
  }
}
