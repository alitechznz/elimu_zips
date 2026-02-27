<div>
    <div class="card">
        <div class="card-body">
            <div class="container-fluid">
                <div class="page-title">
                    <div class="row">
                        <div class="col-sm-6 p-0">
                            <h3>Add Financial</h3>
                        </div>
                    </div>
                </div>
                <div class="row">
                      <!-- Concept Note ID Dropdown -->
                {{-- <div class="mb-4 col-sm-6 col-md-6 col-lg-6">
                    <label for="conceptNote">Project Name <span class="text-danger">*</span></label>
                    <input type="text" wire:model="conceptNote" class="form-control @error('conceptNote') is-invalid @enderror" id="conceptNote" value="" readonly disabled>
                    @error("conceptNote")
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div> --}}

                <div class="mb-4 col-sm-6 col-md-6 col-lg-6">
                    {{-- <p>Project ID: {{ $project_id }}</p>
    <p>Project Name: {{ $project_name }}</p> --}}
                    <label for="concept_note">Project Name <span class="text-danger">*</span></label>
                    <textarea wire:model="project_name"
                        class="form-control @error('project_name') is-invalid @enderror"
                        placeholder="Enter project_name"
                        rows="3"
                        readonly>
                    </textarea>

                    <input type="hidden" wire:model="project_id" class="form-control @error('project_id') is-invalid @enderror" readonly>

                    {{-- <select wire:model="concept_note" class="form-control @error('concept_note') is-invalid @enderror" id="concept_note">
                        <option value="">--Select Project Name--</option>
                        @foreach ($projects as $data)
                            <option value="{{ $data->id }}">{{ $data->projectname }}</option>
                        @endforeach
                    </select> --}}
                    @error("concept_note")
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>


                    <!-- Outcomes Dropdown -->
                    <div class="mb-4 col-sm-6 col-md-6 col-lg-6">
                        <label for="outcome">Outcome <span class="text-danger">*</span></label>
                        <select id="outcome" wire:model='outcome' class="form-control @error('outcome') is-invalid @enderror">
                            <option value="">--Choose--</option>
                            @foreach ($outcomes as $out)
                                <option value="{{ $out->id }}">{{ $out->name }}</option>
                            @endforeach
                        </select>
                        @error("outcome")
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Outputs Dropdown -->
                    <div class="mb-4 col-sm-6 col-md-6 col-lg-6">
                        <label for="output">Output <span class="text-danger">*</span></label>
                        <select id="output" wire:model='output' class="form-control @error('output') is-invalid @enderror">
                            <option value="">--Choose--</option>
                            @foreach ($outputs as $ot)
                                <option value="{{ $ot->id }}">{{ $ot->name }}</option>
                            @endforeach
                        </select>
                        @error("output")
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Activities Dropdown -->
                    <div class="mb-4 col-sm-6 col-md-6 col-lg-6">
                        <label for="activity">Activity <span class="text-danger">*</span></label>
                        <select id="activity" wire:model='activity' class="form-control @error('activity') is-invalid @enderror">
                            <option value="">--Choose--</option>
                        </select>
                        @error("activity")
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    <!-- Agreement Reference -->
                    <div class="mb-4 col-sm-6 col-md-6 col-lg-6">
                        <label for="amount">Planned Amount (TZS)<span class="text-danger">*</span></label>
                        <input type="text" wire:model="amount" class="form-control @error('amount') is-invalid @enderror" id="amount" readonly disabled>
                        @error("amount")
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    <div class="mb-4 col-sm-6 col-md-6 col-lg-6">
                        <label for="requested_amount">Requested Amount TZS<span class="text-danger">*</span></label>
                        <input type="text" wire:model="requested_amount" class="form-control @error('requested_amount') is-invalid @enderror" id="requested_amount" placeholder="Enter Requested Amount">
                        @error("requested_amount")
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    <div class="mb-4 col-sm-12 col-md-12 col-lg-12">
                        <label for="percent_requested">% Requested <span class="text-danger">*</span></label>
                        <input type="text" wire:model="percent_requested" class="form-control @error('percent_requested') is-invalid @enderror" id="percent_requested" readonly disabled>
                        @error("percent_requested")
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <div class="col-12 text-end">
                        <button type="button" wire:click.prevent="store" class="{{ $update ? 'btn btn-success' : 'btn btn-primary' }}">  {{ $update ? 'Update' : 'Add' }}</button>
                    </div>

                </div>
            </div>



            <div class="table-responsive custom-scrollbar">
                <table class="table table-bordered table-sm table-hover table-striped table-responsive custom-scrollbar-sm mt-5">
                    <thead class="table-light">
                    <tr class="text-capitalize">
                        <th scope="col">SN </th>
                        <th scope="col">Project Name </th>
                        <th scope="col">Output </th>
                        <th scope="col">Planned_Amount (TZS) </th>
                        <th scope="col">Requested_Amount  (TZS)</th>
                        <th scope="col">% Requested </th>
                        <th scope="col" width="220">Actions</th>
                    </tr>
                    </thead>
                    <tbody x-ref="tbody">
                    @forelse ($financialImplementations as $financialImplementation)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $financialImplementation->conceptNote->projectname }}</td>
                            <td title="{{ $financialImplementation->output->output }}">{{ Str::limit($financialImplementation->output->output , 30)}}</td>
                            <td>{{ number_format($financialImplementation->proposalActivity->planning_amount, 2, '.', ',') }} TZS</td>
                            <td>{{ number_format($financialImplementation->requested_amount, 2, '.', ',') }} TZS</td>
                            <td>{{ $financialImplementation->percent_requested }}%</td>
                            <td style="display: flex; gap:5px;">
                                <a href="#" wire:click="edit({{ $financialImplementation->id }})"
                                   class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modal-sponsor">
                                    Edit</a>
                                <a href="#" class="btn btn-sm btn-danger" wire:click="deleteConfirm({{$financialImplementation->id}})"
                                   data-bs-toggle="modal" data-bs-target="#deleteModalFinancial">
                                    Delete</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-danger text-center"> No Data Found</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
                {{ $financialImplementations->links() }}
            </div>

        </div>
    </div>


        <!-- Delete Modal finacing agreement attachement-->
    <div wire:ignore.self class="modal fade" id="deleteModalFinancial" data-backdrop="false" tabindex="-1" role="dialog"
        aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Delete Confirm </h5>
                </div>
                <div class="modal-body">
                    {{-- <p>Are you sure want to delete <strong>{{ $delete_confirm? $delete_confirm->attachment_title: ''  }}</strong> ?
                    </p> --}}
                    <p>Are you sure want to delete ?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary close-btn" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" wire:click.prevent="destroy()" class="btn btn-danger close-modal"
                            data-bs-dismiss="modal">Yes, Delete
                    </button>
                </div>
            </div>
        </div>
    </div>


   

</div>
