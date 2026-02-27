@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h5>Register Institution API Client</h5>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('api-clients.store') }}">
                @csrf

                {{-- OAuth Client --}}
                <div class="mb-3">
                    <label class="form-label">OAuth Client</label>
                    <select name="client_id" class="form-control" required>
                        <option value="">-- Select OAuth Client --</option>
                        @foreach($oauthClients as $client)
                            <option value="{{ $client->id }}">
                                {{ $client->name ?? 'Client #' . $client->id }}
                            </option>
                        @endforeach
                    </select>
                    @error('client_id') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- Institution Code --}}
                <div class="mb-3">
                    <label class="form-label">Institution Code</label>
                    <input type="text" name="institution_code"
                           class="form-control"
                           placeholder="e.g. MOEVT"
                           required>
                    @error('institution_code') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- Institution Name --}}
                <div class="mb-3">
                    <label class="form-label">Institution Name</label>
                    <input type="text" name="institution_name"
                           class="form-control"
                           placeholder="Ministry of Education and Vocational Training"
                           required>
                    @error('institution_name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- Allowed IPs --}}
                <div class="mb-3">
                    <label class="form-label">Allowed IPs</label>
                    <input type="text" name="allowed_ips"
                           class="form-control"
                           placeholder="196.xxx.xxx.xxx, 197.xxx.xxx.xxx">
                    <small class="text-muted">
                        Comma separated IP addresses. Leave empty to allow all.
                    </small>
                </div>

                {{-- Status --}}
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="active" class="form-control">
                        <option value="1">Active</option>
                        <option value="0">Disabled</option>
                    </select>
                </div>

                <button class="btn btn-primary">
                    Register Institution Client
                </button>

            </form>
        </div>
    </div>
</div>
@endsection
