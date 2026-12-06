@extends('layouts.app')

@section('content')
   
<div class="site-container" style="padding-block: 40px;">
        {{-- 1. Komponen Search Bar --}}
        <div style="margin-bottom: 24px;">
            <x-search-bar :action="url('/testsearch')" />
        </div>

        {{-- 2. Komponen Tab, Filter, Sort, & Modal --}}
        <x-catalog-filter :action="url('/testsearch')" />
     </div>
@endsection
