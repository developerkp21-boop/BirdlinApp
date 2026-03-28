@extends('commanLayout.masterLayout')

@section('pageTitle', 'Agent Bookings — Birdlin')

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
<x-agent.portal-shell active-page="bookings" page-title="Bookings">
  <div class="card">
    <div class="ch"><span class="ct">Upcoming Bookings</span><button class="bpri" style="font-size:12px;padding:6px 14px" onclick="openModal('bookingModal')">+ New Booking</button></div>
    <table class="dt" id="agBookingTbl">
      <thead><tr><th>Client</th><th>Contact</th><th>Date &amp; Time</th><th>Service</th><th>Status</th></tr></thead>
      <tbody>
        <tr><td>Mike's Plumbing</td><td><div style="font-weight:500">James Hartwell</div><div style="font-size:11px;color:var(--g400);font-family:var(--mono)">+1 614-555-0391</div></td><td style="font-family:var(--mono);font-size:12px">Mar 28 — 2:00 PM</td><td>Drain Repair</td><td><span class="pill pg">Confirmed</span></td></tr>
        <tr><td>Smith HVAC</td><td><div style="font-weight:500">Sara Okonkwo</div><div style="font-size:11px;color:var(--g400);font-family:var(--mono)">+1 614-555-0034</div></td><td style="font-family:var(--mono);font-size:12px">Mar 29 — 10:00 AM</td><td>Annual Maintenance</td><td><span class="pill pg">Confirmed</span></td></tr>
        <tr><td>Capitol Roofing</td><td><div style="font-weight:500">Tom Briggs</div><div style="font-size:11px;color:var(--g400);font-family:var(--mono)">+1 614-555-0147</div></td><td style="font-family:var(--mono);font-size:12px">Mar 30 — 3:30 PM</td><td>Roof Inspection</td><td><span class="pill pa">Pending</span></td></tr>
      </tbody>
    </table>
  </div>
</x-agent.portal-shell>
@endsection
