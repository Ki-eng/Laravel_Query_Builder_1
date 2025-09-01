<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>All Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <style>
        nav .w-5{
            display: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-7"></div>
            <h2>All users list</h2>
            <a href="/newuser" class="btn btn-success mb-3 btn-sm" style="font-size: 12px; padding: 2px 8px;">Add new</a>

            <table class="table table-borderd table-striped">
            <tr><th>Id</th><th>Name</th><th>Email</th><th>City</th><th>Age</th><th>Show</th><th>Delete</th><th>Update</th></tr>
                @foreach ($data as $id => $user)
               <tr> <td>{{$user->id}}</td>
                <td>{{$user->name}}</td>
                <td>{{$user->email}}</td>
                <td>{{$user->age}}</td>
                <td>{{$user->city}}</td>
                <td><a href="{{route('view.user',$user->id)}}" class="btn btn-primary btn-sm">
                    Show</a></td>
                <td><a href="{{route('delete.user',$user->id)}}" class="btn btn-primary btn-sm">
                    Delete</a></td>
                    <td><a href="{{ route('update.page', $user->id)}}" class="btn btn-warning btn-sm">
                        Update</a></td>
                </tr>
            @endforeach
            </table>
            <div class="mt-5">
                {{-- {{$data->links('pagination::bootstrap-5')}} --}}
                {{$data->links()}}
            </div>
            {{-- <div>
                Total Records : {{ $data->total() }} <br>
                Current Page : {{ $data->currentPage() }}
            </div> --}}
           
        </div>
    </div>
</body>
</html>

