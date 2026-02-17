@extends('layouts.app')
@section('content')
<h3>Customers</h3>
<table class="table table-bordered"><thead><tr><th>Name</th><th>Phone</th><th>Email</th></tr></thead>
<tbody>@foreach($customers as $customer)<tr><td>{{ $customer->name }}</td><td>{{ $customer->phone }}</td><td>{{ $customer->email }}</td></tr>@endforeach</tbody></table>
{{ $customers->links() }}
@endsection
