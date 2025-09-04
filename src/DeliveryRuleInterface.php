<?php
namespace Acme;

interface DeliveryRuleInterface {
    public function calculate(float $subtotal): float;
}
