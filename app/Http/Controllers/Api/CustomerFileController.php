<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CustomerFileController extends Controller
{
    public function uploadLogo(Request $request, $id) {
        $customer = Customer::findOrFail($id);

        $request->validate([
            'logo' => 'required|image|max:2048', // 2MB
        ]);

        // Remove old logo file (optional)
        if ($customer->brand_logo_path && Storage::disk('public')->exists($customer->brand_logo_path)) {
            Storage::disk('public')->delete($customer->brand_logo_path);
        }

        $path = $request->file('logo')->store('customers/logos', 'public');
        $customer->update(['brand_logo_path' => $path]);

        return response()->json([
            'brand_logo_path' => $path,
            'brand_logo_url' => url('storage/'.$path),
        ]);
    }

    public function uploadImages(Request $request, $id) {
        Customer::findOrFail($id);

        $request->validate([
            'images' => 'required',
            'images.*' => 'image|max:4096', // each 4MB
        ]);

        $created = [];
        foreach ($request->file('images') as $file) {
            $path = $file->store('customers/images', 'public');
            $created[] = CustomerImage::create([
                'customer_id' => $id,
                'image_path' => $path,
            ]);
        }

        return response()->json($created, 201);
    }

    public function deleteImage($id, $imageId) {
        Customer::findOrFail($id);
        $img = CustomerImage::where('customer_id',$id)->findOrFail($imageId);

        if (Storage::disk('public')->exists($img->image_path)) {
            Storage::disk('public')->delete($img->image_path);
        }
        $img->delete();

        return response()->noContent();
    }
}
