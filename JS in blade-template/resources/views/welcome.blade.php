@extends('practice')
{{--section me hamare yield ka name ayega jo hamne practice.blade.php me bnai he article k andar--}}
@section('Content')
<h1 style="text-align:center">Home Page</h1>
<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nemo, molestias! Ut praesentium possimus distinctio quidem saepe error nihil labore enim sunt, officia tempora earum aspernatur dignissimos temporibus, eaque excepturi quibusdam dolores! Temporibus veritatis ad perspiciatis voluptas inventore fugit dicta hic repudiandae quam asperiores quia repellendus officia, est cum necessitatibus, iusto minima iure similique nam alias aliquid. Inventore odit obcaecati ab, nobis perferendis placeat beatae impedit nesciunt minus incidunt illum quibusdam expedita eaque ducimus possimus. Quia nesciunt est ipsum ea. Quo, alias possimus? Repellat aspernatur fugiat, sequi explicabo repudiandae vel odit quam cumque non soluta ex dolores similique neque nam dolor assumenda adipisci ea distinctio nulla aliquid reprehenderit beatae blanditiis saepe eius? Odit sequi reiciendis deserunt numquam ducimus, praesentium id qui ea temporibus sit quos consectetur vitae placeat optio totam facere repellendus illo. Vero quos voluptatibus ullam consequuntur esse, exercitationem nihil quibusdam excepturi non rerum, omnis commodi eius distinctio fuga ipsa nobis similique natus a repellendus iure dignissimos! Aliquam quae eum pariatur quo id nisi, similique voluptates? Aperiam molestias cum atque id fugit expedita at, in laboriosam rem, recusandae et vero omnis doloremque itaque quisquam! Vero molestias laboriosam, minus dolores aut nulla voluptas hic illum laborum quidem reprehenderit omnis repudiandae voluptate!</p>
@endsection
@push('scripts')
<script src="app1.js"></script>
<script src="app2.js"></script>
<script src="app3.js"></script>
<script src="app4.js"></script>

@endpush


{{--@prepend matlab he jese hamane prepend me style likha ye style mera 1 stack he jo mene practice file me bnaya he isko likhne ka maqsad ye he k ham laravel ko bta rhe he k is se phly ye kaam kardo yhi same work ham javascript k liye bh use karsakte hen --}}

@prepend('style')
<style>
    header{
        background-color: tan;
    }
</style>

@endprepend
