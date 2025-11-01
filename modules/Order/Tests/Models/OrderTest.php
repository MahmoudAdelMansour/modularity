<?php

namespace Modules\Order\Tests\Models;
use Tests\TestCase;

class OrderTest extends TestCase
{
    public function test_it_creates_an_order()
    {
        $order = new \Modules\Order\Models\Order();
        dump($order);
        $this->assertTrue(true);
    }
}
