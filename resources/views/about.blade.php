@extends('layouts.app')

@section('title','About')

@section('content')


<div class="card p-5 bg-white text-dark mx-auto mb-5" style="max-width: 90%;">
    <div class="row align-items-center">


        <div class="col-md-5 mb-3 mb-md-0">
            <img src="/images/clear.png"
                alt="Theatre Stage"
                class="img-fluid rounded shadow">
        </div>

        
        <div class="col-md-7">
            <h3 class="mb-4 text-dark">About StageCraft</h3>

            <p class="text-secondary">
                StageCraft is a comprehensive theater management system designed to streamline every aspect of
                live performance production. Built for theaters of all sizes—from community playhouses to professional
                performing arts venues—StageCraft brings together scheduling, ticketing, production planning, staff
                coordination, and resource management in one intuitive platform.
            </p>

            <p class="text-secondary">
                With tools that support directors, stage managers, crew members, and administrative teams,
                StageCraft simplifies complex workflows, reduces communication gaps, and enhances collaboration
                across departments. From the rehearsal room to opening night, StageCraft ensures that creative
                teams can focus on what matters most: delivering seamless, engaging performances for their audiences.
            </p>

            <p class="text-secondary mb-0">
                Smart, flexible, and built with the unique rhythms of live theater in mind,
                StageCraft empowers performing arts organizations to operate more efficiently,
                plan with confidence, and bring every production to life with clarity and precision.
            </p>
        </div>
    </div>
</div>

@endsection
