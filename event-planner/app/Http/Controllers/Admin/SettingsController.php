<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\User;

class SettingsController extends Controller
{
    public function index()
    {
        // Load settings with fallbacks
        $logActivity = Setting::getValue('vendors.cleanup.log_activity', config('vendors.cleanup.log_activity'));
        $reportRecipients = Setting::getValue('vendors.cleanup.report_recipients', config('vendors.cleanup.report_recipients'));
        $systemUserId = Setting::getValue('vendors.cleanup.system_user_id', config('vendors.cleanup.system_user_id'));

        $systemUsers = User::whereNotNull('email')->pluck('email', 'id');

        return view('admin.settings', compact('logActivity', 'reportRecipients', 'systemUserId', 'systemUsers'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'log_activity' => 'nullable|boolean',
            'report_recipients' => 'nullable|string',
            'system_user_id' => 'nullable|integer|exists:users,id',
        ]);

        Setting::setValue('vendors.cleanup.log_activity', (bool) ($data['log_activity'] ?? false));
        Setting::setValue('vendors.cleanup.report_recipients', $data['report_recipients'] ?? null);
        Setting::setValue('vendors.cleanup.system_user_id', $data['system_user_id'] ?? null);

        return redirect()->route('admin.settings.index')->with('success', 'Settings saved.');
    }
}
