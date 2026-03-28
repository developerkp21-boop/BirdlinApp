@extends('commanLayout.masterLayout')

@section('pageTitle', 'Agent Call Log — Birdlin')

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
<x-agent.portal-shell active-page="calls" page-title="Call Log">
  <div class="card">
    <div class="ch">
      <span class="ct">Call Log</span>
      <div style="display:flex;gap:8px">
        <input class="inp" style="width:180px" placeholder="Search…" oninput="filterCalls(this)"/>
        <select class="inp" style="width:120px" onchange="filterCalls(this)">
          <option value="">All Status</option>
          <option>Booked</option><option>Missed</option><option>Transferred</option>
        </select>
      </div>
    </div>
    <table class="dt" id="callTable">
      <thead><tr><th>Caller</th><th>Client</th><th>Time</th><th>Dur.</th><th>Status</th><th>Notes</th></tr></thead>
      <tbody>
        <tr><td><div class="cr"><div class="av" style="background:#DCFCE7;color:#16A34A">JH</div><div><div style="font-weight:500">James Hartwell</div><div style="font-size:11px;color:var(--g400)">+1 614-555-0391</div></div></div></td><td>Smith HVAC</td><td style="font-family:var(--mono);font-size:12px">11:42 AM</td><td style="font-family:var(--mono);font-size:12px">3:12</td><td><span class="pill pg">Booked</span></td><td style="font-size:12px;color:var(--g500)">Drain repair — booked Mar 28</td></tr>
        <tr><td><div class="cr"><div class="av" style="background:#FFF7ED;color:#D97706">LP</div><div><div style="font-weight:500">Linda Park</div><div style="font-size:11px;color:var(--g400)">+1 614-555-0821</div></div></div></td><td>Mike's Plumbing</td><td style="font-family:var(--mono);font-size:12px">11:29 AM</td><td style="font-family:var(--mono);font-size:12px">1:05</td><td><span class="pill pa">Transferred</span></td><td style="font-size:12px;color:var(--g500)">Emergency burst pipe</td></tr>
        <tr><td><div class="cr"><div class="av" style="background:#EFF6FF;color:#2563EB">TB</div><div><div style="font-weight:500">Tom Briggs</div><div style="font-size:11px;color:var(--g400)">+1 614-555-0147</div></div></div></td><td>Capitol Roofing</td><td style="font-family:var(--mono);font-size:12px">11:14 AM</td><td style="font-family:var(--mono);font-size:12px">2:47</td><td><span class="pill pb">Message</span></td><td style="font-size:12px;color:var(--g500)">Roof inspection quote</td></tr>
        <tr><td><div class="cr"><div class="av" style="background:#FEF2F2;color:#DC2626">??</div><div><div style="font-weight:500">Unknown</div><div style="font-size:11px;color:var(--g400)">+1 614-555-????</div></div></div></td><td>Clean &amp; Shine</td><td style="font-family:var(--mono);font-size:12px">10:33 AM</td><td style="font-family:var(--mono);font-size:12px">0:00</td><td><span class="pill pr">Missed</span></td><td>—</td></tr>
        <tr><td><div class="cr"><div class="av" style="background:#DCFCE7;color:#16A34A">SO</div><div><div style="font-weight:500">Sara Okonkwo</div><div style="font-size:11px;color:var(--g400)">+1 614-555-0034</div></div></div></td><td>Smith HVAC</td><td style="font-family:var(--mono);font-size:12px">10:58 AM</td><td style="font-family:var(--mono);font-size:12px">4:02</td><td><span class="pill pg">Booked</span></td><td style="font-size:12px;color:var(--g500)">Annual maintenance booked</td></tr>
      </tbody>
    </table>
  </div>
</x-agent.portal-shell>
@endsection
