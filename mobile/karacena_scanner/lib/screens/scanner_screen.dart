import 'package:flutter/material.dart';
import 'package:mobile_scanner/mobile_scanner.dart';

import '../services/karacena_api.dart';
import '../services/settings_store.dart';
import 'settings_screen.dart';

class ScannerScreen extends StatefulWidget {
  const ScannerScreen({super.key});

  @override
  State<ScannerScreen> createState() => _ScannerScreenState();
}

class _ScannerScreenState extends State<ScannerScreen> {
  final _store = SettingsStore();
  MobileScannerController? _camera;
  KaracenaApi? _api;
  bool _loading = true;
  bool _busy = false;
  DateTime _cooldownUntil = DateTime.fromMillisecondsSinceEpoch(0);

  @override
  void initState() {
    super.initState();
    _init();
  }

  Future<void> _init() async {
    final base = await _store.getBaseUrl();
    final key = await _store.getApiKey();
    if (!mounted) return;
    if (base == null || key == null) {
      setState(() => _loading = false);
      return;
    }
    setState(() {
      _api = KaracenaApi(baseUrl: base, apiKey: key);
      _camera = MobileScannerController(
        detectionSpeed: DetectionSpeed.normal,
        facing: CameraFacing.back,
        torchEnabled: false,
      );
      _loading = false;
    });
  }

  @override
  void dispose() {
    _camera?.dispose();
    super.dispose();
  }

  Future<void> _openSettings() async {
    final base = await _store.getBaseUrl();
    final key = await _store.getApiKey();
    if (!mounted) return;
    final changed = await Navigator.of(context).push<bool>(
      MaterialPageRoute(
        builder: (_) => SettingsScreen(
          initialBaseUrl: base,
          initialApiKey: key,
        ),
      ),
    );
    if (changed == true && mounted) {
      _camera?.dispose();
      setState(() {
        _camera = null;
        _api = null;
        _loading = true;
      });
      await _init();
    }
  }

  Future<void> _submit(String raw) async {
    final api = _api;
    if (api == null || _busy) return;
    final now = DateTime.now();
    if (now.isBefore(_cooldownUntil)) return;

    setState(() {
      _busy = true;
      _cooldownUntil = now.add(const Duration(seconds: 3));
    });

    final result = await api.validateTicket(raw);

    if (!mounted) return;
    setState(() => _busy = false);

    await showModalBottomSheet<void>(
      context: context,
      isScrollControlled: true,
      showDragHandle: true,
      builder: (ctx) => _ResultSheet(result: result),
    );
  }

  Future<void> _manualEntry() async {
    final ctrl = TextEditingController();
    final ok = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Saisie manuelle'),
        content: TextField(
          controller: ctrl,
          decoration: const InputDecoration(
            hintText: 'Code TKT-… ou texte du QR',
            border: OutlineInputBorder(),
          ),
          maxLines: 4,
          autofocus: true,
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(ctx, false),
            child: const Text('Annuler'),
          ),
          FilledButton(
            onPressed: () => Navigator.pop(ctx, true),
            child: const Text('Valider'),
          ),
        ],
      ),
    );
    if (ok == true && ctrl.text.trim().isNotEmpty) {
      await _submit(ctrl.text);
    }
    ctrl.dispose();
  }

  void _onDetect(BarcodeCapture capture) {
    for (final b in capture.barcodes) {
      final v = b.rawValue;
      if (v != null && v.isNotEmpty) {
        _submit(v);
        break;
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) {
      return const Scaffold(
        body: Center(child: CircularProgressIndicator()),
      );
    }

    if (_api == null || _camera == null) {
      return Scaffold(
        appBar: AppBar(title: const Text('Karacena Scanner')),
        body: Center(
          child: Padding(
            padding: const EdgeInsets.all(24),
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                const Text('Configurez l’URL et la clé pour commencer.'),
                const SizedBox(height: 20),
                FilledButton(
                  onPressed: _openSettings,
                  child: const Text('Configuration'),
                ),
              ],
            ),
          ),
        ),
      );
    }

    return Scaffold(
      appBar: AppBar(
        title: const Text('Scanner billet'),
        actions: [
          IconButton(
            icon: const Icon(Icons.keyboard),
            tooltip: 'Saisie manuelle',
            onPressed: _busy ? null : _manualEntry,
          ),
          IconButton(
            icon: const Icon(Icons.settings),
            onPressed: _openSettings,
          ),
        ],
      ),
      body: Stack(
        fit: StackFit.expand,
        children: [
          MobileScanner(
            controller: _camera!,
            onDetect: _onDetect,
          ),
          Align(
            alignment: Alignment.bottomCenter,
            child: Padding(
              padding: const EdgeInsets.all(20),
              child: Card(
                child: Padding(
                  padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
                  child: Row(
                    children: [
                      Icon(
                        _busy ? Icons.hourglass_top : Icons.qr_code_scanner,
                        color: Theme.of(context).colorScheme.primary,
                      ),
                      const SizedBox(width: 12),
                      Expanded(
                        child: Text(
                          _busy
                              ? 'Validation en cours…'
                              : 'Pointez le QR du billet',
                          style: Theme.of(context).textTheme.bodyMedium,
                        ),
                      ),
                    ],
                  ),
                ),
              ),
            ),
          ),
        ],
      ),
    );
  }
}

class _ResultSheet extends StatelessWidget {
  const _ResultSheet({required this.result});

  final ValidateResult result;

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);
    final ok = result.ok;
    final ticket = result.ticket;

    return Padding(
      padding: EdgeInsets.only(
        left: 20,
        right: 20,
        bottom: MediaQuery.paddingOf(context).bottom + 20,
        top: 8,
      ),
      child: Column(
        mainAxisSize: MainAxisSize.min,
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          Icon(
            ok ? Icons.check_circle : Icons.error_outline,
            size: 48,
            color: ok ? Colors.green : theme.colorScheme.error,
          ),
          const SizedBox(height: 12),
          Text(
            ok ? (result.message ?? 'Validé') : result.error,
            textAlign: TextAlign.center,
            style: theme.textTheme.titleMedium?.copyWith(
              fontWeight: FontWeight.w600,
            ),
          ),
          if (ticket != null) ...[
            const SizedBox(height: 16),
            _line(context, 'Spectacle', ticket['spectacle_titre']?.toString() ?? ''),
            _line(
              context,
              'Date',
              '${ticket['spectacle_date'] ?? ''} · ${ticket['spectacle_heure'] ?? ''}',
            ),
            _line(context, 'Lieu', ticket['spectacle_lieu']?.toString() ?? ''),
            _line(context, 'Visiteur', ticket['nom_complet']?.toString() ?? ''),
            _line(context, 'Billet', ticket['code_ticket']?.toString() ?? ''),
          ],
          const SizedBox(height: 20),
          FilledButton(
            onPressed: () => Navigator.pop(context),
            child: const Text('Fermer'),
          ),
        ],
      ),
    );
  }

  Widget _line(BuildContext context, String label, String value) {
    if (value.trim().isEmpty) return const SizedBox.shrink();
    final t = Theme.of(context);
    return Padding(
      padding: const EdgeInsets.only(bottom: 8),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          SizedBox(
            width: 92,
            child: Text(
              label,
              style: t.textTheme.labelMedium?.copyWith(
                color: t.colorScheme.onSurfaceVariant,
              ),
            ),
          ),
          Expanded(
            child: Text(value, style: t.textTheme.bodyMedium),
          ),
        ],
      ),
    );
  }
}
