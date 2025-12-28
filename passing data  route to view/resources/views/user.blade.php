<h1>User Page</h1>
<br>
<br>
<br>
Name : {{$user}}

@foreach ( $users as $id => $v )
<h3>{{$value['name']}} | {{$value['phone']}} | {{$value['city']}}</h3>

@endforeach
