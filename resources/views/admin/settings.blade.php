@extends('commanLayout.masterLayout')

@section('pageTitle', 'Admin Settings — Birdlin')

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
<x-admin.portal-shell active-page="settings" page-title="Settings">
  <div style="max-width:600px">
    <div class="card cb" style="margin-bottom:14px">
      <div style="font-size:13px;font-weight:700;color:var(--g800);margin-bottom:14px">Platform Settings</div>
      <div class="fgrp"><label class="flbl">Platform Name</label><input class="inp" value="Birdlin"/></div>
      <div class="fgrp"><label class="flbl">Support Email</label><input class="inp" type="email" value="support@birdlin.io"/></div>
      <div class="fgrp"><label class="flbl">Default Plan</label><select class="inp"><option>Starter — $299/mo</option><option>Growth — $549/mo</option></select></div>
      <button class="bpri" onclick="toast('Settings saved ✓')">Save Changes</button>
    </div>
  </div>
</x-admin.portal-shell>
@endsection
