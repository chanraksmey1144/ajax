<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
      <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div  class="container mt-4 p-4 shadow rounded-4">
        <h2 class="text-center mb-4">Product List</h2>
        <!-- Button trigger modal -->
        <button id="add" type="button" class="btn btn-outline-dark float-end mb-3" data-bs-toggle="modal" data-bs-target="#exampleModel">+Add Product</button>
        <table class="table table-hover text-center">
            <thead class="table-dark ">
                <tr>
                    <th >ID</th>
                    <th >Name</th>
                    <th >QTY</th>
                    <th >Total</th>
                    <th >Discount</th>
                    <th >Payment</th>
                    <th >Image</th>
                    <th >Actions</th>
                </tr>
            </thead>
            <tbody class="table-primary">
                <?php require 'connention.php';
                $select = "SELECT * FROM tr_product";
                $result = $conn -> query($select);
                while($row = mysqli_fetch_assoc($result)){ 
                    echo '       
                 <tr>
                    <th>'.$row['id'].'</th>
                    <td>'.$row['pro_name'].'</td>
                    <td>'.$row['qty'].'</td>
                    <td>$'.$row['price'].'</td>
                    <td>'.$row['discount'].'%</td>
                    <td>$'.$row['paymat'].'</td>
                    <td><img id="img" src="image/'.$row['image'].'" alt=""  width="50px" height="50px" class="rounded-circle"></td>
                    <td>
                       <a class="btn btn-outline-info edit-btn" id="edit" data-bs-toggle="modal" data-bs-target="#exampleModel">Edit</a>
                       <a href="delete.php?id='.$row['id'].'" onclick="return confirm(\'Are you sure?\')" class="btn btn-outline-warning" >Delete</a>
                    </td>
                </tr>
                ';
                }
                 
                 ?>
             </tbody>
            <!-- Modal -->
            <div class="modal fade" id="exampleModel" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title fs-5 " id="exampleModelLabel" >Add Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                       <form id="form" action="insert.php" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="id" id="id">
                        <div class="mb-2">
                            <label for="product" class="form-label">Product Name</label>
                            <input type="text" class="form-control" name="pro_name" id="product" >
                        </div>
                        <div class="mb-2">
                            <label for="qty" class="form-label">Product QTY</label>
                            <input type="number" class="form-control" name="qty" id="qty" >
                        </div>
                        <div class="mb-2">
                            <label for="price" class="form-label"> Price</label>
                            <input type="number" class="form-control" name="price" id="price" >
                        </div>
                        <div class="mb-2">
                            <label for="file" class="form-label">Image</label><br>
                            <img id="image" src="" alt="" width="100px" height="100px" class="rounded-circle d-flex mx-auto" style="cursor: pointer; border:2px solid #000;"><br>
                            <input type="file" name="file" class="form-control" id="file" >
                        </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button name="btnsubmit" id="save" type="submit" class="btn btn-outline-primary">Save </button>
                    <button type="submit" id="update" name="update" class="btn btn-outline-warning">Update</button>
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
        $('#file').hide()
        $('#image').click(function(){
            $('#file').click()
        })
        $('#file').change(function(){
            let file = this.files[0]
            if(file){
                let images = URL.createObjectURL(file)
                $('#image').attr('src',images)
            }
        })
        $('#add').click(function(){
            $('#save').show()
            $('#update').hide()
            $('#exampleModelLabel').text('Add Product')
            $('#form').attr('action','insert.php')
            $('#form').trigger('reset')
        })
        $(document).on('click','#edit',function(){
            $('#save').hide()
            $('#update').show()
            $('#exampleModelLabel').text('Edit Product')
            $('#form').attr('action','update.php')
            const row = $(this).closest('tr')
            const id = row.find('th:eq(0)').text().trim()
            const pro_name = row.find('td:eq(1)').text().trim()
            const qty = row.find('td:eq(2)').text().trim()
            const price = row.find('td:eq(3)').text().trim().slice(1)

            console.log(id,pro_name,qty,price)

            const image = row.find('#img').attr('src')
            
             //console.log(image)
            $('#id').val(id)
            $('#product').val(pro_name)
            $('#qty').val(qty)
            $('#price').val(price)
            $('#image').attr('src',image)
            
        })
    });
</script>
