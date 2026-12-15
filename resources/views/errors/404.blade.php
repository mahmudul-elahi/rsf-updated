@component('layouts::app', ['title' => 'העמוד לא נמצא', 'robots' => 'noindex, follow', 'eventContact' => false])
    <section class="product-details-page text-center">
        <div class="container">
            <h1>העמוד לא נמצא</h1>
            <p class="my-7">ייתכן שהקישור שגוי או שהעמוד הוסר מהאתר.</p>
            <a class="button button-primary" href="{{ route('home') }}" wire:navigate>חזרה לדף הבית</a>
        </div>
    </section>
@endcomponent
