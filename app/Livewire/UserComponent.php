<?php

namespace App\Livewire;

use App\Mail\UserCreatedPasswordMail;
use App\Mail\UserResetPassword;
use App\Models\Institution;
use App\Models\Ministry;
use App\Models\Role;
use App\Models\Sector;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Log;

class UserComponent extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search_keyword = null;
    public $update = false;
    public $toggle_all_confirm = null; // For confirmation modal
    public $toggle_single_confirm = null; // For single user confirmation modal

    public $delete_confirm = null;
    public $unlockUser = null;
    public $userId;
    public $resend_user = null;
    public $change_email = false;
    public $user_details = null;

    // User form
    public $name, $email, $password, $password_confirmation, $user_id, $status, $role, $payroll;
    public $phone_number, $ministry, $institution = null;

    // Sector modal fields
    public $fln_name, $fln_sector, $fln_status;
    public bool $is_institution_user = false;
    public $institutions = [];
    public $ministries = [];

    public function mount()
    {
        $this->ministries = Ministry::get();
        $this->institutions = Institution::get();
    }

    public function create()
    {
        $this->resetField();
    }

    public function updatedMinistry($value)
    {
        $this->institutions = Institution::where('ministry_id', $value)->get();
    }


    public function store()
    {
        /*
    |--------------------------------------------------------------------------
    | CLEAN INPUT (Optional but Professional)
    |--------------------------------------------------------------------------
    */
        $this->email = trim($this->email);
        $this->phone_number = trim($this->phone_number);

        /*
    |--------------------------------------------------------------------------
    | DUPLICATION CHECK: EMAIL
    |--------------------------------------------------------------------------
    */
        $emailExists = User::where('email', $this->email)
            ->when($this->user_id, function ($q) {
                $q->where('id', '!=', $this->user_id);
            })
            ->exists();

        if ($emailExists) {
            $this->dispatch(
                'swal:error',
                title: 'Email already exists. Please use a different email address.',
            );
            return;
        }

        /*
    |--------------------------------------------------------------------------
    | DUPLICATION CHECK: PHONE NUMBER
    |--------------------------------------------------------------------------
    */
        $phoneExists = User::where('phone_number', $this->phone_number)
            ->when($this->user_id, function ($q) {
                $q->where('id', '!=', $this->user_id);
            })
            ->exists();

        if ($phoneExists) {
            $this->dispatch(
                'swal:error',
                title: 'Phone number already exists. Please use a different phone number.',
            );
            return;
        }

        /*
    |--------------------------------------------------------------------------
    | UPDATE USER
    |--------------------------------------------------------------------------
    */
        if ($this->update) {

            $this->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email',
                'phone_number' => 'required|string|max:20',
                'institution' => 'required|exists:institutions,id',
            ]);

            $user = User::findOrFail($this->user_id);

            // Only Super Admin can change email AND must tick checkbox
            $canChangeEmail = auth()->user()->hasRole('Super admin') && $this->change_email;

            $updateData = [
                'name' => $this->name,
                'phone_number' => $this->phone_number,
                'payroll' => $this->payroll,
                'institution_id' => $this->institution,
            ];

            if ($canChangeEmail) {
                $updateData['email'] = $this->email;
            }

            $user->update($updateData);
        }

        /*
    |--------------------------------------------------------------------------
    | CREATE USER
    |--------------------------------------------------------------------------
    */ else {

            $this->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email',
                'phone_number' => 'required|string|max:20',
                'role' => 'required',
                'institution' => 'required|exists:institutions,id',
            ]);

            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'phone_number' => $this->phone_number,
                'payroll' => $this->payroll,
                'password' => Hash::make('zips@2025'),
                'institution_id' => $this->institution,
                'status' => 'active',
            ]);

            /*
        |--------------------------------------------------------------------------
        | SEND PASSWORD RESET EMAIL
        |--------------------------------------------------------------------------
        */
            $token = Password::createToken($user);

            Mail::to($user->email)->send(
                new UserCreatedPasswordMail($user, $token)
            );
        }

        /*
    |--------------------------------------------------------------------------
    | SYNC ROLES
    |--------------------------------------------------------------------------
    */
        $user->syncRoles($this->role);

        /*
    |--------------------------------------------------------------------------
    | SUCCESS MESSAGE
    |--------------------------------------------------------------------------
    */
        $this->dispatch(
            'swal:success',
            title: $this->user_id
                ? 'User updated successfully.'
                : 'User created successfully.'
        );

        $this->resetField();
        $this->dispatch('closeModal');
    }



    public function edit($user_id)
    {
        $this->resetErrorBag();
        $this->update = true;
        $this->user_id = $user_id;
        $this->change_email = false; // Reset email change checkbox on edit

        $user = User::findOrFail($user_id);
        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone_number = $user->phone_number;
        $this->role = $user->getRoleNames()[0] ?? null;
        $this->status = $user->status;
        $this->institution = $user->institution_id;
        $this->ministry = $user->institution?->ministry_id;
        $this->payroll = $user->payroll;

        // Load institutions for the selected ministry
        if ($this->ministry) {
            $this->institutions = Institution::where('ministry_id', $this->ministry)->get();
        } else {
            $this->institutions = Institution::get();
        }
    }

    public function deleteConfirm(User $user)
    {
        $this->delete_confirm = $user;
    }

    public function destroy()
    {
        $this->delete_confirm->delete();
        $this->dispatch('swal:success', title: 'User deleted.');
    }


    /**
     * Fungua modal na hifadhi user
     */
    public function unlockUserConfirm(User $user)
    {
        $this->unlockUser = $user;

        $this->dispatch('show-unlock-modal');
    }

    /**
     * Confirm unlock action
     */
    public function resetLoginAttempts()
    {
        try {
            if (!auth()->user()->hasRole('Super admin')) {
                $this->dispatch('swal:error', title: 'Unauthorized. Only Super Admin allowed.');
                return;
            }

            if (!$this->unlockUser) {
                $this->dispatch('swal:error', title: 'No user selected.');
                return;
            }

            $this->unlockUser->resetLoginAttempts();

            $this->dispatch('swal:success', title: "Account unlocked for {$this->unlockUser->name}");

            // reset state
            $this->unlockUser = null;

            // funga modal
            $this->dispatch('hide-unlock-modal');
        } catch (\Exception $e) {
            Log::error('Unlock user failed', ['error' => $e->getMessage()]);
            $this->dispatch('swal:error', title: 'Failed to unlock user.');
        }
    }

    private function resetField()
    {
        $this->reset(
            'name',
            'email',
            'phone_number',
            'user_id',
            'update',
            'institution',
            'ministry',
            'role',
            'password',
            'password_confirmation',
            'change_email'
        );
        $this->resetErrorBag();
    }


    public function resetPasswordConfirm(User $user)
    {
        $this->resend_user = $user;
    }


    public function userDetails($userId)
    {
        try {
            $this->user_details = User::with(['roles', 'institution'])->findOrFail($userId);
        } catch (\Exception $e) {
            Log::error('Failed to load user details', ['user_id' => $userId, 'error' => $e->getMessage()]);
            $this->dispatch('swal:error', title: 'Failed to load user details');
        }
    }


    public function resendTemporaryPassword()
    {
        try {
            if (!$this->resend_user) {
                Log::warning('Resend temporary password failed: User not found');

                $this->dispatch('swal:error', title: 'User not found.');
                return;
            }

            // 1. Generate new temporary password (8 characters)
            $temporaryPassword = Str::random(8);

            // 2. Password expires after 2 hours
            $passwordExpiresAt = now()->addHours(2);

            Log::info('Generating temporary password', [
                'user_id'    => $this->resend_user->id,
                'email'      => $this->resend_user->email,
                'expires_at' => $passwordExpiresAt->toDateTimeString(),
            ]);

            // 3. Update user password
            $this->resend_user->update([
                'password' => Hash::make($temporaryPassword),
                'password_expires_at' => $passwordExpiresAt,
            ]);

            // 4. Generate password reset token
            $token = Password::createToken($this->resend_user);

            // 5. Send email
            Mail::to($this->resend_user->email)->send(
                new UserResetPassword(
                    $this->resend_user,
                    $temporaryPassword,
                    $token
                )
            );

            Log::info('Temporary password email sent', [
                'user_id' => $this->resend_user->id,
                'email'   => $this->resend_user->email,
            ]);

            // 6. Success Swal
            $this->dispatch(
                'swal:success',
                title: "New temporary password sent to {$this->resend_user->email}. Valid for 2 hours."
            );

            // 7. 🔥 AUTO CLOSE MODAL
            $this->dispatch('close-reset-password-modal');

            // 8. Reset component state
            $this->resend_user = null;
        } catch (\Exception $e) {

            Log::error('Failed to resend temporary password', [
                'error'   => $e->getMessage(),
                'user_id' => optional($this->resend_user)->id,
            ]);

            $this->dispatch('swal:error', title: 'Failed to resend password.');
        }
    }


    public function toggleUserStatus($userId)
    {
        try {
            $user = User::findOrFail($userId);

            // Set confirmation state
            $this->toggle_single_confirm = [
                'user_id' => $user->id,
                'user_name' => $user->name,
                'current_status' => $user->status,
                'new_status' => $user->status === 'active' ? 'inactive' : 'active'
            ];
        } catch (\Exception $e) {
            Log::error('Failed to prepare single user toggle', ['error' => $e->getMessage()]);
            $this->dispatch('swal:error', title: 'Failed to process request.');
        }
    }

    public function confirmToggleSingleUser()
    {
        try {
            if (!$this->toggle_single_confirm) {
                $this->dispatch('swal:warning', title: 'No user selected.');
                return;
            }

            $user = User::findOrFail($this->toggle_single_confirm['user_id']);
            $newStatus = $this->toggle_single_confirm['new_status'];
            $user->update(['status' => $newStatus]);

            $statusText = $newStatus === 'active' ? 'activated' : 'deactivated';
            $this->dispatch('swal:success', title: "User {$statusText} successfully.");
            $this->toggle_single_confirm = null;
        } catch (\Exception $e) {
            Log::error('Failed to toggle user status', ['error' => $e->getMessage()]);
            $this->dispatch('swal:error', title: 'Failed to update user status.');
        }
    }

    public function toggleAllUsersStatus()
    {
        try {
            // Chukua users wote isipokuwa Super Admin
            $users = User::whereDoesntHave('roles', function ($query) {
                $query->where('name', 'Super admin');
            })->get();

            if ($users->isEmpty()) {
                $this->dispatch('swal:warning', title: 'No users found to toggle.');
                return;
            }

            // Angalia kama kuna active users miongoni mwao
            $hasActiveUsers = $users->where('status', 'active')->count() > 0;

            // set confirmation state
            $this->toggle_all_confirm = [
                'action' => $hasActiveUsers ? 'deactivate' : 'activate',
                'count' => $users->count(),
                'hasActiveUsers' => $hasActiveUsers
            ];
        } catch (\Exception $e) {
            Log::error('Failed to prepare toggle', ['error' => $e->getMessage()]);
            $this->dispatch('swal:error', title: 'Failed to process request.');
        }
    }

    public function confirmToggleAllUsers()
    {
        try {
            // Chukua users wote isipokuwa Super Admin
            $users = User::whereDoesntHave('roles', function ($query) {
                $query->where('name', 'Super admin');
            })->get();

            if ($users->isEmpty()) {
                $this->dispatch('swal:warning', title: 'No users found to toggle.');
                $this->toggle_all_confirm = null;
                return;
            }

            // Angalia kama kuna active users miongoni mwao
            $hasActiveUsers = $users->where('status', 'active')->count() > 0;

            // Kama wapo active → zima wote, vinginevyo washe wote
            $newStatus = $hasActiveUsers ? 'inactive' : 'active';

            User::whereDoesntHave('roles', function ($query) {
                $query->where('name', 'Super admin');
            })->update(['status' => $newStatus]);

            $statusText = $newStatus === 'active' ? 'activated' : 'deactivated';
            $count = $users->count();

            $this->dispatch('swal:success', title: "{$count} users {$statusText} successfully.");
            $this->toggle_all_confirm = null;
        } catch (\Exception $e) {
            Log::error('Failed to toggle users status', ['error' => $e->getMessage()]);
            $this->dispatch('swal:error', title: 'Failed to toggle users.');
        }
    }


    public function render()
    {
        $users = User::query()->latest();

        if ($this->search_keyword) {
            $users->where('id', $this->search_keyword)
                ->orWhere('name', 'like', '%' . $this->search_keyword . '%')
                ->orWhere('status', 'like', '%' . $this->search_keyword . '%')
                ->orWhere('email', 'like', '%' . $this->search_keyword . '%');
        }
        $ministries = Ministry::get();

        return view('livewire.user-component', [
            'users' => $users->paginate(100),
            'roles' => Role::get(),

            // ✅ THIS FIXES: Undefined variable $sector
            'sector' => Sector::orderBy('name')->get(),
            'ministries' => $ministries,
        ])->layout('layouts.app');
    }
}
