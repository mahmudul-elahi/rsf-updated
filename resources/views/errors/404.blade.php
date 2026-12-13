@extends('frontend.master')

@section('title', 'העמוד לא נמצא')

@section('robots', 'noindex, follow')

@section('hideEventContact', 'true')

@section('content')
    <section class="product-details-page text-center">
        <div class="container">
            <h1>העמוד לא נמצא</h1>
            <p class="my-4">ייתכן שהקישור שגוי או שהעמוד הוסר מהאתר.</p>
            <a class="button button-primary" href="{{ route('home') }}" wire:navigate>חזרה לדף הבית</a>
        </div>
    </section>
@endsection
