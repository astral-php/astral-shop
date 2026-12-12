<!DOCTYPE html>
<html
  lang="fr"
  data-nova-univers="premium"
  data-nova-theme="<?= htmlspecialchars((string) ($shop['nova_theme'] ?? 'blue'), ENT_QUOTES, 'UTF-8') ?>"
  data-nova-mode="light"
  data-nova-canvas="pale"
>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    /** @var array<string, mixed> $shop */
    $shop = $shop ?? [];
    $storeName = (string) ($shop['store_name'] ?? 'Astral Shop');
    $isAdmin   = $auth->check() && $auth->is(\Core\Auth\Role::Admin);
    $cartBump  = $session->hasFlash('cart_bump');
    if ($cartBump) {
        $session->getFlash('cart_bump');
    }

    $cartBag = $session->get('cart', ['items' => []]);
    $cartCount = 0;
    if (is_array($cartBag) && isset($cartBag['items']) && is_array($cartBag['items'])) {
        foreach ($cartBag['items'] as $cartRow) {
            if (is_array($cartRow)) {
                $cartCount += (int) ($cartRow['qty'] ?? 0);
            }
        }
    }
    ?>
    <title><?= htmlspecialchars($title ?? $storeName, ENT_QUOTES, 'UTF-8') ?></title>
    <script src="/assets/nova/nova-config.js"></script>
    <script src="/assets/nova/nova-boot.js"></script>
    <link rel="stylesheet" href="/css/shop.css?v=18-7">
</head>
<body class="shop-app">
    <a class="nova-skip-link" href="#shop-main">Aller au contenu</a>

    <header class="shop-topbar">
        <div class="nova-container shop-topbar__inner">
            <a class="shop-brand" href="/"><?= htmlspecialchars($storeName, ENT_QUOTES, 'UTF-8') ?></a>

            <nav class="shop-nav" aria-label="Navigation principale">
                <a class="nova-btn nova-btn-outline nova-btn-sm" href="/boutique">Boutique</a>
                <?php if ($auth->check()): ?>
                    <span class="shop-nav-user"><?= htmlspecialchars($auth->name(), ENT_QUOTES, 'UTF-8') ?></span>
                    <?php if ($isAdmin): ?>
                        <a class="nova-btn nova-btn-outline nova-btn-sm" href="/admin/orders">Espace admin</a>
                    <?php else: ?>
                        <a class="nova-btn nova-btn-outline nova-btn-sm" href="/orders">Commandes</a>
                        <a class="nova-btn nova-btn-outline nova-btn-sm" href="/profile">Profil</a>
                    <?php endif ?>
                    <form method="POST" action="/logout" class="shop-nav-form">
                        <?= $csrf->field() ?>
                        <button type="submit" class="nova-btn nova-btn-outline nova-btn-sm">Déconnexion</button>
                    </form>
                <?php else: ?>
                    <a class="nova-btn nova-btn-outline nova-btn-sm" href="/login">Connexion</a>
                    <a class="nova-btn nova-btn-primary nova-btn-sm" href="/register">Inscription</a>
                <?php endif ?>

                <?php if (!$isAdmin): ?>
                    <a class="cart-link cart-link--prominent<?= $cartBump ? ' cart-link--bump' : '' ?><?= $cartCount > 0 ? ' is-filled' : '' ?>"
                       href="/panier"
                       aria-label="Panier<?= $cartCount > 0 ? ', ' . $cartCount . ' article(s)' : '' ?>">
                        <span class="cart-link__box" aria-hidden="true">
                            <svg class="cart-link__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/>
                            </svg>
                            <?php if ($cartCount > 0): ?>
                                <span class="cart-link__badge">
                                    <img class="cart-link__badge-gif" src="/img/cart-badge.svg" alt="" width="22" height="22">
                                    <span class="cart-link__badge-num"><?= (int) $cartCount ?></span>
                                </span>
                            <?php endif ?>
                        </span>
                        <span class="cart-link__label">Panier</span>
                    </a>
                <?php endif ?>
            </nav>
        </div>
    </header>

    <main id="shop-main" class="nova-container shop-main">
        <?php if ($session->hasFlash('success')): ?>
            <div class="nova-alert nova-alert-success" role="status"><?= htmlspecialchars((string) $session->getFlash('success'), ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif ?>
        <?php if ($session->hasFlash('error')): ?>
            <div class="nova-alert nova-alert-danger" role="alert"><?= htmlspecialchars((string) $session->getFlash('error'), ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif ?>

        <?= $content ?? '' ?>
    </main>

    <footer class="shop-footer">
        <div class="nova-container shop-footer__inner">
            <span><?= htmlspecialchars($storeName, ENT_QUOTES, 'UTF-8') ?></span>
            <nav class="shop-footer__nav" aria-label="Liens légaux">
                <a class="nova-btn nova-btn-outline nova-btn-sm" href="/cgv">CGV</a>
                <a class="nova-btn nova-btn-outline nova-btn-sm" href="/mentions-legales">Mentions légales</a>
                <a class="nova-btn nova-btn-outline nova-btn-sm" href="/retours">Retours</a>
                <a class="nova-btn nova-btn-outline nova-btn-sm" href="/confidentialite">Confidentialité</a>
            </nav>
        </div>
    </footer>
</body>
</html>
