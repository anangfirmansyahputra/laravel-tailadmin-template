@extends('layouts.app')

@section('content')
  <!-- Breadcrumb Start -->
  <div x-data="{ pageName: `Calendar`}">
    @include('partials.breadcrumb')
  </div>
  <!-- Breadcrumb End -->

  <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
    <div id="calendar" class="min-h-screen"></div>
  </div>

  <!-- BEGIN MODAL -->
  @include('partials.calendar-event-modal')
  <!-- END MODAL -->
@endsection