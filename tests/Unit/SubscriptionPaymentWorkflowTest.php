<?php

namespace Tests\Unit;

use App\Models\SubscriptionPayment;
use PHPUnit\Framework\TestCase;

class SubscriptionPaymentWorkflowTest extends TestCase
{
    public function test_pending_chapa_payment_is_not_an_admin_review_item(): void
    {
        $payment = new SubscriptionPayment([
            'payment_method' => 'Chapa',
            'status' => 'pending',
        ]);

        $this->assertTrue($payment->isChapaPayment());
        $this->assertFalse($payment->requiresAdminReview());
        $this->assertFalse($payment->isActionable());
        $this->assertSame('Awaiting Chapa Confirmation', $payment->status_label);
    }

    public function test_pending_manual_payment_still_requires_admin_review(): void
    {
        $payment = new SubscriptionPayment([
            'payment_method' => 'Telebirr',
            'status' => 'pending',
        ]);

        $this->assertFalse($payment->isChapaPayment());
        $this->assertTrue($payment->requiresAdminReview());
        $this->assertTrue($payment->isActionable());
        $this->assertSame('Pending Administrator Review', $payment->status_label);
    }
}
