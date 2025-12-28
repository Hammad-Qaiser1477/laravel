<h1>Welcome User</h1>

@if (isset($id))
    <h2>Hello {{ $id }}</h2>
@else
    <h2>User ID not found.</h2>
@endif

