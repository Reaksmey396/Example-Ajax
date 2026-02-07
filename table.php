<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>

<body>
    <div class="container mt-4 p-4 shadow rounded-3">

        <!-- Button trigger modal -->
        <button type="button" id="add" class="btn btn-outline-dark float-end mb-3" data-bs-toggle="modal"
            data-bs-target="#userFormModal">
            + Add Student
        </button>

        <table class="table table-hover text-center">
            <thead>
                <tr class="fw-bold">
                    <td>ID</td>
                    <td>Name</td>
                    <td>Gender</td>
                    <td>Profile</td>
                    <td>Action</td>
                </tr>
            </thead>
            <tbody>
                <?php
                include 'connection.php';
                $select = "SELECT * FROM table_student";
                $counter = 1;                               // start numbering from 1
                $ex = mysqli_query($conn, $select);         // = $conn->query($select)
                while ($row = mysqli_fetch_assoc($ex)) {
                    echo '
                        <tr>
                            
                            <td>' . $row['id'] . '</td>
                            <td>' . $row['name'] . '</td>
                            <td>' . $row['gender'] . '</td>
                            <td>
                                <img src="' . $row['profile']  . '" width="40px"
                                    height="40px" class="rounded-circle" alt="">
                            </td>
                            <td>
                                <button class="btn btn-outline-danger" id="delete">Delete</button>
                                <button id="edit" data-bs-toggle="modal" data-bs-target="#userFormModal" class="btn btn-outline-warning">Edit</button>
                            </td>
                        </tr>
                    ';
                    $counter++;   // increase counter
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Modal (MUST be outside table) -->
    <div class="modal fade" id="userFormModal" tabindex="-1" aria-labelledby="userFormModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 380px;">
            <div class="modal-content">

                <!-- Header -->
                <div class="modal-header py-2">
                    <h6 class="modal-title fw-semibold" id="userFormModalLabel">User Form</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Body -->
                <div class="modal-body">
                    <form action="insert.php" id="form" method="POST" enctype="multipart/form-data">

                        <!-- Name -->
                        <input type="hidden" name="id" id="id">
                        <div class="mb-2">
                            <label class="form-label mb-1" style="font-size: 13px;">Name</label>
                            <input type="text" id="name" name="name" class="form-control form-control-sm"
                                placeholder="Enter name" required>
                        </div>

                        <!-- Gender -->
                        <div class="mb-2">
                            <label class="form-label mb-1" style="font-size: 13px;">Gender</label>
                            <select name="gender" id="gender" class="form-select form-select-sm" required>
                                <option value="" selected disabled>-- Select Gender --</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <!-- Profile -->
                        <div class="mb-2">
                            <label class="form-label mb-1" style="font-size: 13px;">Profile</label>
                            <input type="file" id="profile" name="profile" class="form-control form-control-sm" required>
                        </div>

                        <!-- Footer buttons -->
                        <div class="d-flex justify-content-end gap-2 mt-3">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                                Close
                            </button>
                            <button id="save" type="button" name="save" data-bs-dismiss="modal" class="btn btn-success btn-sm">
                                Save
                            </button>
                            <button type="button" id="update" data-bs-dismiss="modal" class="btn btn-success">
                                Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
<script>
    $(document).ready(function(){
        $('#add').click(function(){
            $('#save').show()
            $('#update').hide()
            $('.modal-title').text('Add Student')
            $('#form')[0].reset()
        })
        $('#save').click(function(){
            const name=$('#name').val()
            const gender=$('#gender').val()
            const profile=$('#profile')[0].files[0]
            const imgurl=URL.createObjectURL(profile)
            const formdata=new FormData()
            formdata.append('name',name)
            formdata.append('gender',gender)
            formdata.append('profile',profile)
            $.ajax({
                url:'insert.php',
                method:'POST',
                data:formdata,
                contentType:false,
                processData:false,
                success:function(response){
                    $('tbody').append(`
                        <tr>
                            <td>${response}</td>
                            <td>${name}</td>
                            <td>${gender}</td>
                            <td>
                                <img src="${imgurl}" width="40px"
                                    height="40px" class="rounded-circle" alt="">
                            </td>
                            <td>
                                <button class="btn btn-outline-danger">Delete</button>
                                <button class="btn btn-outline-warning">Edit</button>
                            </td>
                        </tr>
                    `)
                    $('#form').trigger('reset')
                }
            })
            
        })
        $(document).on('click','#edit',function(){
            $('#save').hide()
            $('#update').show()
            $('.modal-title').text('Update Student')
            const row=$(this).closest('tr')
            const id=row.find('td:eq(0)').text().trim()
            const name=row.find('td:eq(1)').text().trim()
            const gender=row.find('td:eq(2)').text().trim()
            
            $('#id').val(id)
            $('#name').val(name)
            $('#gender').val(gender)
            
            $('#update').click(function(){
                const id=$('#id').val()
                const name=$('#name').val()
                const gender=$('#gender').val()
                const profile=$('#profile')[0].files[0]
                
                const formdata=new FormData()
                formdata.append('id',id)
                formdata.append('name',name)
                formdata.append('gender',gender)
                formdata.append('profile',profile)
                $.ajax({
                    url:'update.php',
                    method:'POST',
                    data:formdata,
                    contentType:false,
                    processData:false,
                    success:function(res){
                        if(row.find('td:eq(0)').text().trim()==id){
                            row.find('td:eq(1)').text(name)
                            row.find('td:eq(2)').text(gender)
                            if(profile){
                                const imgurl=URL.createObjectURL(profile)
                                row.find('td:eq(3) img').attr('src',imgurl)
                            }
                        }
                    }
                })
            })
        })
        $(document).on('click','#delete',function(){
            if(!confirm("Are you sure?"))return
            const row=$(this).closest('tr');
            const id=row.find('td:first').text().trim()
            let formdata=new FormData()
            formdata.append('id',id)
            $.ajax({
                url:'delete.php',
                method:'POST',
                data:{
                    id
                },
                success:function(){
                    row.remove()
                }
            })
        })
    })
</script>




<!-- <tr>
    <td>222</td>
    <td>sssss</td>
    <td>Male</td>
    <td>
        <img src="https://i.pinimg.com/736x/0e/b4/f1/0eb4f1edd8918ac1d841c753bcb5db8b.jpg"
            width="40" height="40" class="rounded-circle" alt="">
    </td>
    <td>
        <button class="btn btn-outline-danger btn-sm">Delete</button>
        <button class="btn btn-outline-warning btn-sm">Edit</button>
    </td>
</tr> -->