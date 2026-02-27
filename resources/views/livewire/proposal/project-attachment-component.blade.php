<div>
   
    <form wire:submit.prevent="saveProjectProposalAttachment"
       enctype="multipart/form-data" class="row g-3">
        <div class="col-md-12">
            <h3 class="sub-title">Project Attachments</h3>
        </div>
        <div class="col-md-12">
            <input type="text" wire:model="proposal_attachment_name" class="form-control @error('proposal_attachment_name') is-invalid @enderror" placeholder="Enter attachment name">
            @error('proposal_attachment_name')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="col-md-6">
            <select wire:model="proposal_attachment_type" class="form-select @error('proposal_attachment_type') is-invalid @enderror">
                <option value="">--- Select Type ---</option>
                <option value="EIA">EIA</option>
                <option value="HIA">HIA</option>
                <option value="Feasibility study">Feasibility study</option>
                <option value="HIV prevention plan">HIV prevention plan</option>
                <option value="Other relevant documentation">Other relevant documentation</option>
            </select>
            @error('proposal_attachment_type')
            <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="col-md-6"  x-data="{ isUploading: false, progress: 0 }"
                            x-on:livewire-upload-start="isUploading = true; progress = 0"
                            x-on:livewire-upload-finish="isUploading = false"
                            x-on:livewire-upload-error="isUploading = false"
                            x-on:livewire-upload-progress="progress = $event.detail.progress">
            <input type="file"
                wire:model="proposal_attachment_file"
                class="form-control @error('proposal_attachment_file') is-invalid @enderror"
                accept=".doc,.docx,.pdf">

            <div class="mt-2" x-show="isUploading">
                <div class="progress">
                    <div class="progress-bar" role="progressbar"
                        x-bind:style="`width: ${progress}%`"
                        x-text="`${progress}%`">
                    </div>
                </div>
            </div>
            
            @error('proposal_attachment_file')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="col-md-12">
            @if ($proposal_attachment_file)
                <x-file-preview :file="$proposal_attachment_file" />
               
            @endif
        </div>
      

        <div class="col-md-12 text-end">
           
            <!-- <button type="submit"
                class="btn btn-success"
                wire:loading.attr="disabled"
                wire:target="saveProjectProposalAttachment,proposal_attachment_file">
                <i class="fa fa-plus"></i> Add
            </button> -->
            @include('includes.btn-loading', [
                'target' => 'saveProjectProposalAttachment',
                'label' => 'Upload',
                'class' => 'btn btn-success'
            ])

            <span class="ms-2" wire:loading wire:target="proposal_attachment_file">
                Uploading...
            </span>
        </div>
    </form>

    <div class="mt-3 table-responsive custom-scrollbar">
        <table class="table table-bordered table-sm table-hover table-striped table-responsive custom-scrollbar-sm">
            <thead class="table-light">
            <tr class="text-capitalize">
                <th scope="col" width="70">SN</th>
                <th scope="col">Name</th>
                <th scope="col">TYpe</th>
                <th width="150"></th>
            </tr>
            </thead>
            <tbody>
            @forelse($project_proposal_attachments as $attachment)
                <tr>
                    <td>{{ $loop->index + 1 }}</td>
                    <td class="text-nowrap" title="{{ $attachment->attachment_name }}">{{ Str::limit($attachment->attachment_name, 100, '...') }}</td>
                    <td>{{ $attachment->type }}</td>
                    <td>
                        <button wire:confirm="Are you sure you want to delete attachment" wire:click="deleteAttachment({{ $attachment->id }})" class="btn btn-danger btn-sm">
                            Delete
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center text-danger">No attachment found</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="row">
        <div class="col-md-12 text-end mt-3">
            <button type="button" class="btn btn-info" wire:click="proposalFinish">Finish</button>
        </div>
    </div>
</div>
