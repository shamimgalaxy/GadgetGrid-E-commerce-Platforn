<?php

namespace App\Http\Controllers;

use App\Mail\OtpCodeMail;
use App\Models\Customer;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class CustomerAuthController extends Controller
{
    private const OTP_TTL_MINUTES = 5;
    private const RESEND_SECONDS  = 60;
    private const MAX_ATTEMPTS    = 5;

    public function __construct(private SmsService $sms)
    {
    }

    // ---------- Login ----------

    public function showLogin()
    {
        if (Auth::guard('customer')->check()) {
            return redirect()->route('account.dashboard');
        }

        return view('account.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'identifier' => ['required', 'string', 'max:255'],
            'channel'    => ['required', 'in:email,sms'],
        ]);

        $identifier = trim($data['identifier']);

        $customer = str_contains($identifier, '@')
            ? Customer::where('email', strtolower($identifier))->first()
            : Customer::where('phone', $this->normalizePhone($identifier))->first();

        if (! $customer) {
            return back()->withInput()->withErrors(['identifier' => 'No account found. Please register first.']);
        }

        if (! $customer->status) {
            return back()->withInput()->withErrors(['identifier' => 'This account is inactive. Please contact support.']);
        }

        if (! $this->channelVerified($customer, $data['channel'])) {
            $other = $data['channel'] === 'email' ? 'SMS' : 'Email';

            return back()->withInput()->withErrors([
                'channel' => "Your {$this->channelLabel($data['channel'])} is not verified yet. Choose {$other} instead.",
            ]);
        }

        if ($wait = $this->cooldownSeconds($customer)) {
            return back()->withInput()->withErrors(['identifier' => "Please wait {$wait} seconds before requesting a new code."]);
        }

        if (! $this->issueOtp($customer, $data['channel'])) {
            return back()->withInput()->withErrors(['identifier' => 'We could not send the code. Please try again.']);
        }

        return $this->goToVerify($customer, $data['channel']);
    }

    // ---------- Register ----------

    public function showRegister()
    {
        if (Auth::guard('customer')->check()) {
            return redirect()->route('account.dashboard');
        }

        return view('account.register');
    }

    public function register(Request $request)
    {
        $request->merge([
            'phone' => $this->normalizePhone($request->input('phone')),
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $data = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'phone'   => ['required', 'regex:/^01[3-9]\d{8}$/'],
            'email'   => ['required', 'email', 'max:255'],
            'channel' => ['required', 'in:email,sms'],
        ], [
            'phone.regex' => 'Enter a valid mobile number like 01XXXXXXXXX.',
        ]);

        $existing = Customer::where('phone', $data['phone'])->orWhere('email', $data['email'])->get();

        if ($existing->contains(fn ($c) => $c->phone_verified_at || $c->email_verified_at)) {
            return back()->withInput()->withErrors(['phone' => 'An account with this phone or email already exists. Please sign in.']);
        }

        // Leftovers from sign-ups that were never verified.
        $existing->each->delete();

        $customer = Customer::create([
            'name'  => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
        ]);

        if (! $this->issueOtp($customer, $data['channel'])) {
            $customer->delete();

            return back()->withInput()->withErrors(['phone' => 'We could not send the code. Please try again.']);
        }

        return $this->goToVerify($customer, $data['channel']);
    }

    // ---------- Verify ----------

    public function showVerify()
    {
        if (! session('otp_phone')) {
            return redirect()->route('account.login');
        }

        return view('account.verify', ['channel' => session('otp_channel', 'sms')]);
    }

    public function verifyOtp(Request $request)
    {
        $phone = session('otp_phone');

        if (! $phone) {
            return redirect()->route('account.login');
        }

        $request->validate(['otp' => ['required', 'digits:6']]);

        $key = 'otp-verify:' . $phone;

        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            $minutes = (int) ceil(RateLimiter::availableIn($key) / 60);

            return back()->withErrors(['otp' => "Too many attempts. Try again in {$minutes} minute(s)."]);
        }

        $customer = Customer::where('phone', $phone)->first();

        $otp = $customer?->otpVerifications()
            ->whereNull('verified_at')
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (! $customer || ! $otp || ! Hash::check($request->input('otp'), $otp->otp_code)) {
            RateLimiter::hit($key, 600);

            return back()->withErrors(['otp' => 'Invalid or expired code.']);
        }

        if (! $customer->status) {
            return redirect()->route('account.login')->withErrors(['identifier' => 'This account is inactive. Please contact support.']);
        }

        RateLimiter::clear($key);

        $otp->update(['verified_at' => now()]);

        // The code proves ownership of the channel it was sent to.
        $column = session('otp_channel') === 'email' ? 'email_verified_at' : 'phone_verified_at';

        if (! $customer->{$column}) {
            $customer->update([$column => now()]);
        }

        Auth::guard('customer')->login($customer);
        $request->session()->regenerate();
        $request->session()->forget(['otp_phone', 'otp_channel']);

        return redirect()->intended(route('account.dashboard'));
    }

    public function resendOtp()
    {
        $phone = session('otp_phone');

        if (! $phone) {
            return redirect()->route('account.login');
        }

        $customer = Customer::where('phone', $phone)->first();

        if (! $customer || ! $customer->status) {
            return redirect()->route('account.login');
        }

        if ($wait = $this->cooldownSeconds($customer)) {
            return back()->withErrors(['otp' => "Please wait {$wait} seconds before requesting a new code."]);
        }

        if (! $this->issueOtp($customer, session('otp_channel', 'sms'))) {
            return back()->withErrors(['otp' => 'We could not send the code. Please try again.']);
        }

        return back()->with('message', 'A new code has been sent.');
    }

    public function logout(Request $request)
    {
        Auth::guard('customer')->logout();

        // Do not invalidate the whole session: an admin may be logged in in the same browser.
        $request->session()->regenerateToken();
        $request->session()->forget('cart');

        return redirect()->route('account.login');
    }

    // ---------- Helpers ----------

    private function goToVerify(Customer $customer, string $channel)
    {
        session(['otp_phone' => $customer->phone, 'otp_channel' => $channel]);

        $message = $channel === 'email'
            ? 'We emailed a 6-digit code to the email on your account.'
            : 'We sent a 6-digit code to your phone.';

        return redirect()->route('account.otp.form')->with('message', $message);
    }

    private function channelVerified(Customer $customer, string $channel): bool
    {
        return $channel === 'email'
            ? (bool) ($customer->email && $customer->email_verified_at)
            : (bool) $customer->phone_verified_at;
    }

    private function channelLabel(string $channel): string
    {
        return $channel === 'email' ? 'email' : 'phone';
    }

    private function issueOtp(Customer $customer, string $channel): bool
    {
        $code = (string) random_int(100000, 999999);

        $customer->otpVerifications()->whereNull('verified_at')->delete();

        $otp = $customer->otpVerifications()->create([
            'phone'      => $customer->phone,
            'otp_code'   => Hash::make($code),
            'expires_at' => now()->addMinutes(self::OTP_TTL_MINUTES),
        ]);

        $sent = $this->deliver($customer, $code, $channel);

        if (! $sent) {
            $otp->delete();
        }

        return $sent;
    }

    private function deliver(Customer $customer, string $code, string $channel): bool
    {
        if ($channel === 'email') {
            if (! $customer->email) {
                return false;
            }

            try {
                Mail::to($customer->email)->send(new OtpCodeMail($code, self::OTP_TTL_MINUTES));

                return true;
            } catch (\Throwable $e) {
                report($e);

                return false;
            }
        }

        return $this->sms->send(
            $customer->phone,
            "Your GadgetGrid code is {$code}. It expires in " . self::OTP_TTL_MINUTES . ' minutes.'
        );
    }

    private function cooldownSeconds(Customer $customer): int
    {
        $last = $customer->otpVerifications()->whereNull('verified_at')->latest()->first();

        if (! $last) {
            return 0;
        }

        $availableAt = $last->created_at->copy()->addSeconds(self::RESEND_SECONDS);

        return $availableAt->isFuture() ? (int) ceil(now()->diffInSeconds($availableAt)) : 0;
    }

    private function normalizePhone(?string $phone): string
    {
        $phone = preg_replace('/[\s\-()]/', '', (string) $phone);

        if (str_starts_with($phone, '+880')) {
            $phone = '0' . substr($phone, 4);
        } elseif (str_starts_with($phone, '880')) {
            $phone = '0' . substr($phone, 3);
        }

        return $phone;
    }
}