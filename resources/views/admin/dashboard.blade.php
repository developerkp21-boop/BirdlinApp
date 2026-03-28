@extends('commanLayout.masterLayout')

@section('pageTitle', 'Admin Panel — Birdlin')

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
<x-admin.portal-shell active-page="dashboard" page-title="Overview">
  <div class="mg">
    <div class="mcard"><div class="mic" style="background:#EEF2FF"><svg viewBox="0 0 20 20" fill="#4F46E5"><path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"/><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"/></svg></div><div class="ml">Monthly Revenue</div><div class="mv">$3,891</div><div class="mch cup">↑ $598 vs last month</div></div>
    <div class="mcard"><div class="mic" style="background:#DCFCE7"><svg viewBox="0 0 20 20" fill="#16A34A"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/></svg></div><div class="ml">Active Clients</div><div class="mv">8</div><div class="mch cup">+2 this month</div></div>
    <div class="mcard"><div class="mic" style="background:#EFF6FF"><svg viewBox="0 0 20 20" fill="#2563EB"><path fill-rule="evenodd" d="M7 2a2 2 0 00-2 2v12a2 2 0 002 2h6a2 2 0 002-2V4a2 2 0 00-2-2H7zm3 14a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/></svg></div><div class="ml">Calls This Month</div><div class="mv">284</div><div class="mch cup">↑ 41 vs last month</div></div>
    <div class="mcard"><div class="mic" style="background:#FEF3C7"><svg viewBox="0 0 20 20" fill="#D97706"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg></div><div class="ml">Bookings</div><div class="mv">181</div><div class="mch cup">64% avg rate</div></div>
  </div>
  <div class="tc2">
    <div style="display:flex;flex-direction:column;gap:16px">
      <div class="card">
        <div class="ch"><span class="ct">All Clients</span><a class="bout" style="font-size:12px;padding:5px 12px" href="{{ route('admin.clients') }}">Open list</a></div>
        <div class="clr"><div class="av" style="background:linear-gradient(135deg,#0891B2,#4F46E5);color:#fff;font-size:10px;border-radius:8px">MP</div><div class="cli"><div class="cln">Mike's Plumbing Co.</div><div class="clm">Columbus, OH · Plumbing</div></div><div class="clu"><div class="clc">32<span style="color:var(--g300);font-weight:400">/100</span></div><div class="clp">Growth · $549/mo</div></div><span class="pill pg">Active</span></div>
        <div class="clr"><div class="av" style="background:linear-gradient(135deg,#F59E0B,#EF4444);color:#fff;font-size:10px;border-radius:8px">SH</div><div class="cli"><div class="cln">Smith HVAC Services</div><div class="clm">Columbus, OH · HVAC</div></div><div class="clu"><div class="clc">40<span style="color:var(--g300);font-weight:400">/100</span></div><div class="clp">Growth · $549/mo</div></div><span class="pill pg">Active</span></div>
        <div class="clr"><div class="av" style="background:linear-gradient(135deg,#16A34A,#0891B2);color:#fff;font-size:10px;border-radius:8px">CR</div><div class="cli"><div class="cln">Capitol Roofing</div><div class="clm">Columbus, OH · Roofing</div></div><div class="clu"><div class="clc">28<span style="color:var(--g300);font-weight:400">/40</span></div><div class="clp">Starter · $299/mo</div></div><span class="pill pa">At limit</span></div>
      </div>
      <div class="card">
        <div class="ch"><span class="ct">Agent Performance — March 2026</span><a class="bout" style="font-size:12px;padding:5px 12px" href="{{ route('admin.agents') }}">Manage agents</a></div>
        <table class="dt">
          <thead><tr><th>Agent</th><th>Shift</th><th>Calls</th><th>Bookings</th><th>Avg Handle</th><th>QA</th><th>Status</th></tr></thead>
          <tbody>
            <tr><td><div class="cr"><div class="av avc" style="background:linear-gradient(135deg,#F59E0B,#EF4444);color:#fff">MR</div><div style="font-weight:500">Maria R.</div></div></td><td style="font-size:12px;color:var(--g500)">6am–2pm</td><td style="font-family:var(--mono);font-size:12px">142</td><td><span class="pill pg">94 booked</span></td><td style="font-family:var(--mono);font-size:12px">2:41</td><td><span class="pill pi">4.8/5</span></td><td><span class="pill pg">On shift</span></td></tr>
            <tr><td><div class="cr"><div class="av avc" style="background:linear-gradient(135deg,#0891B2,#4F46E5);color:#fff">JC</div><div style="font-weight:500">Jay C.</div></div></td><td style="font-size:12px;color:var(--g500)">6am–2pm</td><td style="font-family:var(--mono);font-size:12px">98</td><td><span class="pill pg">61 booked</span></td><td style="font-family:var(--mono);font-size:12px">2:29</td><td><span class="pill pi">4.6/5</span></td><td><span class="pill pg">On shift</span></td></tr>
            <tr><td><div class="cr"><div class="av avc" style="background:linear-gradient(135deg,#16A34A,#0891B2);color:#fff">RA</div><div style="font-weight:500">Rica A.</div></div></td><td style="font-size:12px;color:var(--g500)">2pm–10pm</td><td style="font-family:var(--mono);font-size:12px">44</td><td><span class="pill pa">26 booked</span></td><td style="font-family:var(--mono);font-size:12px">3:02</td><td><span class="pill pa">4.1/5</span></td><td><span class="pill pr">Off shift</span></td></tr>
          </tbody>
        </table>
      </div>
    </div>
    <div style="display:flex;flex-direction:column;gap:16px">
      <div class="card cb">
        <div style="font-size:12px;font-weight:700;color:var(--g500);margin-bottom:10px;text-transform:uppercase;letter-spacing:.6px">Revenue Breakdown</div>
        <div class="bp" style="padding:14px;margin-bottom:12px"><div class="bpn">March 2026 MRR</div><div class="bpp">$3,891</div><div style="margin-top:6px;font-size:11px;opacity:.7">Next billing: March 31, 2026</div></div>
        <div class="sr"><span class="srlab">Starter plans (4 × $299)</span><span class="srval">$1,196</span></div>
        <div class="sr"><span class="srlab">Growth plans (2 × $549)</span><span class="srval">$1,098</span></div>
        <div class="sr"><span class="srlab">Overage charges</span><span class="srval">$247</span></div>
        <div class="sr"><span class="srlab">Setup fees</span><span class="srval">$350</span></div>
        <div class="sr" style="border-top:2px solid var(--g200);padding-top:10px;margin-top:4px"><span class="srlab" style="font-weight:700;color:var(--g800)">Total collected</span><span class="srval" style="color:var(--ind)">$2,891</span></div>
      </div>
      <div class="card cb">
        <div style="font-size:12px;font-weight:700;color:var(--g500);margin-bottom:10px;text-transform:uppercase;letter-spacing:.6px">Live Activity</div>
        <div class="ai"><div class="ad" style="background:var(--grn-m)"></div><div class="ac"><div class="at">Booking confirmed</div><div class="as">James Hartwell → Mike's Plumbing</div></div><div class="atime">now</div></div>
        <div class="ai"><div class="ad" style="background:var(--amb-m)"></div><div class="ac"><div class="at">Call transferred</div><div class="as">Emergency → Mike (614-555-0100)</div></div><div class="atime">4m</div></div>
        <div class="ai"><div class="ad" style="background:var(--ind)"></div><div class="ac"><div class="at">New client onboarded</div><div class="as">Ace Electrical — Starter plan</div></div><div class="atime">1h</div></div>
        <div class="ai"><div class="ad" style="background:var(--red-m)"></div><div class="ac"><div class="at">Overage triggered</div><div class="as">Capitol Roofing — 2 calls over limit</div></div><div class="atime">2h</div></div>
      </div>
    </div>
  </div>
</x-admin.portal-shell>
@endsection
