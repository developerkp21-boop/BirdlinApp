@extends('commanLayout.masterLayout')

@section('pageTitle', 'Analytics — Birdlin')

@section('topnav')
  @include('commanLayout.partials.client.topnav')
@endsection

@section('modals')
  @include('commanLayout.partials.client.modals')
@endsection

@push('scripts')
  @include('commanLayout.partials.client.scripts')
<script>
document.addEventListener('DOMContentLoaded', renderCharts);
</script>
@endpush

@section('content')
<x-client.portal-shell active-page="analytics" page-title="Analytics">
  <div class="grid-2" style="margin-bottom:16px">
    <div class="card"><div class="ch"><span class="ct">Calls This Month</span></div><div class="cb"><canvas id="lineChart" height="160"></canvas></div></div>
    <div class="card"><div class="ch"><span class="ct">Outcome Breakdown</span></div><div class="cb" style="display:flex;justify-content:center;min-height:220px"><canvas id="donutChart"></canvas></div></div>
  </div>
  <div class="card">
    <div class="ch"><span class="ct">Agent Performance — March 2026</span></div>
    <table class="dt">
      <thead><tr><th>Agent</th><th>Shift</th><th>Calls</th><th>Bookings</th><th>Avg Time</th><th>QA Score</th></tr></thead>
      <tbody>
        <tr><td><div class="cr"><div class="av avc" style="background:linear-gradient(135deg,#F59E0B,#EF4444);color:#fff">MR</div><div style="font-weight:500">Maria R.</div></div></td><td style="font-size:12px;color:var(--g500)">6am–2pm</td><td style="font-family:var(--mono);font-size:12px">142</td><td><span class="pill pg">94 booked</span></td><td style="font-family:var(--mono);font-size:12px">2:41</td><td><span class="pill pi">4.8/5</span></td></tr>
        <tr><td><div class="cr"><div class="av avc" style="background:linear-gradient(135deg,#0891B2,#4F46E5);color:#fff">JC</div><div style="font-weight:500">Jay C.</div></div></td><td style="font-size:12px;color:var(--g500)">6am–2pm</td><td style="font-family:var(--mono);font-size:12px">98</td><td><span class="pill pg">61 booked</span></td><td style="font-family:var(--mono);font-size:12px">2:29</td><td><span class="pill pi">4.6/5</span></td></tr>
      </tbody>
    </table>
  </div>
</x-client.portal-shell>
@endsection
