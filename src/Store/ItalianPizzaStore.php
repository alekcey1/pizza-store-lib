<?php

declare(strict_types=1);

namespace Alx\PizzaStoreLib\Store;

use Alx\PizzaStoreLib\Pizza;
use Alx\PizzaStoreLib\Pizza\MargheritaPizza;
use Alx\PizzaStoreLib\Pizza\PepperoniPizza;
use Alx\PizzaStoreLib\Pizza\VeggiePizza;
use Alx\PizzaStoreLib\PizzaStore;

class ItalianPizzaStore extends PizzaStore
{
    protected function createPizza(string $type): Pizza
    {
        return match ($type) {
            'margherita' => new MargheritaPizza(),
            'pepperoni' => new PepperoniPizza(),
            'veggie' => new VeggiePizza(),
            default => throw new \InvalidArgumentException("Unknown pizza type: {$type}"),
        };
    }
}
