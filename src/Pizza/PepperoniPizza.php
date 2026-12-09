<?php

declare(strict_types=1);

namespace Alx\PizzaStoreLib\Pizza;

use Alx\PizzaStoreLib\Pizza;

class PepperoniPizza extends Pizza
{
    public function __construct()
    {
        $this->name = 'Pepperoni';
        $this->sauce = 'Tomato';
        $this->toppings = ['Pepperoni', 'Cheese'];
    }
}
