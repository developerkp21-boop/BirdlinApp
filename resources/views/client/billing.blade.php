@extends('commanLayout.masterLayout')

@section('pageTitle', 'Billing & Usage — Birdlin')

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
<x-client.portal-shell active-page="billing" page-title="Billing &amp; Usage">
  <div class="g2" style="margin-bottom:16px">
    <div class="card cb">
      <div class="sl">Usage This Cycle</div>
      <div class="ubw"><div class="ubl"><span class="ubn">Calls used</span><span class="ubv" id="clCallsUsed" style="color:var(--ind)">32/100</span></div><div class="ubt"><div class="ubf" id="clCallsBar" style="width:32%;background:linear-gradient(90deg,var(--ind),var(--pur))"></div></div></div>
      <div class="ubw"><div class="ubl"><span class="ubn">SMS Notifications</span><span class="ubv">28/50</span></div><div class="ubt"><div class="ubf" style="width:56%;background:linear-gradient(90deg,var(--amb-m),var(--red-m))"></div></div></div>
      <div class="ubw"><div class="ubl"><span class="ubn">Storage Used</span><span class="ubv">1.2 GB / 5 GB</span></div><div class="ubt"><div class="ubf" style="width:24%;background:linear-gradient(90deg,var(--tel),var(--blu-m))"></div></div></div>
      <div style="margin-top:16px">
        <div class="sl">March 2026 Invoice</div>
        <div class="sr"><span class="srlab">Growth Plan (Base)</span><span class="srval">$549.00</span></div>
        <div class="sr"><span class="srlab">Overage calls (<span id="clOverageCalls">0</span>)</span><span class="srval" id="clOverageCost" style="color:var(--grn)">$0.00</span></div>
        <div class="sr"><span class="srlab">SMS charges (28)</span><span class="srval">$14.00</span></div>
        <div class="sr" style="border-top:2px solid var(--g200);padding-top:8px;margin-top:4px"><span class="srlab" style="font-weight:700;color:var(--g800)">Total Due Mar 31</span><span class="srval" id="clTotalDue" style="color:var(--ind)">$563.00</span></div>
        <button class="bpri" style="margin-top:14px" onclick="toast('Downloading invoice PDF…')">Download Invoice</button>
      </div>
    </div>
    <div class="card cb">
      <div class="bp"><div class="bpn">Growth Plan</div><div style="display:flex;align-items:baseline;gap:4px"><span class="bpp">$549</span><span class="bpc">/month</span></div><div class="bur"><div><div class="bul">Calls</div><div class="buv">100 incl.</div></div><div><div class="bul">Overage</div><div class="buv">$6.50/call</div></div></div></div>
      <button class="bpri" style="width:100%;justify-content:center;margin-top:4px" onclick="toast('Redirecting to upgrade…')">Upgrade Plan</button>
      <div style="height:12px"></div>
      <div class="sl">Billing History</div>
      <div class="sr"><span class="srlab">Feb 2026</span><span class="srval">$549.00</span></div>
      <div class="sr"><span class="srlab">Jan 2026</span><span class="srval">$562.00</span></div>
      <div class="sr"><span class="srlab">Dec 2025</span><span class="srval">$603.50</span></div>
    </div>
  </div>
</x-client.portal-shell>
@endsection
