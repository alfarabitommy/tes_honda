<?php

namespace App\Http\Controllers;

use App\Models\MasterCustomer;
use App\Http\Requests\StoreMasterCustomerRequest;
use Illuminate\Http\Request;

class MasterCustomerController extends Controller
{
    public function index()
    {
        return view('master-customer.index');
    }

    public function data()
    {
        $customers = MasterCustomer::orderBy('KodeCustomer')->get();

        return response()->json([
            'data' => $customers,
        ]);
    }

    public function store(StoreMasterCustomerRequest $request)
    {
        $customer = MasterCustomer::create($request->validated());

        return response()->json([
            'message' => 'Data customer berhasil ditambahkan.',
            'data'    => $customer,
        ], 201);
    }

    public function update(StoreMasterCustomerRequest $request, $masterCustomer)
    {
        $customer = MasterCustomer::findOrFail($masterCustomer);
        $customer->update($request->validated());

        return response()->json([
            'message' => 'Data customer berhasil diperbarui.',
            'data'    => $customer,
        ]);
    }

    public function destroy($masterCustomer)
    {
        MasterCustomer::findOrFail($masterCustomer)->delete();

        return response()->json([
            'message' => 'Data customer berhasil dihapus.',
        ]);
    }
}
