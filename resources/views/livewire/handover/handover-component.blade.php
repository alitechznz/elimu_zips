<div x-data="{ tab: 'new' }" class="m-2">
    <style>
        .compact .btn {
            padding-bottom: 1.3pt;
            padding-top: 1.3pt;
        }

        .compact td {
            padding-bottom: 1.3pt;
            padding-top: 1.3pt;
        }
    </style>

    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6 p-0">
                    <h3>Manage Handover</h3>
                </div>

            </div>
        </div>
    </div>


    <div class="card">
        <div class="card-body">
            <div class="container-fluid">
                <!-- Tab Navigation -->
                <div class="col-sm-6 text-right mb-3">
                    <button wire:click="setTab('all')"
                        class="btn {{ $tab === 'all' ? 'btn-primary' : 'btn-default' }}">All</button>

                    <button wire:click="setTab('my')" class="btn {{ $tab === 'my' ? 'btn-primary' : 'btn-default' }}">My
                        Handover</button>

                    <button wire:click="setTab('history')"
                        class="btn {{ $tab === 'history' ? 'btn-primary' : 'btn-default' }}">Handover
                        History</button>

                    <button wire:click="setTab('active')"
                        class="btn {{ $tab === 'active' ? 'btn-primary' : 'btn-default' }}">Active Handover</button>
                </div>


                <div class="row">
                    <div class="col-6">
                        <div class="input-group">
                            <input type="search" wire:model.live="search_keyword"
                                class="form-control form-control-sm w-auto" placeholder="Search here...">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="float-end">
                            <a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                data-bs-target="#modal-handaover" wire:click="create">
                                <i class="fa fa-plus"></i> Assign New
                            </a>
                        </div>
                    </div>
                </div>
                <div class="table-responsive custom-scrollbar">
                    <table
                        class="table table-bordered table-sm table-hover table-striped table-responsive custom-scrollbar-sm mt-3">
                        <thead class="table-light">
                            <tr class="text-capitalize">
                                <th scope="col">SN</th>
                                <th scope="col">Assigned From</th>
                                <th scope="col">Assigned To</th>
                                <th scope="col">Role name</th>
                                <th scope="col">Start_Date</th>
                                <th scope="col">End_Date</th>
                                <th scope="col">Status</th>
                                <th scope="col" width="220">Actions</th>
                            </tr>
                        </thead>
                        <tbody x-ref="tbody">
                            @forelse ($handovers as $handover)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $handover->fromUser->name ?? 'N/A' }}</td>
                                    <td>{{ $handover->toUser->name ?? 'N/A' }}</td>
                                    <td>{{ $handover->role->name ?? 'N/A' }}</td>


                                    <td>{{ \Carbon\Carbon::parse($handover->start_date)->format('M d Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($handover->end_date)->format('M d Y') }}</td>
                                    <td>
                                        @if ($handover->status === 'active')
                                            <span class="badge bg-success">Active</span>
                                        @elseif ($handover->status === 'revoked')
                                            <span class="badge bg-danger">Revoked</span>
                                        @elseif ($handover->status === 'expired')
                                            <span class="badge bg-warning">Expired</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button
                                                class="btn btn-sm btn-primary dropdown-toggle d-flex align-items-center gap-1"
                                                type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="fa fa-ellipsis-v"></i>
                                                <span>Actions</span>
                                            </button>

                                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">

                                                {{-- STATUS BADGE (HEADER) --}}
                                                @if ($handover->status === 'revoked')
                                                    <li class="dropdown-header text-danger fw-semibold">
                                                        <i class="fa fa-ban me-1"></i> Revoked
                                                    </li>
                                                @elseif($handover->status === 'expired')
                                                    <li class="dropdown-header text-warning fw-semibold">
                                                        <i class="fa fa-clock me-1"></i> Expired
                                                    </li>
                                                @elseif($handover->status === 'active')
                                                    <li class="dropdown-header text-success fw-semibold">
                                                        <i class="fa fa-check-circle me-1"></i> Active
                                                    </li>
                                                @endif

                                                {{-- REVOKED --}}
                                                @if ($handover->status === 'revoked')
                                                    <li>
                                                        <button class="dropdown-item text-danger"
                                                            wire:click="deleteConfirm({{ $handover->id }})"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#deleteHandoverModal">
                                                            <i class="fa fa-trash me-2"></i> Delete
                                                        </button>
                                                    </li>

                                                    {{-- EXPIRED --}}
                                                @elseif($handover->status === 'expired')
                                                    <li>
                                                        <button class="dropdown-item text-danger"
                                                            wire:click="deleteConfirm({{ $handover->id }})"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#deleteHandoverModal">
                                                            <i class="fa fa-trash me-2"></i> Delete
                                                        </button>
                                                    </li>

                                                    {{-- ACTIVE --}}
                                                @elseif(
                                                    $handover->status === 'active' &&
                                                        ($handover->from_user_id === Auth::id() || (Auth::user() && Auth::user()->hasRole('Super admin'))))
                                                    <li>
                                                        <a href="#" class="dropdown-item text-success"
                                                            wire:click="edit({{ $handover->id }})"
                                                            data-bs-toggle="modal" data-bs-target="#modal-handaover">
                                                            <i class="fa fa-edit me-2"></i> Edit
                                                        </a>
                                                    </li>

                                                    <li>
                                                        <button class="dropdown-item text-warning"
                                                            wire:click.prevent="revokeHandoverConfirm({{ $handover->id }})"
                                                            data-bs-toggle="modal" data-bs-target="#revokeHandover">
                                                            <i class="fa fa-ban me-2"></i> Revoke
                                                        </button>
                                                    </li>
                                                @endif

                                            </ul>
                                        </div>
                                    </td>





                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-danger text-center">No data Found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $handovers->links() }}
                </div>
            </div>
        </div>
    </div>


    <!-- Modal Content -->
    <div class="modal fade" wire:ignore.self id="modal-handaover" tabindex="-1" role="dialog"
        aria-labelledby="modal-default" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h2 class="h6 modal-title text-white">{{ $update ? 'Update' : 'Assign' }} Duties</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">

                        <!-- Assign From -->
                        <div class="mb-4 col-md-12" id="from_user_container">
                            <label for="from_user_search">Assign From <span class="text-danger">*</span></label>
                            <div class="position-relative" style="z-index: 1050;">
                                <input type="text" wire:model.live="fromUserSearch" class="form-control"
                                    id="from_user_search" placeholder="Search and select user..." autocomplete="off">

                                <!-- Search Results Dropdown -->
                                @if (!empty($fromUserSearch) && !$from_user)
                                    <div class="list-group"
                                        style="position: absolute; top: 100%; left: 0; right: 0; z-index: 1100; max-height: 250px; overflow-y: auto; border: 1px solid #dee2e6; border-top: none; background: white; margin-top: 0; padding: 0;">
                                        @forelse($this->getFilteredFromUsers() as $user)
                                            <button type="button" wire:click="selectFromUser({{ $user->id }})"
                                                class="list-group-item list-group-item-action text-start"
                                                style="border: none; border-bottom: 1px solid #f1f3f5; padding: 10px 12px; margin: 0; cursor: pointer;">
                                                <div style="font-weight: 500; color: #212529;">{{ $user->name }}
                                                </div>
                                                <div style="font-size: 12px; color: #6c757d;">
                                                    {{ $user->institution?->name ?? 'N/A' }}</div>
                                            </button>
                                        @empty
                                            <div class="list-group-item"
                                                style="border: none; padding: 10px 12px; color: #6c757d; text-align: center;">
                                                No users found
                                            </div>
                                        @endforelse
                                    </div>
                                @endif

                                <!-- Selected User Display -->
                                @if ($from_user)
                                    <div
                                        style="margin-top: 8px; padding: 8px 12px; background-color: #d1ecf1; border: 1px solid #bee5eb; border-radius: 4px; display: flex; justify-content: space-between; align-items: center;">
                                        <span style="color: #0c5460; font-weight: 500;">
                                            {{ \App\Models\User::find($from_user)?->name ?? 'Unknown' }}
                                        </span>
                                        <button type="button" class="btn btn-sm"
                                            style="padding: 0; background: none; border: none; color: #0c5460; cursor: pointer; font-weight: bold;"
                                            wire:click="$set('from_user', null); $set('fromUserSearch', '');">✕</button>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Assign To -->
                        <div class="mb-4 col-md-12" id="to_user_container">
                            <label for="to_user_search">Assign To <span class="text-danger">*</span></label>
                            <div class="position-relative" style="z-index: 1040;">
                                @if (empty($from_user))
                                    <input type="text" class="form-control"
                                        placeholder="Select from user first..." disabled
                                        style="background-color: #e9ecef; cursor: not-allowed;">
                                @else
                                    <input type="text" wire:model.live="toUserSearch" class="form-control"
                                        id="to_user_search" placeholder="Search and select user..."
                                        autocomplete="off">

                                    <!-- Search Results Dropdown -->
                                    @if (!$to_user && !empty($from_user))
                                        <div class="list-group"
                                            style="position: absolute; top: 100%; left: 0; right: 0; z-index: 1100; max-height: 250px; overflow-y: auto; border: 1px solid #dee2e6; border-top: none; background: white; margin-top: 0; padding: 0;">
                                            @forelse($this->getFilteredToUsers() as $user)
                                                <button type="button" wire:click="selectToUser({{ $user->id }})"
                                                    class="list-group-item list-group-item-action text-start"
                                                    style="border: none; border-bottom: 1px solid #f1f3f5; padding: 10px 12px; margin: 0; cursor: pointer;">
                                                    <div style="font-weight: 500; color: #212529;">{{ $user->name }}
                                                    </div>
                                                    <div style="font-size: 12px; color: #6c757d;">
                                                        {{ $user->institution?->name ?? 'N/A' }}</div>
                                                </button>
                                            @empty
                                                <div class="list-group-item"
                                                    style="border: none; padding: 10px 12px; color: #6c757d; text-align: center;">
                                                    No users available in this institution
                                                </div>
                                            @endforelse
                                        </div>
                                    @endif

                                    <!-- Selected User Display -->
                                    @if ($to_user)
                                        <div
                                            style="margin-top: 8px; padding: 8px 12px; background-color: #d1ecf1; border: 1px solid #bee5eb; border-radius: 4px; display: flex; justify-content: space-between; align-items: center;">
                                            <span style="color: #0c5460; font-weight: 500;">
                                                {{ \App\Models\User::find($to_user)?->name ?? 'Unknown' }}
                                            </span>
                                            <button type="button" class="btn btn-sm"
                                                style="padding: 0; background: none; border: none; color: #0c5460; cursor: pointer; font-weight: bold;"
                                                wire:click="$set('to_user', null); $set('toUserSearch', '');">✕</button>
                                        </div>
                                    @endif
                                @endif
                            </div>
                        </div>

                        <!-- Start Date -->
                        <div class="mb-4 col-12" id="start_date_container">
                            <label for="start_date">Start Date <span class="text-danger">*</span></label>
                            <input type="date" wire:model="start_date" class="form-control" id="start_date"
                                min="{{ date('Y-m-d') }}">
                        </div>

                        <!-- End Date -->
                        <div class="mb-4 col-12" id="end_date_container">
                            <label for="end_date">End Date <span class="text-danger">*</span></label>
                            <input type="date" wire:model="end_date" class="form-control" id="end_date"
                                min="{{ date('Y-m-d') }}">
                        </div>

                        <!-- Reason -->
                        <div class="mb-4 col-12" id="reason_container">
                            <label for="reason">Reason <span class="text-danger">*</span></label>
                            <textarea wire:model="reason" class="form-control" id="reason" placeholder="Enter reason" rows="3"></textarea>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger text-gray-600 ms-auto"
                            data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" onclick="handleAssignClick()"
                            wire:click.prevent='assignRole'>{{ $update ? 'Update' : 'Assign' }}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End of Modal Content -->



    <!-- Delete Modal -->
    <div wire:ignore.self class="modal fade" id="deleteHandoverModal" data-backdrop="false" tabindex="-1"
        role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="modal-title text-white">Delete Confirm</h5>
                </div>
                <div class="modal-body">
                    <p>Are you sure want to delete <strong>{{ $delete_confirm ? $delete_confirm->year : '' }}</strong>?
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary close-btn"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="button" wire:click.prevent="destroy()" class="btn btn-danger close-modal"
                        data-bs-dismiss="modal">Yes, Delete</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Revoke Handover Modal -->
    <div wire:ignore.self class="modal fade" id="revokeHandover" data-backdrop="false" tabindex="-1"
        role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="modal-title text-white" id="exampleModalLabel">Revoke Handover</h5>
                </div>
                <div class="modal-body">
                    @if ($revoke_confirm)
                        <p>Are you sure you want to revoke this handover?</p>
                        <div class="card mt-3">
                            <div class="card-body">
                                <p><strong>From:</strong> {{ $revoke_confirm->fromUser->name ?? 'N/A' }}</p>
                                <p><strong>To:</strong> {{ $revoke_confirm->toUser->name ?? 'N/A' }}</p>
                                <p><strong>Role:</strong> {{ $revoke_confirm->role->name ?? 'N/A' }}</p>
                                <p><strong>Period:</strong>
                                    {{ \Carbon\Carbon::parse($revoke_confirm->start_date)->format('M d Y') }} -
                                    {{ \Carbon\Carbon::parse($revoke_confirm->end_date)->format('M d Y') }}</p>
                                <p><strong>Status:</strong> <span
                                        class="badge bg-success">{{ ucfirst($revoke_confirm->status) }}</span></p>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger close-btn" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" wire:click.prevent="revokeHandover()" class="btn btn-primary close-modal"
                        data-bs-dismiss="modal">Yes, Revoke</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        function data() {
            return {
                sortBy: "",
                sortAsc: false,
                sortByColumn($event) {
                    if (this.sortBy === $event.target.innerText) {
                        if (this.sortAsc) {
                            this.sortBy = "";
                            this.sortAsc = false;
                        } else {
                            this.sortAsc = !this.sortAsc;
                        }
                    } else {
                        this.sortBy = $event.target.innerText;
                    }

                    this.getTableRows()
                        .sort(
                            this.sortCallback(
                                Array.from($event.target.parentNode.children).indexOf(
                                    $event.target
                                )
                            )
                        )
                        .forEach((tr) => {
                            this.$refs.tbody.appendChild(tr);
                        });
                },
                getTableRows() {
                    return Array.from(this.$refs.tbody.querySelectorAll("tr"));
                },
                getCellValue(row, index) {
                    return row.children[index].innerText;
                },
                sortCallback(index) {
                    return (a, b) =>
                        ((row1, row2) => {
                            return row1 !== "" &&
                                row2 !== "" &&
                                !isNaN(row1) &&
                                !isNaN(row2) ?
                                row1 - row2 :
                                row1.toString().localeCompare(row2);
                        })(
                            this.getCellValue(this.sortAsc ? a : b, index),
                            this.getCellValue(this.sortAsc ? b : a, index)
                        );
                }
            };
        }
    });
</script>

<script>
    document.addEventListener('livewire:init', () => {

        Livewire.on('closeModal', () => {
            const modalEl = document.getElementById('modal-handaover');

            if (modalEl) {
                const modal = bootstrap.Modal.getInstance(modalEl) ??
                    new bootstrap.Modal(modalEl);

                modal.hide();
            }
        });

    });
</script>

</div>
