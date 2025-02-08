<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    /**
     * Display the settings dashboard.
     */
    public function index()
    {
        return view('admin.settings.index');
    }

    /**
     * Update general settings.
     */
    public function updateGeneral(Request $request)
    {
        $validated = $request->validate([
            'app_name' => 'required|string|max:255',
            'app_description' => 'nullable|string',
            'company_name' => 'required|string|max:255',
            'company_address' => 'nullable|string',
            'support_email' => 'required|email',
            'timezone' => 'required|string|timezone',
            'date_format' => 'required|string',
            'time_format' => 'required|string',
        ]);

        foreach ($validated as $key => $value) {
            setting([$key => $value])->save();
        }

        Cache::tags(['settings'])->flush();

        return back()->with('success', 'General settings updated successfully.');
    }

    /**
     * Update email settings.
     */
    public function updateEmail(Request $request)
    {
        $validated = $request->validate([
            'mail_driver' => 'required|string|in:smtp,sendmail,mailgun,ses,postmark',
            'mail_host' => 'required|string',
            'mail_port' => 'required|integer',
            'mail_username' => 'required|string',
            'mail_password' => 'required|string',
            'mail_encryption' => 'required|string|in:tls,ssl',
            'mail_from_address' => 'required|email',
            'mail_from_name' => 'required|string',
        ]);

        foreach ($validated as $key => $value) {
            setting([$key => $value])->save();
            Config::set('mail.' . str_replace('mail_', '', $key), $value);
        }

        Cache::tags(['settings'])->flush();

        return back()->with('success', 'Email settings updated successfully.');
    }

    /**
     * Update integration settings.
     */
    public function updateIntegrations(Request $request)
    {
        $validated = $request->validate([
            'google_analytics_id' => 'nullable|string',
            'facebook_pixel_id' => 'nullable|string',
            'recaptcha_site_key' => 'nullable|string',
            'recaptcha_secret_key' => 'nullable|string',
            'stripe_key' => 'nullable|string',
            'stripe_secret' => 'nullable|string',
        ]);

        foreach ($validated as $key => $value) {
            setting([$key => $value])->save();
        }

        Cache::tags(['settings'])->flush();

        return back()->with('success', 'Integration settings updated successfully.');
    }

    /**
     * Update security settings.
     */
    public function updateSecurity(Request $request)
    {
        $validated = $request->validate([
            'enable_2fa' => 'required|boolean',
            'session_lifetime' => 'required|integer|min:1',
            'password_expiry_days' => 'required|integer|min:0',
            'login_attempts' => 'required|integer|min:1',
            'lockout_minutes' => 'required|integer|min:1',
        ]);

        foreach ($validated as $key => $value) {
            setting([$key => $value])->save();
        }

        Cache::tags(['settings'])->flush();

        return back()->with('success', 'Security settings updated successfully.');
    }

    /**
     * Update backup settings.
     */
    public function updateBackup(Request $request)
    {
        $validated = $request->validate([
            'backup_enabled' => 'required|boolean',
            'backup_frequency' => 'required|string|in:daily,weekly,monthly',
            'backup_retention_days' => 'required|integer|min:1',
            'backup_notification_email' => 'required|email',
        ]);

        foreach ($validated as $key => $value) {
            setting([$key => $value])->save();
        }

        Cache::tags(['settings'])->flush();

        return back()->with('success', 'Backup settings updated successfully.');
    }

    /**
     * Create a new backup.
     */
    public function createBackup()
    {
        try {
            // Dispatch backup job
            dispatch(new \App\Jobs\CreateBackupJob());

            return back()->with('success', 'Backup process started. You will be notified when it\'s complete.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to start backup process: ' . $e->getMessage());
        }
    }

    /**
     * Download a backup file.
     */
    public function downloadBackup($filename)
    {
        $path = Storage::disk('backups')->path($filename);

        if (!Storage::disk('backups')->exists($filename)) {
            return back()->with('error', 'Backup file not found.');
        }

        return response()->download($path);
    }

    /**
     * Delete a backup file.
     */
    public function deleteBackup($filename)
    {
        if (!Storage::disk('backups')->exists($filename)) {
            return back()->with('error', 'Backup file not found.');
        }

        Storage::disk('backups')->delete($filename);

        return back()->with('success', 'Backup deleted successfully.');
    }
}
