<?php

namespace App\Http\Controllers;

use App\Http\Requests\ShipmentRequest;
use App\Http\Resources\ShipmentResource;
use Shipment;

class ShipmentController extends Controller
{
    public function index()
    {
        return ShipmentResource::collection(Shipment::all());
    }

    public function store(ShipmentRequest $request)
    {
        return new ShipmentResource(Shipment::create($request->validated()));
    }

    public function show(Shipment $shipment)
    {
        return new ShipmentResource($shipment);
    }

    public function update(ShipmentRequest $request, Shipment $shipment)
    {
        $shipment->update($request->validated());

        return new ShipmentResource($shipment);
    }

    public function destroy(Shipment $shipment)
    {
        $shipment->delete();

        return response()->json();
    }
}
