@extends('commanLayout.masterLayout')

@section('pageTitle', 'Bookings — Birdlin')

@section('topnav')
  @include('commanLayout.partials.client.topnav')
@endsection

@section('modals')
  @include('commanLayout.partials.client.modals')
@endsection

@push('scripts')
  @include('commanLayout.partials.client.scripts')
@endpush

@section('content')
<x-client.portal-shell active-page="bookings" page-title="Bookings">
  <div class="card">
    <div class="ch"><span class="ct">Upcoming Bookings</span><button class="bpri" style="font-size:12px;padding:6px 14px" onclick="openModal('bookingModal')">+ Add Booking</button></div>
    <table class="dt" id="clientBookingTbl">
      <thead><tr><th>Customer</th><th>Date &amp; Time</th><th>Service</th><th>Agent</th><th>Status</th></tr></thead>
      <tbody>
        <tr><td><div class="cr"><div class="av" style="background:#DCFCE7;color:#16A34A">JH</div><div><div style="font-weight:500">James Hartwell</div><div style="font-size:11px;color:var(--g400);font-family:var(--mono)">+1 614-555-0391</div></div></div></td><td style="font-family:var(--mono);font-size:12px">Mar 28 — 2:00 PM</td><td>Drain Repair</td><td style="font-size:12px;color:var(--g500)">Maria R.</td><td><span class="pill pg">Confirmed</span></td></tr>
        <tr><td><div class="cr"><div class="av" style="background:#DCFCE7;color:#16A34A">RK</div><div><div style="font-weight:500">Robert Kim</div><div style="font-size:11px;color:var(--g400);font-family:var(--mono)">+1 614-555-0209</div></div></div></td><td style="font-family:var(--mono);font-size:12px">Mar 29 — 10:00 AM</td><td>Water Heater Install</td><td style="font-size:12px;color:var(--g500)">Jay C.</td><td><span class="pill pg">Confirmed</span></td></tr>
        <tr><td><div class="cr"><div class="av" style="background:#FFF7ED;color:#D97706">DW</div><div><div style="font-weight:500">Dan Willis</div><div style="font-size:11px;color:var(--g400);font-family:var(--mono)">+1 614-555-0788</div></div></div></td><td style="font-family:var(--mono);font-size:12px">Mar 30 — 3:00 PM</td><td>Annual Maintenance</td><td style="font-size:12px;color:var(--g500)">Maria R.</td><td><span class="pill pa">Pending</span></td></tr>
      </tbody>
    </table>
  </div>
</x-client.portal-shell>
@endsection
