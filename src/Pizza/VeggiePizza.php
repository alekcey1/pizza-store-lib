<?php

declare(strict_types=1);

namespace Alx\PizzaStoreLib\Pizza;

use Alx\PizzaStoreLib\Pizza;

class VeggiePizza extends Pizza
{
    public function __construct()
    {
        $this->name = 'Veggie';
        $this->sauce = 'Pesto';
        $this->toppings = ['Bell Pepper', 'Onion', 'Mushroom'];
    }
}
