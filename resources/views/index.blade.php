<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Dashboard</title>
    <style>
        body{
            padding:10px;
            
        }
    </style>
    
</head>
<body>
    
   
    <h1>Users</h1>
    <ul class="nav nav-underline m-2 ">
        <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="#">Create User</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="/">About Us</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">All The Major</a>
        </li>
    </ul>
    
    <!-- Button trigger modal -->
    <div class="d-flex flex-row justify-content-end align-items-end">
        <button type="button" class="btn btn-success " data-bs-toggle="modal" data-bs-target="#create-user-dialog">
        + New
        </button>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="create-user-dialog" tabindex="-1" role="dialog" aria-labelledby="user-dialog-title" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="user-dialog-title">Create New User</h5>
            <!-- <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span> -->
            </button>
        </div>
        <div class="modal-body">
            <label for="user-name" >Name: </label>
            <input id="user-name" placeholder="Enter user name" />
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary">Save changes</button>
        </div>
        </div>
    </div>
    </div>

    <table class="table col-lg-12 col-8">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Gender</th>
                <th>Major</th>
                <th class=" col-none">Date of Birth</th>
                <th>Enroll Date</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{$post=>id}</td>
                <td>John Doe</td>
                <td>Male</td>
                <td>CS</td>
            </tr>
        </tbody>
    </table>

    <a href="/home">Go to home page</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>