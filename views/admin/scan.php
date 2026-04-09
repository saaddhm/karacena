<!-- Scanner billets — entrée -->
<div class="admin-page-header">
  <h1 class="admin-page-title"><i class="bi bi-qr-code-scan"></i> Scanner un billet</h1>
  <p class="admin-page-sub">
    Utilisez la caméra ou saisissez le code du QR (TKT-… ou contenu complet). Un billet validé ne peut pas être réutilisé.
  </p>
</div>

<div class="scan-layout">
  <div class="scan-panel scan-panel--cam">
    <h2 class="scan-panel-title">Caméra</h2>
    <p class="scan-hint scan-hint--mobile"><strong>Sur téléphone</strong> : appuyez sur <strong>Ouvrir la caméra</strong> ci-dessous — le scan ne peut pas démarrer tout seul (règles iOS / Android).</p>
    <div class="scan-qr-reader" id="qr-reader-wrap">
      <div id="qr-placeholder" class="scan-qr-placeholder">
        <i class="bi bi-camera-video" aria-hidden="true"></i>
        <p>Prêt à scanner — touchez le bouton vert pour activer la caméra.</p>
      </div>
      <div id="qr-reader" class="scan-qr-viewfinder" hidden></div>
    </div>
    <div id="scan-camera-msg" class="scan-camera-msg" hidden></div>
    <p class="scan-hint">Quand le navigateur demande l’accès, choisissez <strong>Autoriser</strong>. En <code>http</code> sur une IP (ex. 192.168.…), la caméra est souvent bloquée : utilisez <strong>HTTPS</strong> ou <strong>localhost</strong>.</p>
    <div class="scan-cam-actions">
      <button type="button" class="btn btn-admin-primary scan-btn-start" id="qr-start-camera">
        <i class="bi bi-camera-fill"></i> Ouvrir la caméra pour scanner
      </button>
      <button type="button" class="btn btn-admin-secondary btn-admin-secondary--sm" id="qr-retry" hidden>Réessayer</button>
      <button type="button" class="btn btn-admin-secondary btn-admin-secondary--sm" id="qr-stop" hidden>Arrêter la caméra</button>
    </div>
  </div>

  <div class="scan-panel scan-panel--manual">
    <h2 class="scan-panel-title">Saisie manuelle</h2>
    <form id="scan-manual-form" class="scan-manual-form">
      <input type="hidden" name="<?= Security::e($csrfName) ?>" value="<?= Security::e($csrfToken) ?>">
      <label class="form-label" for="scan-payload">Code ou texte du QR</label>
      <textarea id="scan-payload" name="payload" class="form-control scan-textarea" rows="4"
        placeholder="Ex. TKT-… ou collage du texte avec KARACENA-2026|RES:…|TKT:…"></textarea>
      <button type="submit" class="btn btn-admin-primary mt-2">
        <i class="bi bi-check2-circle"></i> Valider l’entrée
      </button>
    </form>
  </div>
</div>

<div id="scan-result" class="scan-result" hidden role="status" aria-live="polite"></div>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
(function () {
  var baseUrl = <?= json_encode(BASE_URL, JSON_UNESCAPED_SLASHES) ?>;
  var csrfName = <?= json_encode($csrfName, JSON_UNESCAPED_UNICODE) ?>;
  var csrfToken = <?= json_encode($csrfToken, JSON_UNESCAPED_UNICODE) ?>;
  var resultEl = document.getElementById('scan-result');
  var readerEl = document.getElementById('qr-reader');
  var placeholderEl = document.getElementById('qr-placeholder');
  var camMsgEl = document.getElementById('scan-camera-msg');
  var startBtn = document.getElementById('qr-start-camera');
  var stopBtn = document.getElementById('qr-stop');
  var retryBtn = document.getElementById('qr-retry');
  var html5QrCode = null;
  var scanning = false;
  var lastSent = '';
  var cooldownMs = 2500;

  function isLocalhost() {
    var h = (location.hostname || '').toLowerCase();
    return h === 'localhost' || h === '127.0.0.1' || h === '[::1]';
  }

  function cameraHelpHtml(err) {
    var msg = err ? String(err) : '';
    var isSecure = window.isSecureContext === true || isLocalhost();
    var lines = [
      '<div class="scan-camera-help">',
      '<strong>Caméra bloquée ou inaccessible</strong>',
      '<ul>',
      '<li><strong>Autorisation</strong> : icône cadenas / caméra → <em>Autoriser</em>, puis touchez <strong>Réessayer</strong> ou <strong>Ouvrir la caméra</strong>.</li>',
      '<li><strong>Chrome / Edge</strong> : Paramètres → Confidentialité → Paramètres du site → Caméra → autoriser <code>' + escapeHtml(location.hostname) + '</code>.</li>',
      '<li><strong>HTTPS</strong> : en accédant par une adresse IP (<code>192.168.…</code>) en <code>http://</code>, beaucoup de navigateurs <em>refusent</em> la caméra. Utilisez <code>https://</code> ou <code>http://localhost/…</code>.</li>',
      '</ul>'
    ];
    if (!isSecure) {
      lines.splice(4, 0, '<li class="scan-camera-warn">Ce contexte n’est pas considéré comme « sécurisé » : la caméra peut être désactivée. Passez en HTTPS ou utilisez <code>localhost</code>.</li>');
    }
    if (msg && msg.indexOf('NotAllowed') !== -1) {
      lines.splice(4, 0, '<li>Le navigateur indique que l’accès a été <strong>refusé</strong>. Réinitialisez la permission pour ce site puis réessayez.</li>');
    }
    lines.push('<p class="scan-camera-tech"><small>' + escapeHtml(msg || '') + '</small></p>');
    lines.push('</div>');
    return lines.join('');
  }

  function showCameraMessage(html, showRetry) {
    camMsgEl.hidden = false;
    camMsgEl.innerHTML = html;
    retryBtn.hidden = !showRetry;
    if (showRetry) {
      startBtn.hidden = true;
    }
  }

  function clearCameraMessage() {
    camMsgEl.hidden = true;
    camMsgEl.innerHTML = '';
  }

  function showResult(html, isError) {
    resultEl.hidden = false;
    resultEl.className = 'scan-result' + (isError ? ' scan-result--error' : ' scan-result--ok');
    resultEl.innerHTML = html;
  }

  function sendPayload(text) {
    text = (text || '').trim();
    if (!text) return;
    if (text === lastSent) return;
    lastSent = text;
    var body = new URLSearchParams();
    body.set(csrfName, csrfToken);
    body.set('payload', text);

    fetch(baseUrl + '/admin/scan/valider', {
      method: 'POST',
      headers: { 'Accept': 'application/json', 'Content-Type': 'application/x-www-form-urlencoded' },
      body: body.toString(),
      credentials: 'same-origin'
    })
      .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, status: r.status, j: j }; }); })
      .then(function (res) {
        var j = res.j;
        if (j.ok) {
          var t = j.ticket || {};
          showResult(
            '<strong>' + (j.message || 'Validé') + '</strong>' +
            '<div class="scan-result-detail">' +
            '<div><span>Spectacle</span> ' + escapeHtml(t.spectacle_titre || '') + '</div>' +
            '<div><span>Date</span> ' + escapeHtml(t.spectacle_date || '') + ' · ' + escapeHtml(t.spectacle_heure || '') + '</div>' +
            '<div><span>Lieu</span> ' + escapeHtml(t.spectacle_lieu || '') + '</div>' +
            '<div><span>Visiteur</span> ' + escapeHtml(t.nom_complet || '') + '</div>' +
            '<div><span>Code billet</span> <code>' + escapeHtml(t.code_ticket || '') + '</code></div>' +
            '</div>',
            false
          );
        } else {
          var err = j.error || 'Erreur';
          var extra = '';
          if (j.ticket) {
            var x = j.ticket;
            extra = '<div class="scan-result-detail scan-result-detail--muted">' +
              'Déjà utilisé · ' + escapeHtml(x.spectacle_titre || '') + ' · ' + escapeHtml(x.nom_complet || '') +
              '</div>';
          }
          showResult('<strong>' + escapeHtml(err) + '</strong>' + extra, true);
        }
      })
      .catch(function () {
        showResult('<strong>Erreur réseau.</strong> Vérifiez la connexion.', true);
      });

    setTimeout(function () { lastSent = ''; }, cooldownMs);
  }

  function escapeHtml(s) {
    if (!s) return '';
    var d = document.createElement('div');
    d.textContent = s;
    return d.innerHTML;
  }

  document.getElementById('scan-manual-form').addEventListener('submit', function (e) {
    e.preventDefault();
    sendPayload(document.getElementById('scan-payload').value);
  });

  function setIdleUi(opts) {
    opts = opts || {};
    var err = opts.errorState === true;
    if (placeholderEl) placeholderEl.hidden = false;
    readerEl.hidden = true;
    if (opts.clearReader !== false) readerEl.innerHTML = '';
    stopBtn.hidden = true;
    retryBtn.hidden = !err;
    startBtn.hidden = err;
  }

  function setStartingUi() {
    if (placeholderEl) placeholderEl.hidden = true;
    readerEl.hidden = false;
    readerEl.innerHTML = '';
    startBtn.hidden = true;
    retryBtn.hidden = true;
    stopBtn.hidden = true;
  }

  function startQrScanner() {
    if (typeof Html5Qrcode === 'undefined' || !readerEl) return;

    clearCameraMessage();
    retryBtn.hidden = true;
    startBtn.hidden = true;
    stopBtn.hidden = true;

    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
      setIdleUi({ errorState: false });
      showCameraMessage(
        '<div class="scan-camera-help"><strong>Navigateur incompatible</strong><p>Ce navigateur ne propose pas l’API caméra (<code>getUserMedia</code>). Utilisez Chrome, Edge ou Safari récent, ou la saisie manuelle.</p></div>',
        false
      );
      startBtn.hidden = true;
      return;
    }

    setStartingUi();

    if (html5QrCode) {
      try {
        html5QrCode.clear();
      } catch (e) {}
    }
    html5QrCode = new Html5Qrcode('qr-reader');

    var config = {
      fps: 10,
      qrbox: function (viewfinderW, viewfinderH) {
        var s = Math.min(viewfinderW, viewfinderH, 280);
        return { width: s, height: s };
      }
    };

    function onDecode(decodedText) {
      sendPayload(decodedText);
    }
    function onScanError() {}

    function afterStartOk() {
      scanning = true;
      stopBtn.hidden = false;
      clearCameraMessage();
    }

    function startWithId(deviceId) {
      return html5QrCode.start(deviceId, config, onDecode, onScanError).then(afterStartOk);
    }

    function startWithFacing(mode) {
      return html5QrCode.start({ facingMode: mode }, config, onDecode, onScanError).then(afterStartOk);
    }

    function startWithFacingIdeal(mode) {
      return html5QrCode.start({ facingMode: { ideal: mode } }, config, onDecode, onScanError).then(afterStartOk);
    }

    startWithFacing('environment')
      .catch(function () {
        return startWithFacingIdeal('environment');
      })
      .catch(function () {
        return startWithFacing('user');
      })
      .catch(function () {
        return startWithFacingIdeal('user');
      })
      .catch(function () {
        return Html5Qrcode.getCameras().then(function (cameras) {
          if (!cameras || !cameras.length) {
            throw new Error('Aucune caméra listée par le système.');
          }
          return startWithId(cameras[0].id);
        });
      })
      .catch(function (err) {
        scanning = false;
        var name = err && err.name ? err.name : '';
        var str = name ? name + ': ' + String(err.message || err) : String(err);
        try {
          html5QrCode.clear();
        } catch (e) {}
        setIdleUi({ errorState: true, clearReader: true });
        showCameraMessage(cameraHelpHtml(str), true);
      });
  }

  if (typeof Html5Qrcode !== 'undefined' && readerEl && startBtn) {
    startBtn.addEventListener('click', function () {
      startQrScanner();
    });

    stopBtn.addEventListener('click', function () {
      if (html5QrCode && scanning) {
        html5QrCode.stop().then(function () {
          scanning = false;
          try {
            html5QrCode.clear();
          } catch (e) {}
          setIdleUi({ errorState: false, clearReader: true });
        }).catch(function () {});
      }
    });

    retryBtn.addEventListener('click', function () {
      startQrScanner();
    });
  }
})();
</script>
