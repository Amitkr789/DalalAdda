<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Models\SiteSettingHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class SiteSettingController extends Controller
{
    // Naye fonts yahin add karo — dropdown aur validation dono isi list se chalte hain
    public const ALLOWED_FONTS = [
        'Inter', 'Poppins', 'Space Grotesk', 'Playfair Display', 'Roboto',
        'Montserrat', 'Nunito', 'Work Sans', 'Manrope', 'DM Sans', 'Outfit',
        'Sora', 'Lato', 'Raleway',
    ];

    protected const SNAPSHOT_FIELDS = [
        'site_name', 'logo', 'favicon', 'primary_color',
        'secondary_color', 'accent_color', 'heading_font', 'body_font',
    ];

protected function uploadPath(): string
{
    $path = base_path('../public_html/uploads/site');

    if (!is_dir($path)) {
        if (!mkdir($path, 0755, true) && !is_dir($path)) {
            throw new \RuntimeException(
                'Unable to create upload directory: ' . $path
            );
        }
    }

    if (!is_writable($path)) {
        throw new \RuntimeException(
            'Upload directory is not writable: ' . $path
        );
    }

    return $path;
}

    /*
    ==================================================
    EDIT — settings page + version history
    ==================================================
    */
    public function edit()
    {
        $setting   = SiteSetting::current();
        $histories = $setting->histories()->with('changedBy')->paginate(8);

        return view('admin.pages.site-settings', [
            'setting'   => $setting,
            'histories' => $histories,
            'fonts'     => self::ALLOWED_FONTS,
        ]);
    }

    /*
    ==================================================
    UPDATE — naya save, purana state history me chala jayega
    ==================================================
    */
    public function update(Request $request)
    {
       $validator = Validator::make($request->all(), [
    'site_name' => [
        'nullable',
        'string',
        'max:100',
    ],

    'primary_color' => [
        'nullable',
        'regex:/^#(?:[A-Fa-f0-9]{3}|[A-Fa-f0-9]{6})$/',
    ],

    'secondary_color' => [
        'nullable',
        'regex:/^#(?:[A-Fa-f0-9]{3}|[A-Fa-f0-9]{6})$/',
    ],

    'accent_color' => [
        'nullable',
        'regex:/^#(?:[A-Fa-f0-9]{3}|[A-Fa-f0-9]{6})$/',
    ],

    'heading_font' => [
        'nullable',
        Rule::in(self::ALLOWED_FONTS),
    ],

    'body_font' => [
        'nullable',
        Rule::in(self::ALLOWED_FONTS),
    ],

    'logo' => [
        'nullable',
        'image',
        'max:2048',
    ],

    'favicon' => [
        'nullable',
        'image',
        'max:512',
    ],
]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $setting = SiteSetting::current();

        // ── Change apply karne se pehle current state history me save karo ──
        $this->pushHistory($setting, $this->describeChanges($request, $setting));

        $data = $request->only([
            'site_name', 'primary_color', 'secondary_color', 'accent_color',
            'heading_font', 'body_font',
        ]);

        // Purani logo/favicon file DELETE nahi karte — history restore ke liye zaroori hai
        if ($request->hasFile('logo')) {
            $data['logo'] = $this->storeUpload($request->file('logo'), 'logo');
        }

        if ($request->hasFile('favicon')) {
            $data['favicon'] = $this->storeUpload($request->file('favicon'), 'favicon');
        }

        $setting->fill($data)->save();

        return response()->json([
            'status'  => true,
            'message' => 'Site settings updated successfully',
            'setting' => $setting->fresh(),
        ]);
    }

    /*
    ==================================================
    RESTORE — kisi purani history entry par wapas jao (UNDO)
    ==================================================
    */
    public function restore(SiteSettingHistory $history)
    {
        $setting = SiteSetting::current();

        // Restore se pehle bhi current state ko history me safe rakho,
        // taaki restore khud bhi undo ho sake
        $this->pushHistory($setting, 'Auto-saved before restore');

        $setting->fill($history->data)->save();

        return response()->json([
            'status'  => true,
            'message' => 'Previous version restored successfully',
            'setting' => $setting->fresh(),
        ]);
    }

    /*
    ==================================================
    RESET TO DEFAULTS — colors/fonts factory default par
    (logo/favicon/site_name touch nahi hote)
    ==================================================
    */
    public function resetDefaults()
    {
        $setting = SiteSetting::current();

        $this->pushHistory($setting, 'Auto-saved before reset to defaults');

        $setting->fill([
            'primary_color'   => '#ff2e88',
            'secondary_color' => '#1B1D24',
            'accent_color'    => '#FF5A36',
            'heading_font'    => 'Space Grotesk',
            'body_font'       => 'Inter',
        ])->save();

        return response()->json([
            'status'  => true,
            'message' => 'Defaults restored',
            'setting' => $setting->fresh(),
        ]);
    }

    /*
    ==================================================
    DELETE — ek purani history row hata do
    (sirf record delete hota hai, uploaded file disk par rehti hai)
    ==================================================
    */
    public function destroyHistory(SiteSettingHistory $history)
    {
        $history->delete();

        return response()->json(['status' => true]);
    }

    /*
    ==================================================
    HELPERS
    ==================================================
    */
    protected function pushHistory(SiteSetting $setting, string $note): void
    {
        SiteSettingHistory::create([
            'site_setting_id' => $setting->id,
            'data'            => array_intersect_key($setting->toArray(), array_flip(self::SNAPSHOT_FIELDS)),
            'changed_by'      => auth()->id(),
            'note'            => $note,
        ]);
    }

    protected function describeChanges(Request $request, SiteSetting $setting): string
    {
        $parts = [];

        if ($request->hasFile('logo'))    $parts[] = 'Logo';
        if ($request->hasFile('favicon')) $parts[] = 'Favicon';

        foreach ([
            'primary_color'   => 'Primary color',
            'secondary_color' => 'Secondary color',
            'accent_color'    => 'Accent color',
            'heading_font'    => 'Heading font',
            'body_font'       => 'Body font',
            'site_name'       => 'Site name',
        ] as $field => $label) {
            if ($request->filled($field) && $request->input($field) !== $setting->{$field}) {
                $parts[] = $label;
            }
        }

        return $parts ? implode(', ', $parts) . ' updated' : 'Settings updated';
    }

    protected function storeUpload($file, string $prefix): string
{
    $directory = $this->uploadPath();

    if (!is_writable($directory)) {
        throw new \RuntimeException(
            'Upload directory is not writable: ' . $directory
        );
    }

    $extension = strtolower(
        $file->getClientOriginalExtension()
    );

    if (!in_array($extension, [
        'jpg',
        'jpeg',
        'png',
        'webp',
        'gif',
        'svg'
    ], true)) {
        throw new \RuntimeException(
            'Invalid image format: ' . $extension
        );
    }

    $name = $prefix . '_' . uniqid('', true) . '.' . $extension;

    $file->move($directory, $name);

    return $name;
}
}
