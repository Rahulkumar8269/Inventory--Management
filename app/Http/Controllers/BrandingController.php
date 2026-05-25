<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Branding;
use Illuminate\Support\Facades\Storage;

class BrandingController extends Controller {
    
    public function showPage() {
        // Sirf site_logo nikaalein
        $branding = Branding::where('key_name', 'site_logo')->first();
        return view('settings.company_setting.index', compact('branding'));
    }

    public function uploadLogo(Request $request) {
        // 1. Validation
        $request->validate([
            'logo_image' => 'required|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
        ]);

        if ($request->hasFile('logo_image')) {
            // 2. Purana record check karein (taaki purani file delete kar sakein)
            $oldBranding = Branding::where('key_name', 'site_logo')->first();

            if ($oldBranding && $oldBranding->file_path) {
                // Purani file storage se delete karein agar exist karti hai
                Storage::disk('public')->delete($oldBranding->file_path);
            }

            // 3. Nayi file save karein
            $file = $request->file('logo_image');
            $name = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('brand_assets', $name, 'public');

            // 4. Database update ya create karein
            Branding::updateOrCreate(
                ['key_name' => 'site_logo'],
                ['file_path' => $path]
            );
        }

        return back()->with('success', 'Logo updated successfully!');
    }
}