@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Mentorvale offers educator admissions, credential & degree programs, student teaching practicum, state licensure desk, campus housing & registrar, continuing teacher education pathways across Minneapolis, St. Paul, Bloomington, Edina & Twin Cities.</p>
        <div class="grid-3">
            @foreach([
                ['educator-admissions','Educator Admissions','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['credential-degree-programs','Credential & Degree Programs','https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1600&q=80'],
                ['student-teaching-practicum','Student Teaching Practicum','https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80'],
                ['state-licensure-desk','State Licensure Desk','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['campus-housing-registrar','Campus Housing & Registrar','https://images.unsplash.com/photo-1588196749392-9758473b7b0b?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-teacher-ed','Continuing Teacher Education','https://images.unsplash.com/photo-1503676260728-1c00da237a0e?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
