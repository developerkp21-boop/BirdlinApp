@extends('commanLayout.masterLayout')

@section('pageTitle', 'Call History — Birdlin')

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
<x-client.portal-shell active-page="calls" page-title="Call History">
  <div class="card" style="margin-bottom:16px">
    <div class="ch">
      <span class="ct">All Call History</span>
      <div style="display:flex;gap:8px;flex-wrap:wrap">
        <input class="inp" style="width:160px" placeholder="Search…" oninput="filterTbl('callTbl',this)"/>
        <select class="inp" style="width:130px" onchange="filterTbl('callTbl',this)"><option value="">All Outcomes</option><option>Booked</option><option>Transferred</option><option>Message</option><option>Missed</option></select>
        <button class="bout" style="font-size:12px;padding:6px 12px">Export CSV</button>
      </div>
    </div>
    <table class="dt" id="callTbl">
      <thead><tr><th>Caller</th><th>Date &amp; Time</th><th>Dur.</th><th>Outcome</th><th>Agent</th><th>Recording</th></tr></thead>
      <tbody>
        <tr><td><div class="cr"><div class="av" style="background:#DCFCE7;color:#16A34A">JH</div><div><div style="font-weight:500">James Hartwell</div><div style="font-size:11px;color:var(--g400)">Drain repair</div></div></div></td><td style="font-size:12px;font-family:var(--mono);color:var(--g500)">Mar 25, 11:42 AM</td><td style="font-family:var(--mono);font-size:12px">3:12</td><td><span class="pill pg">Booked</span></td><td style="font-size:12px;color:var(--g500)">Maria R.</td><td><button class="rp-btn" onclick="toast('Playing recording…')">▶</button></td></tr>
        <tr><td><div class="cr"><div class="av" style="background:#FFF7ED;color:#D97706">LP</div><div><div style="font-weight:500">Linda Park</div><div style="font-size:11px;color:var(--g400)">Emergency pipe</div></div></div></td><td style="font-size:12px;font-family:var(--mono);color:var(--g500)">Mar 25, 11:29 AM</td><td style="font-family:var(--mono);font-size:12px">1:05</td><td><span class="pill pa">Transferred</span></td><td style="font-size:12px;color:var(--g500)">Maria R.</td><td><button class="rp-btn" onclick="toast('Playing recording…')">▶</button></td></tr>
        <tr><td><div class="cr"><div class="av" style="background:#DCFCE7;color:#16A34A">RK</div><div><div style="font-weight:500">Robert Kim</div><div style="font-size:11px;color:var(--g400)">Water heater</div></div></div></td><td style="font-size:12px;font-family:var(--mono);color:var(--g500)">Mar 24, 2:17 PM</td><td style="font-family:var(--mono);font-size:12px">4:34</td><td><span class="pill pg">Booked</span></td><td style="font-size:12px;color:var(--g500)">Jay C.</td><td><button class="rp-btn" onclick="toast('Playing recording…')">▶</button></td></tr>
        <tr><td><div class="cr"><div class="av" style="background:#FEF2F2;color:#DC2626">??</div><div><div style="font-weight:500">Unknown</div><div style="font-size:11px;color:var(--g400)">No answer</div></div></div></td><td style="font-size:12px;font-family:var(--mono);color:var(--g500)">Mar 23, 9:10 AM</td><td style="font-family:var(--mono);font-size:12px">0:00</td><td><span class="pill pr">Missed</span></td><td style="font-size:12px;color:var(--g500)">—</td><td>—</td></tr>
      </tbody>
    </table>
  </div>
  <div class="card cb">
    <div class="sl">Recent Recordings</div>
    <div class="rr"><button class="rp-btn" onclick="toast('Playing…')">▶</button><div class="ri"><div class="rn">James Hartwell — Drain Repair</div><div class="rm">Mar 25, 11:42 AM · Maria R. · Booked</div></div><div class="rd">3:12</div></div>
    <div class="rr"><button class="rp-btn" onclick="toast('Playing…')">▶</button><div class="ri"><div class="rn">Linda Park — Emergency Burst Pipe</div><div class="rm">Mar 25, 11:29 AM · Maria R. · Transferred</div></div><div class="rd">1:05</div></div>
    <div class="rr"><button class="rp-btn" onclick="toast('Playing…')">▶</button><div class="ri"><div class="rn">Robert Kim — Water Heater Install</div><div class="rm">Mar 24, 2:17 PM · Jay C. · Booked</div></div><div class="rd">4:34</div></div>
  </div>
</x-client.portal-shell>
@endsection
