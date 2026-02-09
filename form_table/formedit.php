<?php
     include 'connecttion.php';
            $id = $_GET['id'];
            $select = "SELECT * FROM tr_employee WHERE id = '$id'";
            $execute = $conn->query($select);
            $row = mysqli_fetch_assoc($execute);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-5 p-5 shadow rounded-2">
        <h2 class="d-flex mx-auto  justify-content-center">FORM EDIT EMPLOYEE</h2>
        <form action="update.php" method="post">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <div class="mb-3">
                <label for="" class="form-label" >Name</label>
                <input type="text " class="form-control" name = "name" placeholder="Enter your name" value="<?= $row['name'] ?>">

            </div>
            <div class="mb-3">
                <label for="" class="form-label">Gender</label>
                <select name="gender" id="" class="form-select">
                    <option value="" disabled selected>---Other---</option>
                    <option value="male" <?= $row['gender'] == 'male' ? 'selected' : '' ?>>Male</option>
                    <option value="female" <?= $row['gender'] == 'female' ? 'selected' : '' ?>>Female</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Email</label>
                <input type="email" class="form-control" name = "email" placeholder="Enter your email" value="<?= $row['email'] ?>">
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Position</label>
                <select name="position" class="form-select" id="">
                    <option value="" disabled selected>---Select Position---</option>
                    <option value="Manager" <?= $row['position'] == 'Manager' ? 'selected' : '' ?>>Manager</option>
                    <option value="Developer" <?= $row['position'] == 'Developer' ? 'selected' : '' ?>>Developer</option>
                    <option value="Designer" <?= $row['position'] == 'Designer' ? 'selected' : '' ?>>Designer</option>
                    <option value="Tester" <?= $row['position'] == 'Tester' ? 'selected' : '' ?>>Tester</option>
                    <option value="HR" <?= $row['position'] == 'HR' ? 'selected' : '' ?>>HR</option>
                    <option value="Support" <?= $row['position'] == 'Support' ? 'selected' : '' ?>>Support</option>
                    <option value="Other" <?= $row['position'] == 'Other' ? 'selected' : '' ?>>Other</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Salary</label>
                <input type="number" class="form-control" name = "salary" placeholder="Enter your salary" value="<?= $row['salary'] ?>">
            </div>
            <button type="submit" name="update" class="btn btn-outline-primary d-flex mx-auto" name="btnsubmit">Update</button>

        </form>

    </div>
</body>
</html>