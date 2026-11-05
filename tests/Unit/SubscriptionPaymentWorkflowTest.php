<?php

namespace Tests\\Unit;

use App\\Models\\SubscriptionPayment;
use PHPUnit\\Framework\\TestCase;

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
        $this->assertSame('chapa_gateway', $payment->payment_flow);
        $this->assertSame('awaiting_chapa_confirmation', $payment->payment_state);
    }

    public function test_pending_manual_payment_remains_an_admin_review_item(): void
    {
        $payment = new SubscriptionPayment([
            'payment_method' => 'Telebirr',
            'status' => 'pending',
        ]);

        $this->assertFalse($payment->isChapaPayment());
        $this->assertTrue($payment->requiresAdminReview());
        $this->assertTrue($payment->isActionable());
        $this->assertSame('Pending Administrator Review', $payment->status_label);
        $this->assertSame('manual_review', $payment->payment_flow);
        $this->assertSame('awaiting_admin_review', $payment->payment_state);
    }

    public function test_chapa_method_check_is_case_insensitive(): void
    {
        $payment = new SubscriptionPayment([
            'payment_method' => ' cHaPa ',
            'status' => 'pending',
        ]);

        $this->assertTrue($payment->isChapaPayment());
        $this->assertFalse($payment->requiresAdminReview());
    }
}
