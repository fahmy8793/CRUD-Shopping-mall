<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class CustomerController extends Controller
{
    public function index(Request $request) {
        // Optional filters
        $q = Customer::with('images');

        if ($request->filled('status')) {
            $status = $request->query('status'); // Active/Expired
            $today = now()->toDateString();
            if ($status === 'Active') {
                $q->where(function($x) use ($today){
                    $x->whereNull('end_date')->orWhere('end_date','>=',$today);
                });
            } elseif ($status === 'Expired') {
                $q->whereNotNull('end_date')->where('end_date','<',$today);
            }
        }

        if ($request->filled('search')) {
            $s = $request->query('search');
            $q->where(function($x) use ($s){
                $x->where('brand_name','like',"%$s%")
                  ->orWhere('company_name','like',"%$s%")
                  ->orWhere('tax_number','like',"%$s%")
                  ->orWhere('contact_name','like',"%$s%")
                  ->orWhere('contact_phone','like',"%$s%");
            });
        }

        return $q->orderByDesc('id')->get();
    }

    public function store(Request $request) {
        $data = $request->validate([
            'brand_name' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'tax_number' => 'required|string|max:255|unique:customers,tax_number',
            'contact_name' => 'required|string|max:255',
            'contact_phone' => 'required|string|max:50',
            'company_address' => 'required|string',
            'building' => 'required|string|max:255',
            'floor' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $customer = Customer::create($data);
        return response()->json($customer->load('images'), 201);
    }

    public function show($id) {
        return Customer::with('images')->findOrFail($id);
    }

    public function update(Request $request, $id) {
        $customer = Customer::findOrFail($id);

        $data = $request->validate([
            'brand_name' => 'sometimes|required|string|max:255',
            'company_name' => 'sometimes|required|string|max:255',
            'tax_number' => 'sometimes|required|string|max:255|unique:customers,tax_number,'.$customer->id,
            'contact_name' => 'sometimes|required|string|max:255',
            'contact_phone' => 'sometimes|required|string|max:50',
            'company_address' => 'sometimes|required|string',
            'building' => 'sometimes|required|string|max:255',
            'floor' => 'sometimes|required|string|max:255',
            'start_date' => 'sometimes|required|date',
            'end_date' => 'nullable|date',
        ]);

        // If both dates exist, enforce ordering
        $start = $data['start_date'] ?? $customer->start_date;
        $end = $data['end_date'] ?? $customer->end_date;
        if ($end && $start && $end < $start) {
            return response()->json(['message' => 'end_date must be >= start_date'], 422);
        }

        $customer->update($data);
        return $customer->fresh()->load('images');
    }

    public function destroy($id) {
        $customer = Customer::with('images')->findOrFail($id);
        // Deleting customer will cascade delete images rows; file deletion handled elsewhere if you want
        $customer->delete();
        return response()->noContent();
    }

    // Tenant identification PDF with QR
    public function tenantCard($id) {
        $customer = Customer::with('images')->findOrFail($id);

        $tenantUrl = url("/tenant/{$customer->id}"); // QR payload
        $qrBase64 = base64_encode(
            QrCode::format('png')->size(220)->margin(1)->generate($tenantUrl)
        );

        $pdf = Pdf::loadView('pdf.tenant-card', [
            'customer' => $customer,
            'tenantUrl' => $tenantUrl,
            'qrBase64' => $qrBase64,
        ])->setPaper('a4');

        return $pdf->download("tenant_{$customer->id}.pdf");
    }
}
