<?php

declare(strict_types=1);

namespace App\Providers;

use AstralPayment\PaymentService;
use Core\Container;
use Core\Logger;
use Core\ServiceProviderInterface;

/**
 * Sans STRIPE_SECRET_KEY, `PaymentService` lève dès sa construction : toutes les pages
 * de commandes répondaient 500, y compris pour un virement ou un chèque.
 *
 * Une clé de remplacement permet de le construire. Le paiement par carte reste refusé
 * par `PaymentCheckoutController` ; un appel Stripe (synchronisation, remboursement)
 * échoue à l'authentification et l'erreur est traitée par l'appelant.
 *
 * À enregistrer après `PaymentServiceProvider`.
 */
final class StripeSansCleServiceProvider implements ServiceProviderInterface
{
    private const CLE_DE_REMPLACEMENT = 'sk_non_configuree';

    public function register(Container $container, array $appConfig, array $dbConfig): void
    {
        if (($_ENV['STRIPE_SECRET_KEY'] ?? '') !== '') {
            return;
        }

        $container->singleton(PaymentService::class, static fn (Container $c): PaymentService => new PaymentService(
            secretKey: self::CLE_DE_REMPLACEMENT,
            webhookSecret: $_ENV['STRIPE_WEBHOOK_SECRET'] ?? '',
            logger: $c->make(Logger::class),
        ));
    }
}
