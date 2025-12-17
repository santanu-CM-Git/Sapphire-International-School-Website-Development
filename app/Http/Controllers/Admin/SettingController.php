<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    public function index()
    {
        $settings = $this->getAllSettings();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'header_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'sub_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'header_contact_number' => 'nullable|string|max:20',
            'header_video_url' => 'nullable|url',
            'cross_header_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'cross_sub_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'cross_header_contact_number' => 'nullable|string|max:20',
            'cross_header_video_url' => 'nullable|url',
            'anand_header_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'anand_sub_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'anand_header_contact_number' => 'nullable|string|max:20',
            'anand_header_video_url' => 'nullable|url',
            'footer_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'footer_about_text' => 'nullable|string',
            'copyright_text' => 'nullable|string',
            'facebook_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'twitter_url' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'terms_conditions_url' => 'nullable|string|max:255',
            'privacy_policy_url' => 'nullable|string|max:255',
            'quick_link_one' => 'nullable|array',
            'quick_link_one.*.name' => 'nullable|string|max:255',
            'quick_link_one.*.url' => 'nullable|string|max:255',
            'quick_link_two' => 'nullable|array',
            'quick_link_two.*.name' => 'nullable|string|max:255',
            'quick_link_two.*.url' => 'nullable|string|max:255',
            // Crossings Republik specific quick links
            'quick_link_one_crossings' => 'nullable|array',
            'quick_link_one_crossings.*.name' => 'nullable|string|max:255',
            'quick_link_one_crossings.*.url' => 'nullable|string|max:255',
            'quick_link_two_crossings' => 'nullable|array',
            'quick_link_two_crossings.*.name' => 'nullable|string|max:255',
            'quick_link_two_crossings.*.url' => 'nullable|string|max:255',
            // Anand Vihar Delhi specific quick links
            'quick_link_one_anand' => 'nullable|array',
            'quick_link_one_anand.*.name' => 'nullable|string|max:255',
            'quick_link_one_anand.*.url' => 'nullable|string|max:255',
            'quick_link_two_anand' => 'nullable|array',
            'quick_link_two_anand.*.name' => 'nullable|string|max:255',
            'quick_link_two_anand.*.url' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $this->handleFileUploads($request);
            $this->updateSimpleSettings($request);
            $this->updateArraySettings($request);

            Cache::forget('site_settings_resolved');

            return redirect()->back()->with('success', 'Settings updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error updating settings: ' . $e->getMessage());
        }
    }

    private function handleFileUploads(Request $request)
    {
        // Header logo
        if ($request->hasFile('header_logo')) {
            $headerLogo = $this->uploadFile($request->file('header_logo'), 'logos');
            $this->updateOrCreateSetting('header_logo', $headerLogo);
        } elseif ($request->filled('header_logo_existing')) {
            $this->updateOrCreateSetting('header_logo', $request->input('header_logo_existing'));
        }

        // Sub logo
        if ($request->hasFile('sub_logo')) {
            $subLogo = $this->uploadFile($request->file('sub_logo'), 'logos');
            $this->updateOrCreateSetting('sub_logo', $subLogo);
        } elseif ($request->filled('sub_logo_existing')) {
            $this->updateOrCreateSetting('sub_logo', $request->input('sub_logo_existing'));
        }

        // Footer logo
        if ($request->hasFile('footer_logo')) {
            $footerLogo = $this->uploadFile($request->file('footer_logo'), 'logos');
            $this->updateOrCreateSetting('footer_logo', $footerLogo);
        } elseif ($request->filled('footer_logo_existing')) {
            $this->updateOrCreateSetting('footer_logo', $request->input('footer_logo_existing'));
        }

        // Crossings Republik header logo
        if ($request->hasFile('cross_header_logo')) {
            $logo = $this->uploadFile($request->file('cross_header_logo'), 'logos');
            $this->updateOrCreateSetting('cross_header_logo', $logo);
        } elseif ($request->filled('cross_header_logo_existing')) {
            $this->updateOrCreateSetting('cross_header_logo', $request->input('cross_header_logo_existing'));
        }

        // Crossings Republik sub logo
        if ($request->hasFile('cross_sub_logo')) {
            $subLogo = $this->uploadFile($request->file('cross_sub_logo'), 'logos');
            $this->updateOrCreateSetting('cross_sub_logo', $subLogo);
        } elseif ($request->filled('cross_sub_logo_existing')) {
            $this->updateOrCreateSetting('cross_sub_logo', $request->input('cross_sub_logo_existing'));
        }

        // Anand Vihar header logo
        if ($request->hasFile('anand_header_logo')) {
            $logo = $this->uploadFile($request->file('anand_header_logo'), 'logos');
            $this->updateOrCreateSetting('anand_header_logo', $logo);
        } elseif ($request->filled('anand_header_logo_existing')) {
            $this->updateOrCreateSetting('anand_header_logo', $request->input('anand_header_logo_existing'));
        }

        // Anand Vihar sub logo
        if ($request->hasFile('anand_sub_logo')) {
            $subLogo = $this->uploadFile($request->file('anand_sub_logo'), 'logos');
            $this->updateOrCreateSetting('anand_sub_logo', $subLogo);
        } elseif ($request->filled('anand_sub_logo_existing')) {
            $this->updateOrCreateSetting('anand_sub_logo', $request->input('anand_sub_logo_existing'));
        }
    }

    private function updateSimpleSettings(Request $request)
    {
        $this->updateOrCreateSetting('header_contact_number', $request->input('header_contact_number'));
        $this->updateOrCreateSetting('header_video_url', $request->input('header_video_url'));
        $this->updateOrCreateSetting('cross_header_contact_number', $request->input('cross_header_contact_number'));
        $this->updateOrCreateSetting('cross_header_video_url', $request->input('cross_header_video_url'));
        $this->updateOrCreateSetting('anand_header_contact_number', $request->input('anand_header_contact_number'));
        $this->updateOrCreateSetting('anand_header_video_url', $request->input('anand_header_video_url'));
        $this->updateOrCreateSetting('footer_about_text', $request->input('footer_about_text'));
        $this->updateOrCreateSetting('copyright_text', $request->input('copyright_text'));
        $this->updateOrCreateSetting('facebook_url', $request->input('facebook_url'));
        $this->updateOrCreateSetting('linkedin_url', $request->input('linkedin_url'));
        $this->updateOrCreateSetting('twitter_url', $request->input('twitter_url'));
        $this->updateOrCreateSetting('instagram_url', $request->input('instagram_url'));
        $this->updateOrCreateSetting('terms_conditions_url', $request->input('terms_conditions_url'));
        $this->updateOrCreateSetting('privacy_policy_url', $request->input('privacy_policy_url'));
    }

    private function updateArraySettings(Request $request)
    {
        if ($request->has('quick_link_one')) {
            $this->updateOrCreateSetting('quick_link_one', $request->input('quick_link_one'), true);
        }
        if ($request->has('quick_link_two')) {
            $this->updateOrCreateSetting('quick_link_two', $request->input('quick_link_two'), true);
        }
        // Crossings Republik specific quick links
        if ($request->has('quick_link_one_crossings')) {
            $this->updateOrCreateSetting('quick_link_one_crossings', $request->input('quick_link_one_crossings'), true);
        }
        if ($request->has('quick_link_two_crossings')) {
            $this->updateOrCreateSetting('quick_link_two_crossings', $request->input('quick_link_two_crossings'), true);
        }
        // Anand Vihar Delhi specific quick links
        if ($request->has('quick_link_one_anand')) {
            $this->updateOrCreateSetting('quick_link_one_anand', $request->input('quick_link_one_anand'), true);
        }
        if ($request->has('quick_link_two_anand')) {
            $this->updateOrCreateSetting('quick_link_two_anand', $request->input('quick_link_two_anand'), true);
        }
    }

    private function uploadFile($file, $folder)
    {
        return $file->store("settings/$folder", 'public');
    }

    private function updateOrCreateSetting($key, $value, $isArray = false)
    {
        // Skip if completely empty/null
        if ($value === null || (is_string($value) && trim($value) === '')) {
            return;
        }

        if ($isArray) {
            // Remove empty items from arrays (e.g., empty quick links)
            $value = array_filter($value, function ($item) {
                if (is_array($item)) {
                    return !empty(array_filter($item, fn($v) => $v !== null && $v !== ''));
                }
                return $item !== null && $item !== '';
            });
        }

        Setting::updateOrCreate(
            ['key' => $key],
            ['value' => $isArray ? json_encode(array_values($value)) : $value] // reset indexes for JSON
        );
}

    private function getAllSettings(): array
    {
        $settings = [];

        Setting::all()->each(function (Setting $record) use (&$settings) {
            $rawValue = $record->getRawOriginal('value');
            
            // Handle JSON array fields (quick links, etc.)
            if (in_array($record->key, ['social_media', 'quick_link_one', 'quick_link_two', 'quick_link_one_crossings', 'quick_link_two_crossings', 'quick_link_one_anand', 'quick_link_two_anand', 'bottom_footer_menu'], true)) {
                $decodedValue = $this->decodeJsonArray($rawValue);
                $settings[$record->key] = is_array($decodedValue) ? $decodedValue : [];
                return;
            }

            // Handle site_settings (legacy JSON blob)
            if ($record->key === 'site_settings') {
                $decodedValue = $this->decodeJsonArray($rawValue);
                if (is_array($decodedValue)) {
                    $settings = array_merge($settings, $decodedValue);
                }
                return;
            }

            // For other fields, try to decode JSON, but fallback to raw value
            $decodedValue = $this->decodeJson($rawValue);
            $settings[$record->key] = $decodedValue ?? $rawValue;
        });

        return $settings;
    }

    /**
     * Decode JSON string to array, handling escaped JSON strings
     */
    private function decodeJsonArray(?string $value): ?array
    {
        if ($value === null || $value === '') {
            return null;
        }

        // Remove any leading/trailing quotes if present
        $value = trim($value);
        $length = strlen($value);
        if ($length >= 2 && (($value[0] === '"' && $value[$length - 1] === '"') || ($value[0] === "'" && $value[$length - 1] === "'"))) {
            $value = substr($value, 1, -1);
            // Unescape quotes
            $value = str_replace(['\"', "\\'"], ['"', "'"], $value);
        }

        // Try direct decode first
        $decoded = json_decode($value, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $this->unescapeArrayValues($decoded);
        }

        // If still a string after decode, try decoding again (in case it's double-encoded)
        if (is_string($decoded)) {
            $doubleDecoded = json_decode($decoded, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($doubleDecoded)) {
                return $this->unescapeArrayValues($doubleDecoded);
            }
        }

        return null;
    }

    /**
     * Recursively unescape slashes in array values
     */
    private function unescapeArrayValues(array $array): array
    {
        foreach ($array as $key => $value) {
            if (is_array($value)) {
                $array[$key] = $this->unescapeArrayValues($value);
            } elseif (is_string($value)) {
                // Unescape forward slashes (\/ becomes /)
                $array[$key] = str_replace('\/', '/', $value);
            }
        }
        return $array;
    }

    private function decodeJson(?string $value): array|string|null
    {
        if ($value === null || $value === '') {
            return null;
        }

        $decoded = json_decode($value, true);

        return json_last_error() === JSON_ERROR_NONE ? $decoded : $value;
    }
}
