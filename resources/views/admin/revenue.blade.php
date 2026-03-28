@extends('commanLayout.masterLayout')

@section('pageTitle', 'Admin Revenue — Birdlin')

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
<x-admin.portal-shell active-page="revenue" page-title="Billing &amp; Revenue">
  <div class="g2">
    <div class="card">
      <div class="ch"><span class="ct">Invoice History</span><button class="bout" style="font-size:12px;padding:5px 12px" onclick="toast('Downloading…')">Export CSV</button></div>
      <table class="dt">
        <thead><tr><th>Invoice</th><th>Period</th><th>Clients</th><th>Amount</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
          <tr><td style="font-family:var(--mono);font-size:12px">#INV-2026-03</td><td style="font-size:12px;color:var(--g500)">March 2026</td><td style="font-size:12px">8</td><td style="font-family:var(--mono);font-weight:700">$3,891</td><td><span class="pill pa">Pending</span></td><td><button class="bout" style="font-size:11px;padding:4px 10px" onclick="toast('Opening invoice…')">View</button></td></tr>
          <tr><td style="font-family:var(--mono);font-size:12px">#INV-2026-02</td><td style="font-size:12px;color:var(--g500)">February 2026</td><td style="font-size:12px">6</td><td style="font-family:var(--mono);font-weight:700">$3,293</td><td><span class="pill pg">Paid</span></td><td><button class="bout" style="font-size:11px;padding:4px 10px" onclick="toast('Opening invoice…')">View</button></td></tr>
          <tr><td style="font-family:var(--mono);font-size:12px">#INV-2026-01</td><td style="font-size:12px;color:var(--g500)">January 2026</td><td style="font-size:12px">5</td><td style="font-family:var(--mono);font-weight:700">$2,047</td><td><span class="pill pg">Paid</span></td><td><button class="bout" style="font-size:11px;padding:4px 10px" onclick="toast('Opening invoice…')">View</button></td></tr>
        </tbody>
      </table>
    </div>
    <div class="card cb">
      <div style="font-size:12px;font-weight:700;color:var(--g500);margin-bottom:10px;text-transform:uppercase;letter-spacing:.6px">March 2026 Breakdown</div>
      <div class="bp" style="padding:14px;margin-bottom:12px"><div class="bpn">Total MRR</div><div class="bpp">$3,891</div><div style="margin-top:6px;font-size:11px;opacity:.7">+18% month-over-month</div></div>
      <div class="sr"><span class="srlab">Starter plans (4 × $299)</span><span class="srval">$1,196</span></div>
      <div class="sr"><span class="srlab">Growth plans (2 × $549)</span><span class="srval">$1,098</span></div>
      <div class="sr"><span class="srlab">Overage charges</span><span class="srval">$247</span></div>
      <div class="sr"><span class="srlab">Setup fees (1 new client)</span><span class="srval">$350</span></div>
      <div class="sr"><span class="srlab">Stripe processing (2.9%)</span><span class="srval" style="color:var(--red)">-$113</span></div>
      <div class="sr" style="border-top:2px solid var(--g200);padding-top:10px;margin-top:4px"><span class="srlab" style="font-weight:700;color:var(--g800)">Net Revenue</span><span class="srval" style="color:var(--ind)">$3,778</span></div>
    </div>
  </div>
</x-admin.portal-shell>
@endsection
