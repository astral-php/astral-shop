<?php

declare(strict_types=1);

namespace Tests\Unit;

use AstralPayment\PaymentService;
use PHPUnit\Framework\Attributes\BackupGlobals;
use PHPUnit\Framework\TestCase;

/**
 * Sans clé Stripe, les pages de commandes (virement, chèque, PayPal comprises)
 * doivent s'afficher : le service de paiement ne doit pas lever à sa construction.
 */
#[BackupGlobals(true)]
final class StripeSansCleTest extends TestCase
{
    public function testPaymentServiceEstConstruitSansCleStripe(): void
    {
        unset($_ENV['STRIPE_SECRET_KEY']);

        $this->assertInstanceOf(PaymentService::class, $this->service());
    }

    public function testPaymentServiceEstConstruitAvecUneCleVide(): void
    {
        $_ENV['STRIPE_SECRET_KEY'] = '';

        $this->assertInstanceOf(PaymentService::class, $this->service());
    }

    private function service(): PaymentService
    {
        $root = dirname(__DIR__, 2);
        defined('BASE_PATH') || define('BASE_PATH', $root);
        require_once $root . '/bootstrap/container.php';

        return astral_shop_container()->make(PaymentService::class);
    }
}
