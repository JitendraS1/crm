@extends('layouts.app')
@section('content')
<h3>Bookings</h3>
<table class="table"><thead><tr><th>ID</th><th>Customer</th><th>Plot</th><th>Amount</th><th>Date</th></tr></thead>
<tbody>@foreach($bookings as $booking)<tr><td>{{ $booking->id }}</td><td>{{ $booking->customer_id }}</td><td>{{ $booking->plot_id }}</td><td>{{ $booking->booking_amount }}</td><td>{{ $booking->booking_date }}</td></tr>@endforeach</tbody></table>
{{ $bookings->links() }}
@endsection
