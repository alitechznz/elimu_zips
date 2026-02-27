<?php

namespace App\Livewire\Handover;

use App\Models\ConceptNote;
use App\Models\Handover;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class HandoverComponent extends Component
{
    public $users, $roles = [];
    public $to_users;
    public $handover_type;
    public $userType = [];
    public $from_user;
    public $to_user;
    public $role_id;
    public $cancel_confirm = null;

    public $delete_confirm = null;
    public $revoke_confirm = null;
    public $start_date;
    public $end_date;
    public $reason, $handover_id = null, $status;
    public $revoke_reason;
    public $search_keyword = null;
    public $update = false;
    public $name, $email;
    public $tab = 'all'; // default to handover history
    public $fromUsers;          // users for FROM USER dropdown
    public $fromUserSearch = '';
    public $toUserSearch = '';



    public function mount()
    {
        $this->roles = Role::all();

        // Load FROM users
        $this->loadFromUsers();

        // Default FROM USER: for non-super-admins set to current user, for Super admin leave null to require selection
        $current = Auth::user();
        if ($current && $current->hasRole('Super admin')) {
            $this->from_user = null;
            $this->to_users = collect();
        } else {
            $this->from_user = Auth::id();
            // Preload TO USERS for the default from_user
            $this->loadUsersForTo($this->from_user);
        }
    }


    public function updatedFromUserSearch($value)
    {
        // No need to do anything special, the filtered list will be shown in the view
    }

    public function updatedToUserSearch($value)
    {
        // No need to do anything special, the filtered list will be shown in the view
    }

    public function getFilteredFromUsers()
    {
        $current = Auth::user();

        $query = User::query();

        // Filter by role if not super admin
        if (!$current->hasRole('Super admin')) {
            $query->where('id', $current->id);
        }

        // Filter by search term
        if (!empty($this->fromUserSearch)) {
            $query->where('name', 'like', '%' . $this->fromUserSearch . '%');
        }

        return $query->orderBy('name')->get();
    }

    public function getFilteredToUsers()
    {
        if (!$this->from_user) {
            return collect();
        }

        $fromUser = User::find($this->from_user);
        if (!$fromUser || !$fromUser->institution_id) {
            return collect();
        }

        $query = User::where('institution_id', $fromUser->institution_id)
            ->where('id', '!=', $fromUser->id);

        // Filter by search term
        if (!empty($this->toUserSearch)) {
            $query->where('name', 'like', '%' . $this->toUserSearch . '%');
        }

        return $query->orderBy('name')->get();
    }

    public function selectFromUser($userId)
    {
        $this->from_user = $userId;
        $this->fromUserSearch = '';
        $this->to_user = null;
        $this->toUserSearch = '';
        $this->loadUsersForTo($userId);
    }

    public function selectToUser($userId)
    {
        $this->to_user = $userId;
        $this->toUserSearch = '';
    }

    public function searchFromUsers($query)
    {
        $current = Auth::user();

        $users = User::query()
            ->when(!$current->hasRole('Super admin'), function ($q) use ($current) {
                $q->where('id', $current->id);
            })
            ->where('name', 'like', "%{$query}%")
            ->limit(20)
            ->get()
            ->map(fn($u) => [
                'id' => $u->id,
                'text' => $u->name . ' — ' . $u->institution_name,
            ]);

        $this->dispatch('fromUsersLoaded', users: $users);
    }


    public function searchToUsers($query)
    {
        if (!$this->from_user) {
            return;
        }

        $from = User::find($this->from_user);
        if (!$from || !$from->institution_id) {
            return;
        }

        $users = User::where('institution_id', $from->institution_id)
            ->where('id', '!=', $from->id)
            ->where('name', 'like', "%{$query}%")
            ->limit(20)
            ->get()
            ->map(fn($u) => [
                'id' => $u->id,
                'text' => $u->name . ' — ' . $u->institution_name,
            ]);

        $this->dispatch('toUsersLoaded', users: $users);
    }

    public function setFromUser($id)
    {
        $this->from_user = $id;
        $this->to_user = null;
    }

    public function setToUser($id)
    {
        $this->to_user = $id;
    }




    /**
     * Load available recipients (to_users) for a given from user id based on institution_id
     */
    /* =========================
     * LOAD TO USERS BY FROM USER
     * ========================= */
    public function loadUsersForTo($fromUserId = null)
    {
        $this->to_users = collect();

        if (empty($fromUserId)) {
            return;
        }

        $from = User::find($fromUserId);

        if (! $from) {
            return;
        }

        if (! $from->institution_id) {
            // Optional: log for debugging
            Log::warning('From user has no institution', ['user_id' => $fromUserId]);
            return;
        }

        $this->to_users = User::where('institution_id', $from->institution_id)
            ->where('id', '!=', $from->id)
            ->orderBy('name')
            ->get();
    }

    // Livewire hook when from_user property is updated
    public function updatedFromUser($value)
    {
        $this->to_user = null;
        $this->loadUsersForTo($value);
    }


    public function updatedHandoverType($value)
    {
        // When handover_type changes, update from/to selections
        if ($value === 'me') {
            $this->from_user = Auth::id();
            $this->loadUsersForTo($this->from_user);
        } elseif ($value === 'other') {
            // allow Super admin to pick a from_user; clear selections for others
            $this->from_user = null;
            $this->to_user = null;
            $this->to_users = collect();
        }
    }


    public function loadFromUsers()
    {
        $currentUser = Auth::user();

        if ($currentUser->hasRole('Super admin')) {
            $this->fromUsers = User::orderBy('name')->get();
        } else {
            $this->fromUsers = collect([$currentUser]);
        }
    }


    // NOTE: updatedFromUser handled earlier via loadUsersForTo; ensure to reset selection
    // (the real hook is above which calls loadUsersForTo)

    public function create()
    {
        $this->resetField();
    }

    public function setTab($value)
    {
        $this->tab = $value;
        // $this->resetPage();
    }

    public function assignRole()
    {
        $this->validate([
            'to_user' => 'required|exists:users,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'reason' => 'nullable|string',
            'handover_type' => 'nullable|in:me,other'
        ]);

        // Determine source user
        $fromUserId = $this->handover_type === 'me'
            ? auth()->id()
            : $this->from_user;

        // Authorization check
        if ($this->handover_type === 'other' && !Auth::user()->hasRole('Super admin')) {
            $this->dispatch('swal:error', title: 'Unauthorized handover type');
            return;
        }

        $fromUser = User::find($fromUserId);
        if (!$fromUser || $fromUser->roles->isEmpty()) {
            Log::error('No roles found for source user', ['user_id' => $fromUserId]);
            $this->dispatch('swal:error', title: 'No roles found for the selected user');
            return;
        }

        $role = $fromUser->roles->first();

        /* ===============================
       UPDATE EXISTING HANDOVER
    =============================== */
        if ($this->update && $this->handover_id) {

            $handover = Handover::find($this->handover_id);
            if (!$handover) {
                $this->dispatch('swal:error', title: 'Handover not found');
                return;
            }

            $handover->update([
                'from_user_id' => $fromUserId,
                'to_user_id' => $this->to_user,
                'role_id' => $role->id,
                'start_date' => $this->start_date,
                'end_date' => $this->end_date,
                'reason' => $this->reason,
            ]);

            // 🔁 MOVE RESPONSIBILITY TO NEW USER
            $affectedConcepts = ConceptNote::where('responsible_user', $fromUserId)
                ->update([
                    'responsible_user' => $this->to_user
                ]);

            Log::info('Handover Updated & responsibility transferred', [
                'handover_id' => $handover->id,
                'from_user' => $fromUser->name,
                'to_user' => $handover->toUser->name,
                'concept_notes_updated' => $affectedConcepts,
                'status' => $handover->status
            ]);

            $this->dispatch('swal:success', title: 'Handover Updated Successfully');
        }
        /* ===============================
       CREATE NEW HANDOVER
    =============================== */ else {

            $handover = Handover::create([
                'from_user_id' => $fromUserId,
                'to_user_id' => $this->to_user,
                'role_id' => $role->id,
                'start_date' => $this->start_date,
                'end_date' => $this->end_date,
                'reason' => $this->reason,
                'status' => 'active',
                'revoked_by' => null,
                'revoked_at' => null,
            ]);

            // 🔁 ASSIGN RESPONSIBILITY TO HANDOVER USER
            $affectedConcepts = ConceptNote::where('responsible_user', $fromUserId)
                ->update([
                    'responsible_user' => $this->to_user
                ]);

            Log::info('Handover Created & responsibility transferred', [
                'handover_id' => $handover->id,
                'from_user' => $fromUser->name,
                'to_user' => $handover->toUser->name,
                'concept_notes_updated' => $affectedConcepts,
                'status' => 'active'
            ]);

            $this->dispatch('swal:success', title: 'Handover Created Successfully');
        }

        $this->resetField();
        $this->dispatch('closeModal');
    }
    public function edit(Handover $handover)
    {
        $this->resetErrorBag();
        $this->update = true;
        $this->handover_id = $handover->id;

        $this->from_user = $handover->from_user_id;
        $this->to_user = $handover->to_user_id;
        $this->start_date = $handover->start_date;
        $this->end_date = $handover->end_date;
        $this->reason = $handover->reason;
        $this->handover_type = $handover->handover_type ?? 'other';

        // Load to_users based on from_user's institution
        $this->loadUsersForTo($this->from_user);
    }

    public function deleteConfirm(Handover $handover)
    {
        $this->delete_confirm = $handover;
    }

    public function revokeHandoverConfirm(Handover $handover)
    {
        $this->revoke_confirm = $handover;
        $this->revoke_reason = null;
    }

    public function revokeHandover()
    {
        if (!$this->revoke_confirm) {
            $this->dispatch('swal:error', title: 'No handover selected');
            return;
        }

        try {
            $handover = $this->revoke_confirm;

            // Log info before revoke
            $handoverInfo = [
                'handover_id' => $handover->id,
                'from_user' => $handover->fromUser?->name,
                'to_user' => $handover->toUser?->name,
                'old_status' => $handover->status,
            ];

            /* 🔁 RETURN RESPONSIBILITY BACK TO ORIGINAL OWNER */
            $affectedConcepts = ConceptNote::where('responsible_user', $handover->to_user_id)
                ->update([
                    'responsible_user' => $handover->from_user_id
                ]);

            // Update handover status
            $handover->update([
                'status' => 'revoked',
                'revoked_by' => Auth::id(),
                'revoked_at' => now(),
            ]);

            Log::info('Handover revoked and responsibility returned', array_merge($handoverInfo, [
                'new_status' => 'revoked',
                'revoked_by' => Auth::user()->name,
                'concept_notes_updated' => $affectedConcepts,
            ]));

            $this->revoke_confirm = null;
            $this->revoke_reason = null;

            $this->dispatch('swal:success', title: 'Handover revoked & responsibility restored');
        } catch (\Exception $e) {
            Log::error('Error revoking handover', [
                'error' => $e->getMessage()
            ]);

            $this->dispatch('swal:error', title: 'Error revoking handover');
        }
    }
    public function destroy()
    {
        if (!$this->delete_confirm) {
            $this->dispatch('swal:error', title: 'No handover selected');
            return;
        }

        try {
            $handoverInfo = [
                'id' => $this->delete_confirm->id,
                'from_user' => $this->delete_confirm->fromUser?->name,
                'to_user' => $this->delete_confirm->toUser?->name,
                'status' => $this->delete_confirm->status,
            ];

            $this->delete_confirm->delete();
            Log::info('Handover deleted', $handoverInfo);

            $this->delete_confirm = null;
            $this->dispatch('swal:success', title: 'Handover deleted successfully');
        } catch (\Exception $e) {
            Log::error('Error deleting handover', ['error' => $e->getMessage()]);
            $this->dispatch('swal:error', title: 'Error deleting handover');
        }
    }

    private function resetField()
    {
        $this->reset('from_user', 'start_date', 'end_date', 'to_user', 'handover_id', 'update', 'reason', 'handover_type', 'revoke_reason');
    }

    public function loadUsers()
    {
        $currentUser = Auth::user();
        $this->users = collect(); // Start with an empty collection

        // If Super admin role, fetch all users (except self). Otherwise fetch by institution_id only.
        if ($currentUser->hasRole('Super admin')) {
            $this->users = User::where('id', '!=', $currentUser->id)->get();
            return;
        }

        // For non-super-admin users use institution_id to determine available users.
        if ($currentUser->institution_id) {
            $this->users = User::where('institution_id', $currentUser->institution_id)
                ->where('id', '!=', $currentUser->id)
                ->get();
        } else {
            // Fallback: empty collection (no institution_id available)
            $this->users = collect();
        }
    }


    public function render()
    {
        $user = Auth::user();

        $query = Handover::with(['fromUser', 'toUser', 'role']);

        switch ($this->tab) {

            // ======================
            // ACTIVE HANDOVERS
            // ======================
            case 'active':
                $query->where('status', 'active');
                break;

            // ======================
            // HISTORY (expired + revoked)
            // ======================
            case 'history':
                $query->whereIn('status', ['expired', 'revoked']);
                break;

            // ======================
            // MY HANDOVERS
            // ======================
            case 'my':
                $query->where(function ($q) use ($user) {
                    $q->where('from_user_id', $user->id)
                        ->orWhere('to_user_id', $user->id);
                });
                break;

            // ======================
            // ALL (default)
            // ======================
            case 'all':
            default:
                // no status filter
                break;
        }

        // ======================
        // INSTITUTION SCOPE
        // ======================
        if (! $user->hasRole('Super admin') && $user->institution_id) {
            $query->where(function ($q) use ($user) {
                $q->whereHas('fromUser', function ($q2) use ($user) {
                    $q2->where('institution_id', $user->institution_id);
                })->orWhereHas('toUser', function ($q2) use ($user) {
                    $q2->where('institution_id', $user->institution_id);
                });
            });
        }

        // ======================
        // SEARCH
        // ======================
        if (!empty($this->search_keyword)) {
            $query->where(function ($q) {
                $q->whereHas(
                    'fromUser',
                    fn($q2) =>
                    $q2->where('name', 'like', '%' . $this->search_keyword . '%')
                )->orWhereHas(
                    'toUser',
                    fn($q2) =>
                    $q2->where('name', 'like', '%' . $this->search_keyword . '%')
                );
            });
        }

        $handovers = $query->latest()->paginate(10);

        return view('livewire.handover.handover-component', [
            'handovers' => $handovers,
        ])->layout('layouts.app');
    }
}
