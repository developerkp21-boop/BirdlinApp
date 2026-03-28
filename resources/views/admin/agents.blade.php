@extends('commanLayout.masterLayout')

@section('pageTitle', 'Admin Agents — Birdlin')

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
<x-admin.portal-shell active-page="agents" page-title="Agents">
  <div class="card">
    <div class="ch"><span class="ct">Agents</span><button class="bpri" onclick="openModal('addAgentModal')">+ Add Agent</button></div>
    <table class="dt" id="agentsTbl">
      <thead><tr><th>Agent</th><th>Shift</th><th>Calls This Month</th><th>Bookings</th><th>Avg Handle</th><th>QA Score</th><th>Status</th></tr></thead>
      <tbody>
        <tr><td><div class="cr"><div class="av avc" style="background:linear-gradient(135deg,#F59E0B,#EF4444);color:#fff">MR</div><div><div style="font-weight:600">Maria Rodriguez</div><div style="font-size:11px;color:var(--g400)">maria@birdlin.io · Ext. 101</div></div></div></td><td style="font-size:12px;color:var(--g500)">6am–2pm</td><td style="font-family:var(--mono)">142</td><td><span class="pill pg">94 booked</span></td><td style="font-family:var(--mono);font-size:12px">2:41</td><td><span class="pill pi">4.8 / 5</span></td><td><span class="pill pg">On shift</span></td></tr>
        <tr><td><div class="cr"><div class="av avc" style="background:linear-gradient(135deg,#0891B2,#4F46E5);color:#fff">JC</div><div><div style="font-weight:600">Jay Chen</div><div style="font-size:11px;color:var(--g400)">jay@birdlin.io · Ext. 102</div></div></div></td><td style="font-size:12px;color:var(--g500)">6am–2pm</td><td style="font-family:var(--mono)">98</td><td><span class="pill pg">61 booked</span></td><td style="font-family:var(--mono);font-size:12px">2:29</td><td><span class="pill pi">4.6 / 5</span></td><td><span class="pill pg">On shift</span></td></tr>
        <tr><td><div class="cr"><div class="av avc" style="background:linear-gradient(135deg,#16A34A,#0891B2);color:#fff">RA</div><div><div style="font-weight:600">Rica Alonzo</div><div style="font-size:11px;color:var(--g400)">rica@birdlin.io · Ext. 103</div></div></div></td><td style="font-size:12px;color:var(--g500)">2pm–10pm</td><td style="font-family:var(--mono)">44</td><td><span class="pill pa">26 booked</span></td><td style="font-family:var(--mono);font-size:12px">3:02</td><td><span class="pill pa">4.1 / 5</span></td><td><span class="pill pr">Off shift</span></td></tr>
      </tbody>
    </table>
  </div>
</x-admin.portal-shell>
@endsection
