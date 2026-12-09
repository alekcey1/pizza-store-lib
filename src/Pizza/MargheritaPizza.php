<?php

declare(strict_types=1);

namespace Alx\PizzaStoreLib\Pizza;

use Alx\PizzaStoreLib\Pizza;

class MargheritaPizza extends Pizza
{
    public function __construct()
    {
        $this->name = 'Margherita';
        $this->sauce = 'Tomato';
        $this->toppings = ['Mozzarella', 'Basil'];
    }
}
