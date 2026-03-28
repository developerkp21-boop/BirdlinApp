@extends('commanLayout.masterLayout')

@section('pageTitle', 'Admin Call Logs — Birdlin')

@section('topnav')
  @include('commanLayout.partials.admin.topnav')
@endsection

@section('modals')
  @include('commanLayout.partials.admin.modals')
@endsection

@push('scripts')
  @include('commanLayout.partials.admin.scripts')
@endpush

@section('content')
<x-admin.portal-shell active-page="logs" page-title="All Call Logs">
  <div class="card">
    <div class="ch"><span class="ct">All Call Logs</span><input class="inp" style="width:200px" placeholder="Search logs…" oninput="filterTbl('logsTbl',this)"/></div>
    <table class="dt" id="logsTbl">
      <thead><tr><th>Caller</th><th>Client</th><th>Agent</th><th>Time</th><th>Duration</th><th>Outcome</th></tr></thead>
      <tbody>
        <tr><td><div class="cr"><div class="av" style="background:#DCFCE7;color:#16A34A">JH</div><div><div style="font-weight:500">James Hartwell</div><div style="font-size:11px;color:var(--g400);font-family:var(--mono)">+1 614-555-0391</div></div></div></td><td>Mike's Plumbing</td><td style="font-size:12px">Maria R.</td><td style="font-family:var(--mono);font-size:12px">11:42 AM</td><td style="font-family:var(--mono);font-size:12px">3:12</td><td><span class="pill pg">Booked</span></td></tr>
        <tr><td><div class="cr"><div class="av" style="background:#FFF7ED;color:#D97706">LP</div><div><div style="font-weight:500">Linda Park</div><div style="font-size:11px;color:var(--g400);font-family:var(--mono)">+1 614-555-0821</div></div></div></td><td>Mike's Plumbing</td><td style="font-size:12px">Maria R.</td><td style="font-family:var(--mono);font-size:12px">11:29 AM</td><td style="font-family:var(--mono);font-size:12px">1:05</td><td><span class="pill pa">Transferred</span></td></tr>
        <tr><td><div class="cr"><div class="av" style="background:#EFF6FF;color:#2563EB">RK</div><div><div style="font-weight:500">Robert Kim</div><div style="font-size:11px;color:var(--g400);font-family:var(--mono)">+1 614-555-0209</div></div></div></td><td>Smith HVAC</td><td style="font-size:12px">Jay C.</td><td style="font-family:var(--mono);font-size:12px">11:14 AM</td><td style="font-family:var(--mono);font-size:12px">2:47</td><td><span class="pill pg">Booked</span></td></tr>
      </tbody>
    </table>
  </div>
</x-admin.portal-shell>
@endsection
