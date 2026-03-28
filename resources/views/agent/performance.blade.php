@extends('commanLayout.masterLayout')

@section('pageTitle', 'Agent Performance — Birdlin')

@section('topnav')
  @include('commanLayout.partials.agent.topnav')
@endsection

@section('modals')
  @include('commanLayout.partials.agent.modals')
@endsection

@push('scripts')
  @include('commanLayout.partials.agent.scripts')
@endpush

@section('content')
<x-agent.portal-shell active-page="performance" page-title="Performance">
  <div class="pgrid">
    <div class="pc"><div class="pv" style="color:var(--grn)">94%</div><div class="pl">Answer Rate</div><div class="ps" style="background:var(--grn-l);color:var(--grn)">↑ Excellent</div></div>
    <div class="pc"><div class="pv" style="color:var(--ind)">2:34</div><div class="pl">Avg Handle Time</div><div class="ps" style="background:var(--ind-l);color:var(--ind)">On Target</div></div>
    <div class="pc"><div class="pv" style="color:var(--amb)">64%</div><div class="pl">Booking Rate</div><div class="ps" style="background:var(--amb-l);color:var(--amb)">↑ Good</div></div>
    <div class="pc"><div class="pv" style="color:var(--grn)">4.8</div><div class="pl">QA Score /5</div><div class="ps" style="background:var(--grn-l);color:var(--grn)">Top Agent</div></div>
    <div class="pc"><div class="pv">142</div><div class="pl">Calls This Month</div><div class="ps" style="background:var(--ind-l);color:var(--ind)">↑ +12%</div></div>
    <div class="pc"><div class="pv" style="color:var(--ind)">94</div><div class="pl">Bookings Made</div><div class="ps" style="background:var(--grn-l);color:var(--grn)">↑ +18%</div></div>
  </div>
</x-agent.portal-shell>
@endsection
