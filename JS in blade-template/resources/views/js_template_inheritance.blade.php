@extends('practice')
{{--section me hamare yield ka name ayega jo hamne practice.blade.php me bnai he article k andar--}}
@section('Content')

@php
    $user = "HAMMAD QAISER";
    $fruit = ["Apple","Mango","Orange","Guava","Grapes"];
@endphp
<script>
    let name = @json($user);

    // you can also use this method
    // let fruits = @json($fruit);

    let fruits = {{Js::from($fruit)}}

    document.write("<h1>User: " + name + "</h1>");
    fruits.forEach(function (phal) {
    document.write("<li>" + phal + "</li>");
});
</script>

@endsection
