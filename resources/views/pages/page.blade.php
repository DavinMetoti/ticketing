@extends('layout.app')

@section('content')
@include('layout.partials.navbar')
<div class="content">
    @yield('page-content')
</div>

@stack('styles')

<script src="{{ asset('js/modules/LetterAvatar.js') }}"></script>
@stack('scripts')
@endsection
