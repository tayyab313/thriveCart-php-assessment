<?php
namespace Acme;

use InvalidArgumentException;

class Basket {
    private array $items = [];
    private array $catalogue;
    private DeliveryRuleInterface $deliveryRule;
    /** @var OfferInterface[] */
    private array $offers;

    public function __construct(array $catalogue, DeliveryRuleInterface $deliveryRule, array $offers = []) {
        $this->catalogue = $catalogue;
        $this->deliveryRule = $deliveryRule;
        $this->offers = $offers;
    }

    public function total(): float {
        $subtotal = 0.0;

        foreach ($this->items as $code) {
            $subtotal += $this->catalogue[$code]->price;
        }

        foreach ($this->offers as $offer) {
            $subtotal -= $offer->apply($this->items, $this->catalogue);
        }

        // ✅ consistent with interface
        $subtotal += $this->deliveryRule->calculate($subtotal);

        return round($subtotal, 2);
    }

    public function add(string $code): void {
        if (!isset($this->catalogue[$code])) {
            throw new InvalidArgumentException("Unknown product code: $code");
        }
        $this->items[] = $code;
    }
}
