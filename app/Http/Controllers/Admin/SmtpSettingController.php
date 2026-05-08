<?php
// app/Http/Controllers/Admin/SmtpSettingController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SmtpSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SmtpSettingController extends Controller
{
    public function index()
    {
        $smtpSetting = SmtpSetting::first();
        return view('admin.smtp-settings', compact('smtpSetting'));
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mailer' => 'required|string|in:smtp,sendmail,mailgun,ses,postmark',
            'host' => 'required_if:mailer,smtp|nullable|string',
            'port' => 'required_if:mailer,smtp|nullable|integer|min:1|max:65535',
            'username' => 'nullable|string',
            'password' => 'nullable|string',
            'encryption' => 'required_if:mailer,smtp|nullable|string|in:tls,ssl,null',
            'from_address' => 'required|email',
            'from_name' => 'required|string|max:255'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $smtpSetting = SmtpSetting::first();
            
            $data = $request->except(['_token', '_method']);
            
            // Encrypt password if provided
            if ($request->filled('password')) {
                $data['password'] = encrypt($request->password);
            } elseif ($smtpSetting && $request->password === null) {
                $data['password'] = $smtpSetting->password;
            }

            if ($smtpSetting) {
                $smtpSetting->update($data);
                $message = 'SMTP settings updated successfully!';
            } else {
                SmtpSetting::create($data);
                $message = 'SMTP settings saved successfully!';
            }

            // Update .env file dynamically
            $this->updateEnvFile($request);

            return redirect()->route('admin.smtp-settings')
                ->with('success', $message);
                
        } catch (\Exception $e) {
            Log::error('SMTP Settings Error: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to save SMTP settings: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function test(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'test_email' => 'required|email'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Please provide a valid email address']);
        }

        try {
            $smtpSetting = SmtpSetting::first();
            
            if (!$smtpSetting) {
                return response()->json(['success' => false, 'message' => 'No SMTP settings found. Please save settings first.']);
            }

            // Temporarily override mail configuration
            $config = [
                'driver' => $smtpSetting->mailer,
                'host' => $smtpSetting->host,
                'port' => $smtpSetting->port,
                'from' => [
                    'address' => $smtpSetting->from_address,
                    'name' => $smtpSetting->from_name,
                ],
                'encryption' => $smtpSetting->encryption === 'null' ? null : $smtpSetting->encryption,
            ];

            if ($smtpSetting->username) {
                $config['username'] = $smtpSetting->username;
            }
            
            if ($smtpSetting->password) {
                $config['password'] = decrypt($smtpSetting->password);
            }

            // Configure mail for this test
            config(['mail.mailers.smtp' => $config]);
            config(['mail.default' => 'smtp']);

            // Send test email
            Mail::raw('This is a test email from your application. SMTP settings are working correctly!', function ($message) use ($request, $smtpSetting) {
                $message->to($request->test_email)
                        ->subject('Test Email from ' . config('app.name'))
                        ->from($smtpSetting->from_address, $smtpSetting->from_name);
            });

            return response()->json(['success' => true, 'message' => 'Test email sent successfully to ' . $request->test_email]);
            
        } catch (\Exception $e) {
            Log::error('Test Email Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to send test email: ' . $e->getMessage()]);
        }
    }

    private function updateEnvFile($request)
    {
        $envFile = base_path('.env');
        if (!file_exists($envFile)) {
            return;
        }

        $envConfig = [
            'MAIL_MAILER' => $request->mailer,
            'MAIL_HOST' => $request->host ?? 'smtp.gmail.com',
            'MAIL_PORT' => $request->port ?? '587',
            'MAIL_USERNAME' => $request->username ?? '',
            'MAIL_PASSWORD' => $request->password ?? '',
            'MAIL_ENCRYPTION' => $request->encryption ?? 'tls',
            'MAIL_FROM_ADDRESS' => $request->from_address,
            'MAIL_FROM_NAME' => '"' . $request->from_name . '"'
        ];

        foreach ($envConfig as $key => $value) {
            $this->setEnvValue($key, $value, $envFile);
        }
    }

    private function setEnvValue($key, $value, $envFile)
    {
        $content = file_get_contents($envFile);
        $pattern = "/^{$key}=.*/m";
        
        if (preg_match($pattern, $content)) {
            $content = preg_replace($pattern, "{$key}={$value}", $content);
        } else {
            $content .= "\n{$key}={$value}";
        }
        
        file_put_contents($envFile, $content);
    }
}