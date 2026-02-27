<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Mail\PasswordChangedAlert;
use Carbon\Carbon;

class ChangePasswordComponent extends Component
{
    public $current_password;
    public $new_password;
    public $new_password_confirmation;
    public $user;
    public $roleName;

    protected $listeners = [];

    public function mount()
    {
        $this->user = auth()->user();
        // try to set role name if available
        $this->roleName = optional($this->user)->role?->name ?? 'User';
    }

    public function render()
    {
        return view('livewire.change-password-component');
    }

    public function changePassword()
    {
        $user = $this->user ?? auth()->user();

        // Validate inputs
        $data = [
            'current_password' => $this->current_password,
            'new_password' => $this->new_password,
            'new_password_confirmation' => $this->new_password_confirmation,
        ];

        $rules = [
            'current_password' => ['required', 'string'],
            'new_password' => [
                'required',
                'string',
                'confirmed',
                PasswordRule::min(8)
                    ->mixedCase()
                    ->letters()
                    ->numbers()
                    ->symbols()
                    ->uncompromised(),
            ],
        ];

        $messages = [
            'new_password.uncompromised' => 'This password appears in a known data breach. Choose a different one.',
            'new_password.confirmed' => 'The new password confirmation does not match.',
        ];

        $validator = Validator::make($data, $rules, $messages);

        if ($validator->fails()) {
            $this->setErrorBag($validator->errors());
            return;
        }

        // Check current password correctness
        if (! Hash::check($this->current_password, $user->password)) {
            $this->addError('current_password', 'The current password is incorrect.');
            return;
        }

        // New password must not equal current password
        if (Hash::check($this->new_password, $user->password)) {
            $this->addError('new_password', 'New password must be different from the current password.');
            return;
        }

        // New password must not match email
        if (strtolower($this->new_password) === strtolower($user->email)) {
            $this->addError('new_password', 'Password cannot be the same as your email address.');
            return;
        }

        // Check password history (last 5)
        if (Schema::hasTable('password_histories')) {
            $histories = DB::table('password_histories')
                ->where('user_id', $user->id)
                ->orderByDesc('created_at')
                ->limit(5)
                ->pluck('password');

            foreach ($histories as $oldHash) {
                if (Hash::check($this->new_password, $oldHash)) {
                    $this->addError('new_password', 'You cannot reuse a recently used password. Choose a different one.');
                    return;
                }
            }
        }

        // Everything OK: update password
        $newHash = Hash::make($this->new_password);
        $user->password = $newHash;
        $user->save();

        // Store password history if table exists
        try {
            if (Schema::hasTable('password_histories')) {
                DB::table('password_histories')->insert([
                    'user_id' => $user->id,
                    'password' => $newHash,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);

                // Trim to last 5
                $idsToKeep = DB::table('password_histories')
                    ->where('user_id', $user->id)
                    ->orderByDesc('created_at')
                    ->limit(5)
                    ->pluck('id')
                    ->toArray();

                DB::table('password_histories')
                    ->where('user_id', $user->id)
                    ->whereNotIn('id', $idsToKeep)
                    ->delete();
            }
        } catch (\Exception $e) {
            Log::warning('Password history write failed: '.$e->getMessage());
        }

        // Prepare email details
        $details = [
            'user' => $user,
            'ip' => request()->ip(),
            'device' => request()->header('User-Agent') ?? 'Unknown',
            'changed_at' => Carbon::now()->toDateTimeString(),
        ];

        // Send alert email (best-effort)
        try {
            if (class_exists(PasswordChangedAlert::class)) {
                Mail::to($user->email)->send(new PasswordChangedAlert($details));
            } else {
                Log::info('PasswordChangedAlert Mailable not found; skipping email.');
            }
        } catch (\Exception $e) {
            Log::warning('Password change email error: '.$e->getMessage());
        }

        // Invalidate session and logout server-side for security
        try {
            Auth::logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();
        } catch (\Exception $e) {
            Log::warning('Logout after password change failed: '.$e->getMessage());
        }

        // Tell client to close modal and perform front-end logout (double-safety)
        $this->emit('closePasswordModal');
        $this->emit('logout-after-delay');

        session()->flash('password_change_success', 'Password updated. You will be logged out shortly.');
    }
}