@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card w-100">
            <div class="card-body">
                <h5 class="card-title fw-semibold">Sales Overview</h5>
                <div id="chart"></div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title fw-semibold">Yearly Breakup</h5>
                <div id="breakup"></div>
            </div>
        </div>
    </div>
</div>
@endsection
