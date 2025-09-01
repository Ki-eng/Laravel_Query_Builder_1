<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <title>Add User Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-4"></div>
            <h1>Update User</h1>
            <form action="{{ route('update.user', $data->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label" >Name</label>
                    <input type="text" value = "{{ $data->name }}" class="form-control" name="username">
                </div>
                <div class="mb-3">
                    <label class="form-label" >Email</label>
                    <input type="text"  value = "{{ $data->email }}" class="form-control" name="useremail">
                </div>
                <div class="mb-3">
                    <label class="form-label" >City</label>
                    <input type="text" value = "{{ $data->city }}" class="form-control" name="usercity">
                </div>
                <div class="mb-3">
                    <label class="form-label" >Age</label>
                    <input type="text" value = "{{ $data->age }}" class="form-control" name="userage">
                </div>
               
                <button type="submit" class="btn-btn-primary">Update</button>
            </form>
        </div>
    </div>
</body>
</html>