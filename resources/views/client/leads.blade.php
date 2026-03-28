@extends('commanLayout.masterLayout')

@section('pageTitle', 'Leads — Birdlin')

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
<x-client.portal-shell active-page="leads" page-title="Leads">
  <div class="card">
    <div class="ch">
      <span class="ct">Captured Leads</span>
      <div style="display:flex;gap:8px;flex-wrap:wrap">
        <input class="inp" style="width:160px" placeholder="Search leads…" oninput="filterTbl('leadTbl',this)"/>
        <select class="inp" style="width:130px" onchange="filterTbl('leadTbl',this)">
          <option value="">All Status</option>
          <option>New</option><option>Contacted</option><option>Booked</option><option>Lost</option>
        </select>
      </div>
    </div>
    <table class="dt" id="leadTbl">
      <thead><tr><th>Lead</th><th>Phone</th><th>Source</th><th>Agent</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        <tr><td><div class="cr"><div class="av" style="background:#DCFCE7;color:#16A34A">JH</div><div><div style="font-weight:500">James Hartwell</div><div style="font-size:11px;color:var(--g400)">Drain repair inquiry</div></div></div></td><td style="font-family:var(--mono);font-size:12px">+1 614-555-0391</td><td><span class="pill pi">Call</span></td><td style="font-size:12px;color:var(--g500)">Maria R.</td><td style="font-size:12px;color:var(--g500);font-family:var(--mono)">Mar 25</td><td><select class="inp" style="width:110px;font-size:11px;padding:4px 6px" onchange="toast('Status updated ✓')"><option>Booked</option><option>New</option><option>Contacted</option><option>Lost</option></select></td><td><button class="bout" style="font-size:11px;padding:4px 10px" onclick="toast('Opening lead…')">View</button></td></tr>
        <tr><td><div class="cr"><div class="av" style="background:#FFF7ED;color:#D97706">LP</div><div><div style="font-weight:500">Linda Park</div><div style="font-size:11px;color:var(--g400)">Emergency burst pipe</div></div></div></td><td style="font-family:var(--mono);font-size:12px">+1 614-555-0821</td><td><span class="pill pi">Call</span></td><td style="font-size:12px;color:var(--g500)">Maria R.</td><td style="font-size:12px;color:var(--g500);font-family:var(--mono)">Mar 25</td><td><select class="inp" style="width:110px;font-size:11px;padding:4px 6px" onchange="toast('Status updated ✓')"><option>Contacted</option><option>New</option><option>Booked</option><option>Lost</option></select></td><td><button class="bout" style="font-size:11px;padding:4px 10px" onclick="toast('Opening lead…')">View</button></td></tr>
        <tr><td><div class="cr"><div class="av" style="background:#EFF6FF;color:#2563EB">RK</div><div><div style="font-weight:500">Robert Kim</div><div style="font-size:11px;color:var(--g400)">Water heater install</div></div></div></td><td style="font-family:var(--mono);font-size:12px">+1 614-555-0209</td><td><span class="pill pi">Call</span></td><td style="font-size:12px;color:var(--g500)">Jay C.</td><td style="font-size:12px;color:var(--g500);font-family:var(--mono)">Mar 24</td><td><select class="inp" style="width:110px;font-size:11px;padding:4px 6px" onchange="toast('Status updated ✓')"><option>Booked</option><option selected>New</option><option>Contacted</option><option>Lost</option></select></td><td><button class="bout" style="font-size:11px;padding:4px 10px" onclick="toast('Opening lead…')">View</button></td></tr>
        <tr><td><div class="cr"><div class="av" style="background:#F5F3FF;color:#7C3AED">AN</div><div><div style="font-weight:500">Amy Nguyen</div><div style="font-size:11px;color:var(--g400)">Toilet repair quote</div></div></div></td><td style="font-family:var(--mono);font-size:12px">+1 614-555-0441</td><td><span class="pill pgr">Form</span></td><td style="font-size:12px;color:var(--g500)">Maria R.</td><td style="font-size:12px;color:var(--g500);font-family:var(--mono)">Mar 24</td><td><select class="inp" style="width:110px;font-size:11px;padding:4px 6px" onchange="toast('Status updated ✓')"><option>New</option><option>Contacted</option><option>Booked</option><option>Lost</option></select></td><td><button class="bout" style="font-size:11px;padding:4px 10px" onclick="toast('Opening lead…')">View</button></td></tr>
        <tr><td><div class="cr"><div class="av" style="background:#FEF2F2;color:#DC2626">DW</div><div><div style="font-weight:500">Dan Willis</div><div style="font-size:11px;color:var(--g400)">Annual maintenance</div></div></div></td><td style="font-family:var(--mono);font-size:12px">+1 614-555-0788</td><td><span class="pill pi">Call</span></td><td style="font-size:12px;color:var(--g500)">Jay C.</td><td style="font-size:12px;color:var(--g500);font-family:var(--mono)">Mar 23</td><td><select class="inp" style="width:110px;font-size:11px;padding:4px 6px" onchange="toast('Status updated ✓')"><option selected>Lost</option><option>New</option><option>Contacted</option><option>Booked</option></select></td><td><button class="bout" style="font-size:11px;padding:4px 10px" onclick="toast('Opening lead…')">View</button></td></tr>
      </tbody>
    </table>
  </div>
</x-client.portal-shell>
@endsection
