<?php
namespace Acme\Tests;

use PHPUnit\Framework\TestCase;
use Acme\{Product, Basket, DeliveryRule, BuyOneGetOneHalfPriceOffer};

class BasketTest extends TestCase {
    private array $catalogue;
    private DeliveryRule $deliveryRule;
    private array $offers;

    protected function setUp(): void {
        $this->catalogue = [
            "R01" => new Product("R01", "Red Widget", 32.95),
            "G01" => new Product("G01", "Green Widget", 24.95),
            "B01" => new Product("B01", "Blue Widget", 7.95),
        ];
        $this->deliveryRule = new DeliveryRule();
        $this->offers = [new BuyOneGetOneHalfPriceOffer("R01")];
    }

    public function testExampleOne() {
        $basket = new Basket($this->catalogue, $this->deliveryRule, $this->offers);
        $basket->add("B01");
        $basket->add("G01");
        $this->assertEquals(37.85, $basket->total());
    }

    public function testExampleTwo() {
        $basket = new Basket($this->catalogue, $this->deliveryRule, $this->offers);
        $basket->add("R01");
        $basket->add("R01");
        $this->assertEquals(54.37, $basket->total());
    }

    public function testExampleThree() {
        $basket = new Basket($this->catalogue, $this->deliveryRule, $this->offers);
        $basket->add("R01");
        $basket->add("G01");
        $this->assertEquals(60.85, $basket->total());
    }

    public function testExampleFour() {
        $basket = new Basket($this->catalogue, $this->deliveryRule, $this->offers);
        $basket->add("B01");
        $basket->add("B01");
        $basket->add("R01");
        $basket->add("R01");
        $basket->add("R01");
        $this->assertEquals(98.27, $basket->total());
    }
}
