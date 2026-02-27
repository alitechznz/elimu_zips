<div>
    <form wire:submit.prevent="SaveGeneralDetail" class="row g-3 needs-validation custom-input" novalidate>

        {{-- Project title --}}
        <div class="col-xxl-12 col-sm-12">
            <label class="form-label" for="project_title">Project Title<span class="txt-danger">*</span></label>
            <input class="form-control @error('project_title') is-invalid @enderror"
                   id="project_title"
                   wire:model.defer="project_title"
                   type="text"
                   placeholder="Enter Project Title">
            @error('project_title') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        {{-- dates --}}
        <div class="col-xxl-4 col-sm-6">
            <label class="form-label" for="start_date">Project Start date<span class="txt-danger">*</span></label>
            <input class="form-control @error('start_date') is-invalid @enderror"
                   id="start_date"
                   type="date"
                   wire:model.defer="start_date">
            @error('start_date') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="col-xxl-4 col-sm-6">
            <label class="form-label" for="end_date">Project end date<span class="txt-danger">*</span></label>
            <input class="form-control @error('end_date') is-invalid @enderror"
                   id="end_date"
                   type="date"
                   wire:model.defer="end_date">
            @error('end_date') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        {{-- category --}}
        <div class="col-xxl-12 col-sm-12">
            <label class="form-label" for="project_category">Project Category</label>
            <select class="form-select @error('project_category') is-invalid @enderror"
                    id="project_category"
                    wire:model.defer="project_category">
                <option value="">Choose...</option>
                <option value="A:Strategic">Strategic</option>
                <option value="B:Others">Others</option>
            </select>
            @error('project_category') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        {{-- MAIN SECTOR --}}
        <div class="col-xxl-12 col-sm-12">
            <label class="form-label" for="main_sector">Main Sector<span class="txt-danger">*</span></label>
            <select class="form-select @error('main_sector') is-invalid @enderror"
                    id="main_sector"
                    wire:model.defer="main_sector">
                <option value="">Select...</option>
                @foreach ($sectors as $sector)
                    <option value="{{ $sector->id }}">{{ $sector->name }}</option>
                @endforeach
            </select>
            @error('main_sector') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        {{-- outcome --}}
        <div class="col-xxl-12 col-sm-12">
            <label class="form-label" for="project_outcome">Project Outcome<span class="txt-danger">*</span></label>
            <input class="form-control @error('project_outcome') is-invalid @enderror"
                   id="project_outcome"
                   type="text"
                   wire:model.defer="project_outcome"
                   placeholder="Enter outcome">
            @error('project_outcome') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

      

        {{-- PLANNING --}}
@if($selected_class == 'Project')

    <div class="col-xxl-12 col-sm-12">
        <label class="form-label" for="plan_id">Medium-Term Development plan<span class="txt-danger">*</span></label>
        <select class="form-select @error('plan_id') is-invalid @enderror"
                id="plan_id"
                wire:model.live="plan_id">
            <option value="">--- Choose ---</option>
            @foreach ($middle_term_plans as $p)
                <option value="{{ $p->id }}">{{ $p->name }}</option>
            @endforeach
        </select>
        @error('plan_id') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    <div class="col-xxl-12 col-sm-12">
        <label class="form-label" for="strategic_area">Strategic Area<span class="txt-danger">*</span></label>
        <select class="form-select @error('strategic_area') is-invalid @enderror"
                id="strategic_area"
                wire:model.live="strategic_area">
            <option value="">--- Choose ---</option>
            @foreach ($strategic_areas as $s)
                <option value="{{ $s->id }}">{{ $s->name }}</option>
            @endforeach
        </select>
        @error('strategic_area') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    <div class="col-xxl-12 col-sm-12">
        <label class="form-label" for="priority_area">Priority Area<span class="txt-danger">*</span></label>
        <select class="form-select @error('priority_area') is-invalid @enderror"
                id="priority_area"
                wire:model.live="priority_area">
            <option value="">--- Choose ---</option>
            @foreach ($priority_areas as $pa)
                <option value="{{ $pa->id }}">{{ $pa->name }}</option>
            @endforeach
        </select>
        @error('priority_area') <span class="text-danger">{{ $message }}</span> @enderror
    </div>
@endif



        {{-- contribution (it was not responding because focus maybe; now it's normal input) --}}
        <div class="col-xxl-12 col-sm-12">
            <label class="form-label" for="contribution_sector">Sector Policy and Plan</label>
            <input class="form-control @error('contribution_sector') is-invalid @enderror"
                   id="contribution_sector"
                   type="text"
                   wire:model.defer="contribution_sector">
            @error('contribution_sector') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        {{-- institution (LIVE) --}}
        <div class="col-xxl-12 col-sm-12">
            <label class="form-label" for="institution_id">Administrative Unit (Institution) <span class="txt-danger">*</span></label>
            <select class="form-select @error('institution_id') is-invalid @enderror"
                    id="institution_id"
                    wire:model="institution_id">
                <option value="">--- Choose Institution ---</option>
                @foreach ($institutions as $inst)
                    <option value="{{ $inst->id }}">{{ $inst->name }}</option>
                @endforeach
            </select>
            @error('institution_id') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="col-xxl-12 col-sm-12">
            <label class="form-label">Administrative Unit Name</label>
            <input class="form-control" type="text" value="{{ $organization_name }}" readonly>
        </div>

        {{-- responsible --}}
        <div class="col-xxl-12 col-sm-12">
            <label class="form-label" for="responsible_user">Responsible Officer <span class="txt-danger">*</span></label>
            <select class="form-select @error('responsible_user') is-invalid @enderror"
                    id="responsible_user"
                    wire:model.defer="responsible_user"
                    @disabled(!$institution_id)>
                <option value="">--- Choose ---</option>
                @foreach ($responsible_users as $u)
                    <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                @endforeach
            </select>
            @error('responsible_user') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        {{-- submit --}}
        <div class="col-12 text-end">
            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                <i class="fa fa-save"></i>
                <span wire:loading.remove>Save</span>
                <span wire:loading>Saving...</span>
            </button>
        </div>
    </form>
</div>
