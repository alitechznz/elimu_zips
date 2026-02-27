@extends('layouts.app')

@section('content')
<div class="container">

    <div class="card">
        <div class="card-header">
            <h5>Edit Institution API Client</h5>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('api-clients.update', $apiClient->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Institution Name</label>
                    <input type="text"
                           name="institution_name"
                           class="form-control"
                           value="{{ $apiClient->institution_name }}"
                           required>
                </div>

                <div class="mb-3">
                    <label>Allowed IPs</label>
                    <input type="text"
                           name="allowed_ips"
                           class="form-control"
                           value="{{ implode(',', $apiClient->allowed_ips ?? []) }}">
                </div>

                <div class="mb-3">
                    <label>Permissions (Scopes)</label>
                    @php
                        $scopes = [
                            'projects.read' => 'Read Projects',
                            'projects.submit' => 'Submit Projects',
                            'projects.update' => 'Update Projects',
                            'reports.read' => 'Read Reports',
                        ];
                    @endphp

                    @foreach($scopes as $key => $label)
                        <div class="form-check">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="scopes[]"
                                   value="{{ $key }}"
                                   {{ in_array($key, $apiClient->scopes ?? []) ? 'checked' : '' }}>
                            <label class="form-check-label">{{ $label }}</label>
                        </div>
                    @endforeach
                </div>

                <div class="mb-3">
                    <label>Status</label>
                    <select name="active" class="form-control">
                        <option value="1" {{ $apiClient->active ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ !$apiClient->active ? 'selected' : '' }}>Revoked</option>
                    </select>
                </div>

                <button class="btn btn-primary">Save</button>
                <a href="{{ route('api-clients.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>

</div>
@endsection
