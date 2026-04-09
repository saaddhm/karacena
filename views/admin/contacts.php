<!-- ══════════════════════════════════════════════════════════
     MESSAGES CONTACT
══════════════════════════════════════════════════════════ -->
<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">Messages reçus</h1>
    <p class="admin-page-sub">
      <?= $nonLus > 0
        ? '<span class="text-warning">' . (int) $nonLus . ' non lu(s)</span>' : 'Tous les messages sont lus' ?>
    </p>
  </div>
</div>

<div class="admin-card">
  <div class="table-responsive">
    <table class="admin-table admin-table--hover">
      <thead>
        <tr>
          <th>Date</th>
          <th>Nom</th>
          <th>Email</th>
          <th>Sujet</th>
          <th>État</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($messages)): ?>
        <tr>
          <td colspan="6" class="table-empty">Aucun message pour le moment.</td>
        </tr>
        <?php else: ?>
        <?php foreach ($messages as $m): ?>
        <tr class="<?= empty($m['lu']) ? 'table-warning' : '' ?>">
          <td>
            <time datetime="<?= Security::e($m['created_at'] ?? '') ?>">
              <?= Security::e(date('d/m/Y H:i', strtotime($m['created_at'] ?? 'now'))) ?>
            </time>
          </td>
          <td><?= Security::e($m['nom'] ?? '') ?></td>
          <td>
            <a href="mailto:<?= Security::e($m['email'] ?? '') ?>">
              <?= Security::e($m['email'] ?? '') ?>
            </a>
          </td>
          <td><?= Security::e(mb_substr($m['sujet'] ?? '', 0, 60)) ?><?= mb_strlen($m['sujet'] ?? '') > 60 ? '…' : '' ?></td>
          <td>
            <?php if (empty($m['lu'])): ?>
              <span class="badge bg-warning text-dark">Non lu</span>
            <?php else: ?>
              <span class="badge bg-secondary">Lu</span>
            <?php endif; ?>
          </td>
          <td>
            <?php if (empty($m['lu'])): ?>
            <form method="post" action="<?= BASE_URL ?>/admin/contacts/lire/<?= (int) $m['id'] ?>" class="d-inline">
              <?= $csrfField ?? '' ?>
              <button type="submit" class="btn-admin-secondary btn-admin-secondary--sm">
                <i class="bi bi-check2"></i> Marquer lu
              </button>
            </form>
            <?php endif; ?>
          </td>
        </tr>
        <tr class="message-detail-row">
          <td colspan="6" class="bg-light border-top-0 pt-0 pb-3">
            <small class="text-muted text-uppercase">Message</small>
            <div class="mt-1 message-body"><?= nl2br(Security::e($m['message'] ?? '')) ?></div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
