@extends('commanLayout.masterLayout')

@section('pageTitle', 'Agent Leads — Birdlin')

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
<x-agent.portal-shell active-page="leads" page-title="Leads">
  <div class="card">
    <div class="ch">
      <span class="ct">My Captured Leads</span>
      <div style="display:flex;gap:8px">
        <input class="inp" style="width:160px" placeholder="Search…" oninput="filterCalls(this)"/>
        <select class="inp" style="width:120px" onchange="filterCalls(this)">
          <option value="">All Status</option><option>Booked</option><option>Contacted</option><option>New</option><option>Lost</option>
        </select>
      </div>
    </div>
    <table class="dt" id="agLeadTbl">
      <thead><tr><th>Caller</th><th>Client</th><th>Service</th><th>Date</th><th>Status</th><th>Notes</th></tr></thead>
      <tbody>
        <tr><td><div class="cr"><div class="av" style="background:#DCFCE7;color:#16A34A">JH</div><div><div style="font-weight:500">James Hartwell</div><div style="font-size:11px;color:var(--g400);font-family:var(--mono)">+1 614-555-0391</div></div></div></td><td>Mike's Plumbing</td><td>Drain Repair</td><td style="font-size:12px;font-family:var(--mono)">Mar 25</td><td><span class="pill pg">Booked</span></td><td style="font-size:12px;color:var(--g500)">Mar 28 @ 2pm</td></tr>
        <tr><td><div class="cr"><div class="av" style="background:#FFF7ED;color:#D97706">LP</div><div><div style="font-weight:500">Linda Park</div><div style="font-size:11px;color:var(--g400);font-family:var(--mono)">+1 614-555-0821</div></div></div></td><td>Mike's Plumbing</td><td>Emergency Pipe</td><td style="font-size:12px;font-family:var(--mono)">Mar 25</td><td><span class="pill pa">Contacted</span></td><td style="font-size:12px;color:var(--g500)">Transferred to Mike</td></tr>
        <tr><td><div class="cr"><div class="av" style="background:#EFF6FF;color:#2563EB">RK</div><div><div style="font-weight:500">Robert Kim</div><div style="font-size:11px;color:var(--g400);font-family:var(--mono)">+1 614-555-0209</div></div></div></td><td>Smith HVAC</td><td>Water Heater</td><td style="font-size:12px;font-family:var(--mono)">Mar 24</td><td><span class="pill pg">Booked</span></td><td style="font-size:12px;color:var(--g500)">Jay handled</td></tr>
        <tr><td><div class="cr"><div class="av" style="background:#F5F3FF;color:#7C3AED">AN</div><div><div style="font-weight:500">Amy Nguyen</div><div style="font-size:11px;color:var(--g400);font-family:var(--mono)">+1 614-555-0441</div></div></div></td><td>Mike's Plumbing</td><td>Toilet Repair</td><td style="font-size:12px;font-family:var(--mono)">Mar 24</td><td><span class="pill pb">Contacted</span></td><td style="font-size:12px;color:var(--g500)">Awaiting callback</td></tr>
        <tr><td><div class="cr"><div class="av" style="background:#DCFCE7;color:#16A34A">SO</div><div><div style="font-weight:500">Sara Okonkwo</div><div style="font-size:11px;color:var(--g400);font-family:var(--mono)">+1 614-555-0034</div></div></div></td><td>Smith HVAC</td><td>Annual Maint.</td><td style="font-size:12px;font-family:var(--mono)">Mar 25</td><td><span class="pill pg">Booked</span></td><td style="font-size:12px;color:var(--g500)">Mar 29 @ 10am</td></tr>
      </tbody>
    </table>
  </div>
</x-agent.portal-shell>
@endsection
