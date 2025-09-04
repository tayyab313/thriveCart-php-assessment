<?php
namespace Acme;

interface OfferInterface {
    public function apply(array $items, array $catalogue): float;
}
