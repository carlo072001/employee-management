<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    private const DEFAULTS = [
        'company_name' => ['name' => 'Company name', 'value' => 'MarcoHR Company'],
        'company_address' => ['name' => 'Company address', 'value' => ''],
        'office_start_time' => ['name' => 'Office start time', 'value' => '09:00'],
        'office_end_time' => ['name' => 'Office end time', 'value' => '17:00'],
        'late_grace_minutes' => ['name' => 'Late grace period (minutes)', 'value' => '0'],
        'allow_manual_attendance' => ['name' => 'Allow manual attendance records', 'value' => true],
    ];

    public function index(): View
    {
        $settings = collect(self::DEFAULTS)->mapWithKeys(function (array $default, string $key): array {
            $stored = SystemSetting::firstOrCreate(['key' => $key], ['value' => ['value' => $default['value']]]);

            return [$key => $stored->value['value'] ?? $default['value']];
        });

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:150'],
            'company_address' => ['nullable', 'string', 'max:1000'],
            'office_start_time' => ['required', 'date_format:H:i'],
            'office_end_time' => ['required', 'date_format:H:i', 'after:office_start_time'],
            'late_grace_minutes' => ['required', 'integer', 'min:0', 'max:240'],
            'allow_manual_attendance' => ['nullable', 'boolean'],
        ]);

        foreach (self::DEFAULTS as $key => $default) {
            $value = match ($key) {
                'allow_manual_attendance' => (bool) ($validated[$key] ?? false),
                'late_grace_minutes' => (string) $validated[$key],
                default => $validated[$key] ?? $default['value'],
            };

            SystemSetting::updateOrCreate(['key' => $key], ['value' => ['value' => $value]]);
        }

        return redirect()->route('settings.index')->with('status', 'Settings saved.');
    }
}
