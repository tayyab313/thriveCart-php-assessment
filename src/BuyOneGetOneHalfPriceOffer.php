<?php
namespace Acme;

class BuyOneGetOneHalfPriceOffer implements OfferInterface {
    private string $productCode;

    public function __construct(string $productCode) {
        $this->productCode = $productCode;
    }

    /**
     * @param string[] $items
     * @param array<string, Product> $catalogue
     */
    public function apply(array $items, array $catalogue): float {
        $count = 0;
        foreach ($items as $code) {
            if ($code === $this->productCode) {
                $count++;
            }
        }

        if ($count < 2) {
            return 0.0;
        }

        $productPrice = $catalogue[$this->productCode]->price;

        // Every second item half price
        $discountedItems = intdiv($count, 2);
        $discount = $discountedItems * ($productPrice / 2);

        return round($discount, 2);
    }
}
