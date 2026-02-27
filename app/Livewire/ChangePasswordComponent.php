<?php

namespace App\Livewire;

use App\Mail\UserChangePassword;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class ChangePasswordComponent extends Component
{
    public $user;
    public $current_password;
    public $new_password;
    public $new_password_confirmation;
    public $roleName;

    public function mount()
    {
        $this->user = Auth::user();
        if ($this->user) {
            $this->roleName = $this->user->roles->first()->name ?? 'No role assigned';
        }
    }

    public function updateProfile()
    {
        $this->validate([
            'user.name' => 'required|string|max:255',
        ]);

        try {
            $this->user->save();
            $this->dispatch('swal:success', title: 'Your profile has been updated successfully.');
            $this->dispatch('closeModal');
        } catch (\Exception $e) {
            $this->dispatch('swal:error', title: 'An error occurred while updating your profile.');
            $this->dispatch('closeModal');
        }
    }

public function changePassword()
{
    $user = auth()->user();

    $this->validate([
        'current_password' => 'required|min:6',
        'new_password' => 'required|min:8|confirmed|different:current_password',
        'new_password_confirmation' => 'required|min:8',
    ], [
        'current_password.required' => 'Current password is required.',
        'new_password.required' => 'New password is required.',
        'new_password.min' => 'New password must be at least 8 characters.',
        'new_password.confirmed' => 'Passwords do not match.',
        'new_password.different' => 'New password must be different from current password.',
    ]);

    // ✅ Verify current password
    if (!Hash::check($this->current_password, $user->password)) {
        $this->dispatch('swal:error', title: 'The current password you entered is incorrect.');
        return;
    }

    // ✅ New password must not equal email
    if (strtolower($this->new_password) === strtolower($user->email)) {
        $this->dispatch('swal:error', title: 'Password cannot be the same as your email address.');
        return;
    }

    try {
        // ✅ Update password
        $user->update([
            'password' => Hash::make($this->new_password),
            'password_expires_at' => null,
        ]);

        // ✅ Prepare email details
        $details = [
            'user' => $user,
            'ip' => request()->ip(),
            'device' => request()->userAgent() ?? 'Unknown',
            'changed_at' => Carbon::now()->toDateTimeString(),
        ];

        // ✅ Send notification email (best-effort)
        try {
            if (class_exists(\App\Mail\UserChangePassword::class)) {
                Mail::to($user->email)->send(new \App\Mail\UserChangePassword($details));
            }
        } catch (\Exception $e) {
            Log::warning('Password change email error: ' . $e->getMessage());
        }

        // ✅ Reset form
        $this->reset(['current_password', 'new_password', 'new_password_confirmation']);

        // ✅ Success alert
        $this->dispatch('swal:success', title: 'Password updated successfully. Logging you out...');

        // ✅ Close modal
        $this->dispatch('closePasswordModal');

        // ✅ Trigger JS logout after delay
        $this->dispatch('logout-after-delay');

    } catch (\Exception $e) {
        Log::error('Password change failed: ' . $e->getMessage());
        $this->dispatch('swal:error', title: 'Failed to change password.');
    }
}

    public function render()
    {
        return view('livewire.change-password-component', [
            'roleName' => $this->roleName,
        ])->layout('layouts.app');
    }
}
