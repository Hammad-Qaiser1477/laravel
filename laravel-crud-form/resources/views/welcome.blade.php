{{-- (1) --}}

     {{-- sab se phly apka 1 table bna hu hona chaiye for example developers name ka 1 table he us k baad ap 1 model create karen is command se  --}}

{{-- ye command table bnane ki he --}}
{{-- php artisan make:migration create_developers_table --}}

{{-- ye command model bnane ki he --}}
{{-- php artisan make:model developer --}}

{{-- ************************************************* --}}

{{-- (2) --}}

{{-- us k baad seeder ki bh 1 file bnao yaad rahe file ka name matter krta he jo name hamare table ka hoga usi name ka model hoga or seeeder bh usi name ka hoga for example DeveloperSeeder  or ye file apko database me model name  k folder mr milegi  --}}

{{-- ye command seeder bnane ki he --}}
{{-- php artisan make:seeder DeveloperSeeder --}}


{{-- ************************************************* --}}

{{-- (3) --}}

{{-- jab apki DeveloperSeeder wali file ban jaye to sab se phle us me ye line include karwao  use App\Models\developer  --}}

{{-- (4) --}}

{{-- baki steps DeveloperSeeder wali file me milengy --}}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>All Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>

.custom-table {
    width: 80%; /* Set width to 80% */
    transition: all 0.3s ease; /* Animation for hover effect */
}

.custom-table tbody tr:hover {
    background-color: #f2f2f2; /* Light grey background on hover */
    transform: scale(1.01); /* Slight zoom effect */
}

/* Media query for responsiveness */
@media (max-width: 768px) {
    .custom-table {
        width: 100%; /* Full width on smaller screens */
    }
}

    </style>

</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center"> <!-- Added justify-content-center -->
            <div class="col-md-8"> <!-- Changed from col-12 to col-md-8 for better alignment -->
                <h1 class="text-center">All Users List</h1>
                <a href="/newusers" class="btn btn-success btn-sm mb-3">Add New</a>

                <div class="table-responsive"> <!-- Bootstrap's responsive table wrapper -->

                    <table class="table table-bordered table-striped custom-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Age</th>
                                <th>City</th>
                                <th>Action</th>
                                <th>Remove</th>
                                <th>Edit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $users)
                            <tr>
                                <td>{{$users->name}}</td>
                                <td>{{$users->email}}</td>
                                <td>{{$users->age}}</td>
                                <td>{{$users->city}}</td>
                                <td>
                                    <a href="{{route('view.users',$users->id)}}" class="btn btn-primary btn-sm">View</a>
                                </td>

                                <td>
                                    <a href="{{route('delete.users',$users->id)}}" class="btn btn-danger btn-sm">Delete</a>
                                </td>
                                <td>
                                    <a href="{{route('update.page',$users->id)}}" class="btn btn-warning btn-sm">Update</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
