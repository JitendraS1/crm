@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3"><h3>Leads</h3></div>
<div class="table-responsive">
<table class="table table-striped"><thead><tr><th>Name</th><th>Phone</th><th>Source</th><th>Status</th></tr></thead>
<tbody>@foreach($leads as $lead)<tr><td>{{ $lead->name }}</td><td>{{ $lead->phone }}</td><td>{{ $lead->source }}</td><td>{{ $lead->status }}</td></tr>@endforeach</tbody></table>
</div>
{{ $leads->links() }}
@endsection
