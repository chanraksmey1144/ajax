<?php
// PHP Logic (Keeping your logic intact)
class Employee {
    private $name, $gender, $email, $position, $salary;

    public function setData($name, $gender, $email, $position, $salary) {
        $this->name = $name;
        $this->gender = $gender;
        $this->email = $email;
        $this->position = $position;
        $this->salary = $salary;
    }

    public function getName() { return $this->name; }
    public function getGender() { return $this->gender; }
    public function getEmail() { return $this->email; }
    public function getPosition() { return $this->position; }
    public function getSalary() { return $this->salary; }
}

$emp = null;
if (isset($_POST['btnSubmit'])) {
    $emp = new Employee();
    $emp->setData($_POST['name'], $_POST['gender'], $_POST['email'], $_POST['position'], $_POST['salary']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h4 class="m-0 text-dark">Employee Directory</h4>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#employeeModal">
                    Add Employee
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0 align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th class="ps-4">Name</th>
                                <th>Gender</th>
                                <th>Email</th>
                                <th>Position</th>
                                <th>Salary</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($emp): ?>
                            <tr>
                                <td class="ps-4"><?php echo $emp->getName(); ?></td>
                                <td><?php echo ucfirst($emp->getGender()); ?></td>
                                <td><?php echo $emp->getEmail(); ?></td>
                                <td><span class="badge bg-info text-dark"><?php echo $emp->getPosition(); ?></span></td>
                                <td>$<?php echo number_format($emp->getSalary(), 2); ?></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-warning">Edit</button>
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </td>
                            </tr>
                            <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No records found.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="modal fade" id="employeeModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="" method="post">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalLabel">Add New Employee</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Gender</label>
                                <select name="gender" class="form-select" required>
                                    <option value="" disabled selected>Select Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="name@company.com" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Position</label>
                                <input type="text" name="position" class="form-control" placeholder="Job Title" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Salary</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" name="salary" class="form-control" placeholder="0.00" required>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" name="btnSubmit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>