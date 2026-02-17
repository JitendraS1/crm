@extends('layouts.app')
@section('content')
<h3>Plots + Visual Map</h3>
<div class="position-relative border" style="height: 380px; background:#fff;">
  @foreach($plots as $plot)
    <a href="#" class="position-absolute p-2 text-decoration-none status-{{ $plot->status }}" style="left:{{ 20 + $loop->index * 45 }}px;top:{{ 20 + ($loop->index % 6)*45 }}px;width:40px;height:40px;">{{ $plot->plot_number }}</a>
  @endforeach
</div>
@endsection
