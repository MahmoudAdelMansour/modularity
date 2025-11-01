<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderLineRequest;
use App\Http\Resources\OrderLineResource;
use OrderLine;

class OrderLineController extends Controller
{
    public function index()
    {
        return OrderLineResource::collection(OrderLine::all());
    }

    public function store(OrderLineRequest $request)
    {
        return new OrderLineResource(OrderLine::create($request->validated()));
    }

    public function show(OrderLine $orderLine)
    {
        return new OrderLineResource($orderLine);
    }

    public function update(OrderLineRequest $request, OrderLine $orderLine)
    {
        $orderLine->update($request->validated());

        return new OrderLineResource($orderLine);
    }

    public function destroy(OrderLine $orderLine)
    {
        $orderLine->delete();

        return response()->json();
    }
}
