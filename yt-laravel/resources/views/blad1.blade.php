@include("header",['name' => 'Blade Template 2'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    {{--JavaScript Method--}}
    {!!"<script> alert('This is our first blade template practice page')</script>"!!}
    {{--HTML Method--}}
    {!!"<h1>This is our first blade template practice page</h1>"!!}
    <br><br><br>
    {{"<h1>This is our first blade template practice page</h1>"}}
    <br><br><br>
    {{"This is our first blade template practice page"}}
    <br><br><br>

{{--comment statement--}}

@php
    $user = "Hammad Qaiser";
@endphp

{{$user}}
<br><br><br>

@php
    $fruit = ["Apple","Mango","Banana","Pineapple","Cherry"];
@endphp

@foreach ($fruit as $fruits )
<li>{{ $loop->index }}-{{$fruits}}</li>
{{--you also use these buit-in methods count, iteration, first, last--}}
@endforeach
<br><br><br>

{{--***********************************************--}}


@foreach ($fruit as $fruits )

@if ($loop->first)
<li style="color: red">{{ $loop->index }}-{{$fruits}}</li>

@else
<li>{{ $loop->index }}-{{$fruits}}</li>

@endif
@endforeach
<br><br><br>

{{--you also use these buit-in methods even and odd--}}
{{--***********************************************--}}



@foreach ($fruit as $fruits )

@if ($loop->first)
<li style="color: red">{{ $loop->index }}-{{$fruits}}</li>

@elseif ($loop->last)
<li style="color: green">{{ $loop->index }}-{{$fruits}}</li>

@else
<li>{{ $loop->index }}-{{$fruits}}</li>

@endif
@endforeach
<br><br><br>

{{--***********************************************--}}

@{{$fruits}}
</body>
</html>