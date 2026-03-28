@extends('commanLayout.masterLayout')

@section('pageTitle', 'Agent Settings — Birdlin')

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
<x-agent.portal-shell active-page="settings" page-title="Settings">
  <div class="stabs">
    <button class="stab on" onclick="stab(this,'st-profile')">Profile</button>
    <button class="stab" onclick="stab(this,'st-notif')">Notifications</button>
    <button class="stab" onclick="stab(this,'st-shift')">Shift Prefs</button>
  </div>
  <div class="sgrid">
    <div class="stsec on" id="st-profile">
      <div class="sc"><div class="sc-title">Profile Settings</div>
        <div class="fgrp"><label>Full Name</label><input class="inp" value="Maria Rodriguez"/></div>
        <div class="fgrp"><label>Email</label><input class="inp" value="maria@birdlin.io"/></div>
        <div class="fgrp"><label>Extension</label><input class="inp" value="Ext. 104"/></div>
        <button class="bpri" onclick="toast('Profile saved')">Save Changes</button>
      </div>
    </div>
    <div class="stsec on" id="st-notif">
      <div class="sc"><div class="sc-title">Notifications</div>
        <div class="tog-row"><span class="tog-label">Incoming call sound</span><label class="tog"><input type="checkbox" checked/><span class="tog-sl"></span></label></div>
        <div class="tog-row"><span class="tog-label">Desktop notifications</span><label class="tog"><input type="checkbox" checked/><span class="tog-sl"></span></label></div>
        <div class="tog-row"><span class="tog-label">Missed call alerts</span><label class="tog"><input type="checkbox" checked/><span class="tog-sl"></span></label></div>
        <div class="tog-row"><span class="tog-label">Email digest</span><label class="tog"><input type="checkbox"/><span class="tog-sl"></span></label></div>
      </div>
    </div>
    <div class="stsec on" id="st-shift">
      <div class="sc"><div class="sc-title">Shift Preferences</div>
        <div class="fgrp"><label>Shift Start</label><input class="inp" type="time" value="06:00"/></div>
        <div class="fgrp"><label>Shift End</label><input class="inp" type="time" value="14:00"/></div>
        <div class="tog-row"><span class="tog-label">Auto go Offline at shift end</span><label class="tog"><input type="checkbox" checked/><span class="tog-sl"></span></label></div>
        <button class="bpri" style="margin-top:12px" onclick="toast('Shift saved')">Save Shift</button>
      </div>
    </div>
  </div>
</x-agent.portal-shell>
@endsection
