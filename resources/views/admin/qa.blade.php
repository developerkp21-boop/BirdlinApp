@extends('commanLayout.masterLayout')

@section('pageTitle', 'Admin QA — Birdlin')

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
<x-admin.portal-shell active-page="qa" page-title="QA &amp; Scoring">
  <div class="card">
    <div class="ch"><span class="ct">QA Reviews Needed</span></div>
    <table class="dt">
      <thead><tr><th>Call</th><th>Agent</th><th>Client</th><th>Duration</th><th>Issue Flag</th><th>Action</th></tr></thead>
      <tbody>
        <tr><td style="font-family:var(--mono);font-size:12px">Mar 25 · 09:14 AM</td><td><div class="cr"><div class="av avc" style="background:linear-gradient(135deg,#16A34A,#0891B2);color:#fff;width:24px;height:24px;font-size:9px">RA</div><span>Rica A.</span></div></td><td>Clean &amp; Shine</td><td style="font-family:var(--mono);font-size:12px">5:18</td><td><span class="pill pa">Long handle time</span></td><td><button class="bout" style="font-size:11px;padding:4px 10px" onclick="toast('Opening call recording…')">Review</button></td></tr>
        <tr><td style="font-family:var(--mono);font-size:12px">Mar 24 · 14:52 PM</td><td><div class="cr"><div class="av avc" style="background:linear-gradient(135deg,#16A34A,#0891B2);color:#fff;width:24px;height:24px;font-size:9px">RA</div><span>Rica A.</span></div></td><td>Capitol Roofing</td><td style="font-family:var(--mono);font-size:12px">4:45</td><td><span class="pill pr">No booking captured</span></td><td><button class="bout" style="font-size:11px;padding:4px 10px" onclick="toast('Opening call recording…')">Review</button></td></tr>
      </tbody>
    </table>
  </div>
</x-admin.portal-shell>
@endsection
