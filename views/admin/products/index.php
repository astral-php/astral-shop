<?php
/** @var list<\App\Models\Product> $products */
/** @var array<string, mixed> $shop */
$symbol = (string) ($shop['currency_symbol'] ?? '€');
?>
<section class="admin-panel">
    <div class="admin-panel__head">
        <h1>Produits</h1>
        <a class="btn btn-primary" href="/admin/products/create">Ajouter</a>
    </div>
    <?php if ($products === []): ?>
        <p class="empty-state">Aucun produit.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prix TTC</th>
                        <th>Stock</th>
                        <th>Catégorie</th>
                        <th>Actif</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars($p->name, ENT_QUOTES, 'UTF-8') ?>
                            <?php if ($p->imageSrc() === null): ?>
                                <span class="badge-muted">sans photo</span>
                            <?php endif ?>
                        </td>
                        <td><?= htmlspecialchars($p->priceLabel($symbol), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= (int) $p->stock ?></td>
                        <td><?= htmlspecialchars((string) ($p->category_name ?? '—'), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= $p->isActive() ? 'Oui' : 'Non' ?></td>
                        <td class="actions">
                            <a class="admin-icon-btn"
                               href="/admin/products/<?= (int) $p->id ?>/edit"
                               title="Modifier"
                               aria-label="Modifier <?= htmlspecialchars($p->name, ENT_QUOTES, 'UTF-8') ?>">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                    <path d="M12 20h9"/>
                                    <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                                </svg>
                            </a>
                            <form method="POST" action="/admin/products/<?= (int) $p->id ?>/delete"
                                  onsubmit="return confirm('Supprimer ce produit ?');">
                                <?= $csrf->field() ?>
                                <button type="submit"
                                        class="admin-icon-btn admin-icon-btn--danger"
                                        title="Supprimer"
                                        aria-label="Supprimer <?= htmlspecialchars($p->name, ENT_QUOTES, 'UTF-8') ?>">
                                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                        <path d="M3 6h18"/>
                                        <path d="M8 6V4h8v2"/>
                                        <path d="M19 6l-1 14H6L5 6"/>
                                        <path d="M10 11v6"/>
                                        <path d="M14 11v6"/>
                                    </svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    <?php endif ?>
</section>
