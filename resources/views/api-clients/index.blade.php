@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h4>Institution API Clients</h4>

        <a href="{{ route('api-clients.create') }}" class="btn btn-primary btn-sm">
            + Register Institution
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('secret'))
        <div class="alert alert-warning">
            <strong>NEW CLIENT SECRET:</strong><br>
            {{ session('secret') }} <br>
            <small>⚠ Copy now. It will not be shown again.</small>
        </div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Institution</th>
                <th>Code</th>
                <th>OAuth Client ID</th>
                <th>Status</th>
                <th width="280">Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($clients as $c)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $c->institution_name }}</td>
                <td>{{ $c->institution_code }}</td>
                <td>{{ $c->client_id }}</td>
                <td>
                    @if($c->active)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-danger">Revoked</span>
                    @endif
                </td>

                {{-- ACTION BUTTONS GO HERE --}}
                <td class="d-flex gap-1">

                    <a href="{{ route('api-clients.edit', $c->id) }}"
                        class="btn btn-sm btn-warning">
                        Edit
                    </a>


                    <form method="POST"
                          action="/api-clients/{{ $c->id }}/rotate"
                          onsubmit="return confirm('Rotate client secret?');">
                        @csrf
                        <button class="btn btn-sm btn-secondary">
                            Rotate
                        </button>
                    </form>

                    <form method="POST"
                          action="/api-clients/{{ $c->id }}/revoke"
                          onsubmit="return confirm('Revoke this client?');">
                        @csrf
                        <button class="btn btn-sm btn-danger">
                            Revoke
                        </button>
                    </form>

                    <a href="{{ route('api-clients.credentials.pdf', $c->id) }}"
                        class="btn btn-sm btn-info">
                        PDF
                    </a>


                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

</div>
@endsection
