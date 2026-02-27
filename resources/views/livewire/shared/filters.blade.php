<div class="card mb-3">
@php
  $fyOptions = $fyOptions ?? [];
  $planOptions = $planOptions ?? [];
  $pillarOptions = $pillarOptions ?? [];
  $sectorOptions = $sectorOptions ?? [];
  $typeOptions = $typeOptions ?? [];
  $statusOptions = $statusOptions ?? [];
@endphp


  <div class="card-body">
    <div class="row g-2">

      <div class="col-md-4">
        <label class="form-label">Financial Year</label>
        <select class="form-select" wire:model.live="fy">
          <option value="">All</option>
          @foreach($fyOptions as $o)
            <option value="{{ $o }}">{{ $o }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label">Sector</label>
        <select class="form-select" wire:model.live="sector_id">
          <option value="">All</option>
          @foreach($sectorOptions as $s)
            <option value="{{ $s->id }}">{{ $s->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label">Institution</label>
        <select class="form-select" wire:model.live="institution_id">
          <option value="">All</option>
          @foreach($institutionOptions as $i)
            <option value="{{ $i->id }}">{{ $i->name }}</option>
          @endforeach
        </select>
      </div>

    </div>
  </div>
</div>
