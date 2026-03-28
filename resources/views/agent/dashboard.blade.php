@extends('commanLayout.masterLayout')

@section('pageTitle', 'Agent Dashboard — Birdlin')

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
<x-agent.portal-shell active-page="dashboard" page-title="Overview">
  @include('agent.partials.overview')
</x-agent.portal-shell>
@endsection
