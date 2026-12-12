<?php
/** @var string $title */
/** @var array<string, mixed> $shop */
/** @var array<string, mixed> $legal */
$store = (string) ($shop['store_name'] ?? 'Astral Shop');
?>
<section class="legal-page">
    <header class="legal-page__head">
        <h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>
    </header>
    <p class="legal-page__disclaimer">
        <strong>Cadre légal — responsabilité du marchand.</strong>
        Ce document est un <strong>modèle</strong> fourni avec Astral Shop :
        il doit être personnalisé (identité via <code>SHOP_LEGAL_*</code>, rédaction adaptée à l’activité)
        avant toute ouverture au public. Ce n’est <strong>pas</strong> un conseil juridique.
        Boutique affichée : <strong><?= htmlspecialchars($store, ENT_QUOTES, 'UTF-8') ?></strong>.
    </p>
    <div class="legal-page__body">
