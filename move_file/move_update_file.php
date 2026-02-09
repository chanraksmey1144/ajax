<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <div class="container w-50 mt-3 p-5 shadow rounded-3">
        <form action="move.php" method="post" enctype="multipart/form-data">
            <img src="move_file/upload/human_empty.webp" width="200px" id="image" alt="" height="200px" class="rounded-circle rounded-2 mx-auto d-block mb-3" >
            <input id="file" name="file" type="file" class="form-control"><br>
            <button type="submit" name="btnsubmit" class="btn btn-primary">Upload File</button>
        </form>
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
            const file = this.files[0];
            if(file) {
                const image = URL.createObjectURL(file);
                $('#image').attr('src',image )
            }
           
        })
    })
</script>