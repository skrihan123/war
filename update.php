<?php include 'header.php'; ?>

<div class="conatiner">
  <div class="row">
    <div class="col-md-4">
      <div class="registration-form">
        <h3 class="text-center mb-4 form-title">Company Worker Update Data</h3>
        <?php
        $c_id = !empty($_GET['c_id']) ? $_GET['c_id'] : '';
        $select = "SELECT * FROM `company` WHERE c_id='$c_id'";
        $data = mysqli_query($con, $select);
        $row = mysqli_fetch_array($data);
        ?>
        <form action="action-update.php" method="post">
          <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" value="<?php echo !empty($row['c_fullname']) ? $row['c_fullname'] : ''; ?>" class="form-control" name="cw_name" placeholder="Enter your full name" required />
          </div>

          <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" value="<?php echo !empty($row['c_email']) ? $row['c_email'] : ''; ?>" class="form-control" name="cw_email" placeholder="Enter your email" required />
          </div>

          <div class="mb-3">
            <label for="age" class="form-label">Age</label>
            <input type="number" value="<?php echo !empty($row['c_age']) ? $row['c_age'] : ''; ?>" class="form-control" name="cw_age" placeholder="Enter your Age" required />
          </div>

          <div class="mb-3">
            <label for="phone" class="form-label">Mobile Number</label>
            <input type="tel" class="form-control" value="<?php echo !empty($row['c_phone']) ? $row['c_phone'] : ''; ?>" name="cw_phone" placeholder="Enter your mobile number" required />
          </div>

          <div class="mb-3">
            <label for="position" class="form-label">Work Position</label>
            <select class="form-select" name="cw_position" required>
              <option value="<?php echo !empty($row['c_work']) ? $row['c_work'] : ''; ?>" disabled selected>Select Your Position</option>
              <option value="admin">Admin</option>
              <option value="manager">Manager</option>
              <option value="developer">Developer</option>
              <option value="designer">Designer</option>
              <option value="analyst">Analyst</option>
              <option value="intern">Intern</option>
            </select>
          </div>



          <div class="form-check mb-3">
            <input type="checkbox" class="form-check-input" name="cw_terms" required />
            <label class="form-check-label" for="terms">
              I agree to the <a href="#" class="text-decoration-none">terms & conditions</a>
            </label>
          </div>

          <button type="submit" class="btn btn-primary w-100" name="update" value="submit">Submit</button>
          <input type="hidden" name="c_id" value="<?php echo !empty($_GET['c_id']) ? $_GET['c_id'] : ''; ?>">

          <div class="text-center mt-3">
            Already have an account? <a href="#" class="text-decoration-none text-primary">Login</a>
          </div>
        </form>
      </div>
    </div>

    <div class="col-md-8 mx-auto">
      <div class="bg-white p-4 rounded shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h4 class="fw-bold text-primary mb-0">
            <i class="fas fa-users me-2"></i>User Data Table
          </h4>
          <a href="user.php" class="btn btn-sm btn-success">
            <i class="fas fa-user-plus me-1"></i>Add User
          </a>
        </div>

        <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle text-center">
            <thead class="table-primary">
              <tr>
                <th>Full Name</th>
                <th>Email</th>
                <th>Age</th>
                <th>Contact</th>
                <th>Role</th>
                <th colspan="2">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $c_id = !empty($_GET['c_id']) ? $_GET['c_id'] : '';
              $select = "SELECT * FROM `company` ORDER BY c_id ASC";
              $data = mysqli_query($con, $select);

              if (mysqli_num_rows($data) > 0) {
                while ($row = mysqli_fetch_assoc($data)) {
              ?>
                  <tr>
                    <td><?= !empty($row['c_fullname']) ? $row['c_fullname'] : ''; ?></td>
                    <td><?= !empty($row['c_email']) ? $row['c_email'] : ''; ?></td>
                    <td><?= !empty($row['c_age']) ? $row['c_age'] : ''; ?></td>
                    <td><?= !empty($row['c_phone']) ? $row['c_phone'] : ''; ?></td>
                    <td><?= !empty($row['c_work']) ? $row['c_work'] : ''; ?></td>
                    <td class="text-end">
                      <a href="update.php?c_id=<?= $row['c_id']; ?>" class="btn btn-sm btn-outline-primary me-1">
                        <i class="fas fa-edit"></i>
                      </a>
                      <a href="delete.php?c_id=<?= $row['c_id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this user?');">
                        <i class="fas fa-trash-alt"></i>
                      </a>
                    </td>
                  </tr>
              <?php
                }
              } else {
                echo "<tr><td colspan='6' class='text-muted'>No users found.</td></tr>";
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</div>



<style>
  .registration-form {
    background-color: #fff;
    border-radius: 15px;
    padding: 30px;
    max-width: 500px;
    width: 100%;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
  }

  .registration-form .form-control {
    border-radius: 10px;
  }

  .registration-form .form-label {
    font-weight: 500;
  }

  .registration-form .btn-primary {
    background: linear-gradient(to right, #6a11cb, #2575fc);
    border: none;
    border-radius: 10px;
    transition: 0.3s ease;
  }

  .registration-form .btn-primary:hover {
    background: linear-gradient(to right, #2575fc, #6a11cb);
  }

  .form-title {
    font-weight: 700;
    color: #333;
  }

  @media (max-width: 576px) {
    .registration-form {
      padding: 20px;
    }
  }

  /* tabel css start */
  .table-wrapper {
    background: #ffffff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
  }

  .table thead {
    background: linear-gradient(to right, #6a11cb, #2575fc);
    color: #fff;
  }

  .table-striped tbody tr:nth-of-type(odd) {
    background-color: #f2f6fc;
  }

  .table-hover tbody tr:hover {
    background-color: #d9ecff;
  }

  .table-title {
    font-size: 1.75rem;
    font-weight: 600;
    color: #343a40;
    margin-bottom: 20px;
  }
</style>


<?php include 'footer.php'; ?>