<?php
$page = 'Users';
include('../layout/header.php');
include('../layout/navbar.php');
include('../layout/sidebar.php');

require '../../config/database.php';

$data = mysqli_query($conn, 'SELECT * FROM users');
?>

<div class="card">
    <div class="p-2 d-flex justify-content-between bordered">
        <h4 class="h5">Data Users</h4>
    </div>
    <div class="card-body">
        <table class="table table-striped table-bordered" id="example1">
            <thead>
                <tr>
                    <td>NO</td>
                    <td>Email</td>
                    <td>Username</td>
                    <td>Role</td>
                </tr>
            </thead>
            <?php $no=1; while($row=mysqli_fetch_assoc($data)): ?>
            <tbody>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $row['email']; ?></td>
                    <td><?= $row['username']; ?></td>
                    <td><?= $row['role']; ?></td>
                </tr>
            </tbody>
            <?php endwhile ?>
        </table>
    </div>
</div>
<?php include('../layout/footer.php');