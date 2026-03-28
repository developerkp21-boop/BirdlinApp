@extends('commanLayout.masterLayout')

@section('pageTitle', 'Admin Clients — Birdlin')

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
<x-admin.portal-shell active-page="clients" page-title="Clients">
  <div class="card">
    <div class="ch"><span class="ct">All Clients</span><div style="display:flex;gap:8px"><input class="inp" style="width:180px" placeholder="Search clients…" oninput="filterTbl('clientsTbl',this)"/><button class="bpri" onclick="openModal('onboardModal')">+ Onboard</button></div></div>
    <table class="dt" id="clientsTbl">
      <thead><tr><th>Client</th><th>Plan</th><th>Monthly</th><th>Calls Used</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <tr><td><div class="cr"><div class="av" style="background:linear-gradient(135deg,#0891B2,#4F46E5);color:#fff;font-size:10px;border-radius:8px">MP</div><div><div style="font-weight:600">Mike's Plumbing Co.</div><div style="font-size:11px;color:var(--g400)">Columbus, OH · mike@mikesplumbing.com</div></div></div></td><td><span class="pill pi">Growth</span></td><td style="font-family:var(--mono);font-size:12.5px">$549</td><td style="font-family:var(--mono);font-size:12px">32/100</td><td><span class="pill pg">Active</span></td><td><button class="bout" style="font-size:11px;padding:4px 10px" onclick="toast('Viewing client…')">View</button></td></tr>
        <tr><td><div class="cr"><div class="av" style="background:linear-gradient(135deg,#F59E0B,#EF4444);color:#fff;font-size:10px;border-radius:8px">SH</div><div><div style="font-weight:600">Smith HVAC Services</div><div style="font-size:11px;color:var(--g400)">Columbus, OH · smith@smithhvac.com</div></div></div></td><td><span class="pill pi">Growth</span></td><td style="font-family:var(--mono);font-size:12.5px">$549</td><td style="font-family:var(--mono);font-size:12px">40/100</td><td><span class="pill pg">Active</span></td><td><button class="bout" style="font-size:11px;padding:4px 10px" onclick="toast('Viewing client…')">View</button></td></tr>
        <tr><td><div class="cr"><div class="av" style="background:linear-gradient(135deg,#16A34A,#0891B2);color:#fff;font-size:10px;border-radius:8px">CR</div><div><div style="font-weight:600">Capitol Roofing</div><div style="font-size:11px;color:var(--g400)">Columbus, OH · info@capitolroofing.com</div></div></div></td><td><span class="pill pg">Starter</span></td><td style="font-family:var(--mono);font-size:12.5px">$299</td><td style="font-family:var(--mono);font-size:12px">28/40</td><td><span class="pill pa">At limit</span></td><td><button class="bout" style="font-size:11px;padding:4px 10px" onclick="toast('Viewing client…')">View</button></td></tr>
        <tr><td><div class="cr"><div class="av" style="background:linear-gradient(135deg,#7C3AED,#4F46E5);color:#fff;font-size:10px;border-radius:8px">CS</div><div><div style="font-weight:600">Clean &amp; Shine Services</div><div style="font-size:11px;color:var(--g400)">Columbus, OH · hello@cleanshine.com</div></div></div></td><td><span class="pill pg">Starter</span></td><td style="font-family:var(--mono);font-size:12.5px">$299</td><td style="font-family:var(--mono);font-size:12px">14/40</td><td><span class="pill pg">Active</span></td><td><button class="bout" style="font-size:11px;padding:4px 10px" onclick="toast('Viewing client…')">View</button></td></tr>
        <tr><td><div class="cr"><div class="av" style="background:linear-gradient(135deg,#EF4444,#F97316);color:#fff;font-size:10px;border-radius:8px">AE</div><div><div style="font-weight:600">Ace Electrical</div><div style="font-size:11px;color:var(--g400)">Columbus, OH · ace@aceelectrical.com</div></div></div></td><td><span class="pill pg">Starter</span></td><td style="font-family:var(--mono);font-size:12.5px">$299</td><td style="font-family:var(--mono);font-size:12px">19/40</td><td><span class="pill pg">Active</span></td><td><button class="bout" style="font-size:11px;padding:4px 10px" onclick="toast('Viewing client…')">View</button></td></tr>
      </tbody>
    </table>
  </div>
</x-admin.portal-shell>
@endsection
