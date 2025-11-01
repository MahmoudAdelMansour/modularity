<?php

namespace Tests\Modules\Order\Models;
use JetBrains\PhpStorm\NoReturn;
use Tests\TestCase;

class OrderTest extends TestCase
{


    public function test_it_creates_and_order()
    {
        $order = new Order();

        dump($order);
        $this->assertTrue(true);
    }
}
