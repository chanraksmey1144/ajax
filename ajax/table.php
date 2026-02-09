<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container mt-4 p-4 shadow rounded-4">
        <h1 class="text-center  ">Information Students</h1>
        <!-- Button trigger modal -->
            <button id="add" type="button" class="btn btn-primary float-end mb-4" data-bs-toggle="modal" data-bs-target="#exampleModal">
              + Add Students
            </button>
        <table class="table table-hover">
            <thead class="table-dark">
                 <tr>
                     <th>ID</th>
                     <th>Name</th>
                     <th>Gender</th>
                     <th>Profile</th>
                     <th>Action</th>
                 </tr>
            </thead>
            <tbody>
                <?php  
                     require 'connection.php';
                     $select = "SELECT * FROM tr_student";
                     $result = mysqli_query($conn, $select);
                     while($row = mysqli_fetch_assoc($result)){
                        echo '
                            <tr>
                                <td>'.$row['id'].'</td>
                                <td>'.$row['name'].'</td>
                                <td>'.$row['gender'].'</td>
                                <td><img src="'.$row['profile'].'" alt="" width="50" class="rounded-circle d-flex mx-auto"></td>
                                <td>
                                    <button  id="edit" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#exampleModal">Edit</button>
                                    <button class="btn btn-outline-danger delete" id="delete">Delete</button>
                                </td>
                            </tr>
                       ';
                     }
                ?>
            </tbody>
    
            <!-- Modal -->
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Student</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    <form id="form" action="" method="post" enctype="multipart/form-data">
                        <input type="text" name="id" id="id" >
                        <div class="mb-3">
                            <label for="name"  class="form-label">Name</label>
                            <input type="text" class="form-control" name="name" id="name" placeholder="Enter Name">
                        </div>
                        <label for="gender"  class="form-label">Gender</label>
                         <select name="gender" id="gender" class="form-select" >
                             <option value="" disabled selected>---Seletion---</option>
                             <option value="Male">Male</option>
                             <option value="Female">Female</option>
                             <option value="other">Other</option>
                         </select>
                        <div class="mb-3">
                            <label for="profile" class="form-label">Profile</label>
                            <img src="" alt="" class="rounded-circle d-flex mx-auto" width="100px" height="100px" id="previewImg">
                            <input type="file" name="profile" class="form-control" id="profile" >
                        </div>
                    </div>
                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" >Close</button>
                        <button type="button" name="btnsubmit" id="save"   class="btn btn-primary"  data-bs-toggle="modal" >Save</button>
                        <button type="button" name="btnupdate" id="update"  class="btn btn-primary"  data-bs-toggle="modal" >Update</button>
                    </div>
                </form>
                </div>
              </div>
            </div>
        </table>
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
    $(document).ready(function(){
        $('#save').click(function(){
            const name = $('#name').val();
            const gender = $('#gender').val();
            const profile = $('#profile')[0].files[0];
            const imgurl = URL.createObjectURL(profile);   
            const formdata = new FormData();
            formdata.append('name',name);
            formdata.append('gender',gender);
            formdata.append('profile',profile);
            $.ajax({
                url: 'insert.php',
                method: 'POST',
                data:formdata,
                contentType:false,
                processData:false,
                success:function(response){
                   // alert(response);
                   $('tbody').append(`        
                            <tr>
                                <td>${response}</td>
                                <td>${name}</td>
                                <td>${gender}</td>
                                <td><img src="${imgurl}" alt="" width="50" class="rounded-circle d-flex mx-auto"></td>
                                <td>
                                    <button  class="btn btn-outline-warning" >Edit</button>
                                    <button class="btn btn-outline-danger">Delete</button>
                                </td>
                            </tr>
                    `);

                    $('#form').trigger('reset');
                }

            })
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
                                const imgurl = URL.createObjectURL(profile)
                                row.find('td:eq(3) img').attr('src',imgurl)
                            }
                        }
                    }
                })
            })    
        })
        $(document).on('click','#delete',function(){
            if(!confirm("Are you sure to delete this record?"))return;
            const row = $(this).closest('tr');
            const id = row.find('td:first').text().trim();
            $.ajax({
                url: 'delete.php',
                method: 'POST',
                data: {
                    id
                },
                success:function(response){
                    row.remove();
                }
            })
        })
    })
</script>