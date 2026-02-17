@extends('layouts.app')
@section('content')
<div class="row g-3">
  @foreach (['Leads'=>'totalLeads','Customers'=>'totalCustomers','Plots'=>'totalPlots','Bookings'=>'totalBookings','Revenue'=>'totalRevenue','Followups'=>'upcomingFollowups'] as $label => $key)
  <div class="col-6 col-lg-2"><div class="card"><div class="card-body"><small>{{ $label }}</small><h4>{{ $stats[$key] }}</h4></div></div></div>
  @endforeach
</div>
<div class="card mt-4">
  <div class="card-header">Plot Availability</div>
  <div class="card-body"><canvas id="plotChart"></canvas></div>
</div>
<script>
new Chart(document.getElementById('plotChart'), {
    type: 'bar',
    data: {labels:['Available','Hold','Sold'], datasets:[{label:'Plots', data:[{{ $stats['plotAvailability']['Available'] }},{{ $stats['plotAvailability']['Hold'] }},{{ $stats['plotAvailability']['Sold'] }}], backgroundColor:['#198754','#ffc107','#dc3545']}]}
});
</script>
@endsection
