<?php
/** @var list<array{product_id: int, qty: int, product: ?\App\Models\Product, unit_price_cents: int, line_total_cents: int, available: bool, message: ?string}> $lines */
/** @var array<string, mixed> $shop */
/** @var int $total */
/** @var int $count */
use App\Support\Money;

$symbol = (string) ($shop['currency_symbol'] ?? '€');
?>
<section class="shop-cart">
    <div class="shop-cart__head">
        <h1>Panier</h1>
        <a class="nova-btn nova-btn-outline" href="/boutique">Continuer vos achats</a>
    </div>

    <?php if ($lines === []): ?>
        <p class="empty-state">Votre panier est vide.</p>
        <a class="nova-btn nova-btn-primary" href="/boutique">Voir la boutique</a>
    <?php else: ?>
        <div class="table-wrap cart-table">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Prix TTC</th>
                        <th>Qté</th>
                        <th>Total</th>
                        <th><span class="nova-sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($lines as $line): ?>
                    <?php
                    $p = $line['product'];
                    $src = $p?->imageSrc();
                    $initial = $p !== null
                        ? mb_strtoupper(mb_substr($p->name, 0, 1))
                        : '#';
                    ?>
                    <tr>
                        <td>
                            <?php if ($p !== null): ?>
                                <a class="cart-product" href="/produit/<?= htmlspecialchars($p->slug, ENT_QUOTES, 'UTF-8') ?>">
                                    <span class="cart-product__media" aria-hidden="true">
                                        <?php if ($src !== null): ?>
                                            <img src="<?= htmlspecialchars($src, ENT_QUOTES, 'UTF-8') ?>"
                                                 alt=""
                                                 width="56"
                                                 height="56"
                                                 loading="lazy">
                                        <?php else: ?>
                                            <span class="cart-product__placeholder"><?= htmlspecialchars($initial, ENT_QUOTES, 'UTF-8') ?></span>
                                        <?php endif ?>
                                    </span>
                                    <span class="cart-product__meta">
                                        <?php if (!empty($p->category_name)): ?>
                                            <span class="cart-product__cat"><?= htmlspecialchars((string) $p->category_name, ENT_QUOTES, 'UTF-8') ?></span>
                                        <?php endif ?>
                                        <span class="cart-product__name"><?= htmlspecialchars($p->name, ENT_QUOTES, 'UTF-8') ?></span>
                                        <span class="cart-product__hint">Voir la fiche</span>
                                    </span>
                                </a>
                            <?php else: ?>
                                <em>Produit #<?= (int) $line['product_id'] ?></em>
                            <?php endif ?>
                            <?php if ($line['message']): ?>
                                <p class="field-error cart-line-msg"><?= htmlspecialchars($line['message'], ENT_QUOTES, 'UTF-8') ?></p>
                            <?php endif ?>
                        </td>
                        <td>
                            <?= $line['available']
                                ? htmlspecialchars(Money::formatCents($line['unit_price_cents'], $symbol), ENT_QUOTES, 'UTF-8')
                                : '—' ?>
                        </td>
                        <td>
                            <?php if ($p !== null && $p->isActive()): ?>
                                <form method="POST" action="/panier/maj" class="cart-qty-form">
                                    <?= $csrf->field() ?>
                                    <input type="hidden" name="product_id" value="<?= (int) $line['product_id'] ?>">
                                    <input class="input cart-qty" type="number" name="qty" min="1"
                                           max="<?= max(1, (int) $p->stock) ?>"
                                           value="<?= (int) $line['qty'] ?>"
                                           aria-label="Quantité pour <?= htmlspecialchars($p->name, ENT_QUOTES, 'UTF-8') ?>">
                                    <button type="submit" class="nova-btn nova-btn-outline nova-btn-sm">OK</button>
                                </form>
                            <?php else: ?>
                                <?= (int) $line['qty'] ?>
                            <?php endif ?>
                        </td>
                        <td>
                            <?= $line['available']
                                ? htmlspecialchars(Money::formatCents($line['line_total_cents'], $symbol), ENT_QUOTES, 'UTF-8')
                                : '—' ?>
                        </td>
                        <td class="cart-table__action">
                            <form method="POST" action="/panier/retirer">
                                <?= $csrf->field() ?>
                                <input type="hidden" name="product_id" value="<?= (int) $line['product_id'] ?>">
                                <button
                                    type="submit"
                                    class="cart-remove"
                                    aria-label="Retirer <?= htmlspecialchars($p?->name ?? 'cet article', ENT_QUOTES, 'UTF-8') ?> du panier"
                                    title="Retirer"
                                >
                                    <svg class="cart-remove__icon" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
                                        <path fill="currentColor" d="M9 3h6a1 1 0 0 1 1 1v1h4v2h-1v12a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V7H4V5h4V4a1 1 0 0 1 1-1Zm1 2v0h4V5h-4Zm-2 4v10h2V9H8Zm4 0v10h2V9h-2Zm4 0v10h2V9h-2Z"/>
                                    </svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>

        <div class="cart-summary">
            <p class="cart-summary__total">
                Total TTC :
                <strong><?= htmlspecialchars(Money::formatCents($total, $symbol), ENT_QUOTES, 'UTF-8') ?></strong>
                <span class="ttc">(<?= (int) $count ?> article<?= $count > 1 ? 's' : '' ?>)</span>
            </p>
            <?php if ($auth->check()): ?>
                <a class="nova-btn nova-btn-primary" href="/checkout">Passer commande</a>
            <?php else: ?>
                <div class="cart-auth">
                    <p class="cart-auth__note">Connectez-vous pour finaliser votre commande — votre panier est conservé.</p>
                    <div class="cart-auth__actions">
                        <a class="nova-btn nova-btn-primary" href="/login?redirect=/checkout">Se connecter</a>
                        <a class="nova-btn nova-btn-outline" href="/register?redirect=/checkout">Créer un compte</a>
                    </div>
                </div>
            <?php endif ?>
        </div>
    <?php endif ?>
</section>
