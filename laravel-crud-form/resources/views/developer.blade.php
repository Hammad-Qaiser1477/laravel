<h1>Developer Details</h1>
<hr>
@foreach ($data as $id => $users)
<h2>Name : {{$users->name}}</h2>
<h2>Email : {{$users->email}}</h2>
<h2>Age : {{$users->age}}</h2>
<h2>City : {{$users->city}}</h2>

@endforeach
