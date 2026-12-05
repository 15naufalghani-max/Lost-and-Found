@extends('layouts.app')

@section('content')
    @include('partials.search-admin')
    <div class="site-container" style="padding-block: 40px;">
        @include('partials.search-seeker')
    </div>
@endsection