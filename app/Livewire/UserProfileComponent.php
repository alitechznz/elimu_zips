<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Carbon\Carbon;

class UserProfileComponent extends Component
{
    use WithFileUploads;

    public $user;

    public $name;
    public $email;
    public $phone_number;
    public $payroll;
    public $status;
    public $profile_image;
    public $roleName;

    public $current_password;
    public $new_password;
    public $new_password_confirmation;

    public function mount()
    {
        $this->user = Auth::user();

        $this->name = $this->user->name;
        $this->email = $this->user->email;
        $this->phone_number = $this->user->phone_number;
        $this->payroll = $this->user->payroll;
        $this->status = $this->user->status;

        $this->roleName = $this->user->roles->first()->name ?? 'User';
    }

    /* ================= PROFILE UPDATE ================= */

    public function updateProfile()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'nullable|string|min:9|max:20',
            'payroll' => 'nullable|string|max:50',
        ]);

        $this->user->update([
            'name' => $this->name,
            'phone_number' => $this->phone_number,
            'payroll' => $this->payroll,
        ]);

        $this->dispatch('swal:success', title: 'Profile updated successfully.');
    }

    public function resetField()
    {
        $this->name = $this->user->name;
        $this->phone_number = $this->user->phone_number;
        $this->payroll = $this->user->payroll;
    }

    /* ================= PROFILE IMAGE ================= */

    public function updateProfilePicture()
    {
        $this->validate([
            'profile_image' => 'image|max:2048',
        ]);

        if ($this->user->profile_image && Storage::disk('public')->exists($this->user->profile_image)) {
            Storage::disk('public')->delete($this->user->profile_image);
        }

        $path = $this->profile_image->store('profiles', 'public');

        $this->user->update(['profile_image' => $path]);

        $this->reset('profile_image');

        $this->dispatch('swal:success', title: 'Profile picture updated.');
        $this->dispatch('closeProfileImageModal');
    }

    /* ================= PASSWORD CHANGE ================= */

    public function changePassword()
    {
        $this->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed|different:current_password',
        ]);

        if (!Hash::check($this->current_password, $this->user->password)) {
            $this->dispatch('swal:error', title: 'Current password is incorrect.');
            return;
        }

        if (strtolower($this->new_password) === strtolower($this->user->email)) {
            $this->dispatch('swal:error', title: 'Password cannot be your email.');
            return;
        }

        try {
            $this->user->update([
                'password' => Hash::make($this->new_password),
                'password_expires_at' => null,
            ]);

            Auth::logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->with('status', 'Password updated. Please login again.');

        } catch (\Exception $e) {
            Log::error($e);
            $this->dispatch('swal:error', title: 'Failed to change password.');
        }
    }

    public function render()
    {
        return view('livewire.user-profile-component')
            ->layout('layouts.app');
    }
}
