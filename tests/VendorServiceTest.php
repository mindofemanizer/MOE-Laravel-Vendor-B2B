<?php

use Moe\VendorB2B\Models\PurchaseOrder;
use Moe\VendorB2B\Models\Vendor;

beforeEach(function () {
    $userClass = config('vendor-b2b.models.user');
    $this->user = $userClass::create(['name' => 'Test', 'email' => 'test@test.com', 'password' => bcrypt('secret')]);
});

it('can create vendor', function () {
    $vendor = Vendor::create([
        'user_id' => $this->user->id,
        'name' => 'PT Supplier Sejahtera',
        'business_type' => 'supplier',
    ]);

    expect($vendor)->toBeInstanceOf(Vendor::class);
    expect($vendor->name)->toEqual('PT Supplier Sejahtera');
});

it('can create purchase order', function () {
    $vendor = Vendor::create(['user_id' => $this->user->id, 'name' => 'PT Supplier', 'business_type' => 'supplier']);

    $po = PurchaseOrder::create([
        'vendor_id' => $vendor->id,
        'subtotal' => 100000,
        'tax' => 11000,
        'total' => 111000,
        'status' => 'draft',
    ]);

    expect($po)->toBeInstanceOf(PurchaseOrder::class);
    expect($po->status)->toEqual('draft');
});

it('can approve purchase order', function () {
    $vendor = Vendor::create(['user_id' => $this->user->id, 'name' => 'PT Supplier', 'business_type' => 'supplier']);

    $po = PurchaseOrder::create([
        'vendor_id' => $vendor->id,
        'subtotal' => 50000,
        'tax' => 5500,
        'total' => 55500,
        'status' => 'draft',
    ]);

    $po->update(['status' => 'approved']);
    expect($po->fresh()->status)->toEqual('approved');
});
