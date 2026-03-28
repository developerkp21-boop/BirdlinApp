@extends('commanLayout.masterLayout')

@section('pageTitle', 'Admin Reports — Birdlin')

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
<x-admin.portal-shell active-page="reports" page-title="Reports">
  <div class="grid-2">
    <div class="card cb"><div class="ch"><span class="ct">Monthly Summary Report</span></div><div class="cb"><p style="font-size:13px;color:var(--g600);line-height:1.7">Generate a full platform report for March 2026 including calls, bookings, revenue, agent performance, and client usage.</p><br/><button class="bpri" onclick="toast('Generating PDF report…')">Generate PDF Report</button></div></div>
    <div class="card cb"><div class="ch"><span class="ct">Client Usage Report</span></div><div class="cb"><p style="font-size:13px;color:var(--g600);line-height:1.7">Per-client breakdown of calls, bookings, overages, and billing for the current cycle.</p><br/><button class="bpri" onclick="toast('Generating usage report…')">Export Client Report</button></div></div>
  </div>
</x-admin.portal-shell>
@endsection
