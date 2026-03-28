@extends('commanLayout.masterLayout')

@section('pageTitle', 'Client Dashboard — Birdlin')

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
<x-client.portal-shell active-page="dashboard" page-title="Dashboard">
  @include('client.partials.overview')
</x-client.portal-shell>
@endsection
