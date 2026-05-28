<?php
$request = app('request');

if (!function_exists('formatSegment')) {
    function formatSegment($seg) {
        return ucwords(str_replace('_', ' ', $seg));
    }
}

$seg1 = $request->segment(1);
$seg2 = $request->segment(2);
$seg3 = $request->segment(3);
?>

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">{{ $title ?? 'Dashboard' }}</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">

                    <li class="breadcrumb-item">
                        <a href="{{ url('/dashboard') }}">
                            <i class="fas fa-home"></i> Home
                        </a>
                    </li>

                    @if($seg1)
                    <li class="breadcrumb-item {{ !$seg2 && !$seg3 ? 'active' : '' }}">
                        @if(!$seg2 && !$seg3)
                            {{ formatSegment($seg1) }}
                        @else
                            <a href="{{ url($seg1) }}">{{ formatSegment($seg1) }}</a>
                        @endif
                    </li>
                    @endif

                    @if($seg2)
                    <li class="breadcrumb-item {{ !$seg3 ? 'active' : '' }}">
                        @if(!$seg3)
                            {{ formatSegment($seg2) }}
                        @else
                            <a href="{{ url($seg1.'/'.$seg2) }}">{{ formatSegment($seg2) }}</a>
                        @endif
                    </li>
                    @endif

                    @if($seg3)
                    <li class="breadcrumb-item active">
                        {{ formatSegment($seg3) }}
                    </li>
                    @endif

                </ol>
            </div>
        </div>
    </div>
</div>
