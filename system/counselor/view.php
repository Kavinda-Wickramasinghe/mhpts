<?php
ob_start();
include '../../init.php';
?>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Counselor's List</h3>

        <div class="card-tools">
          <div class="input-group input-group-sm" style="width: 150px;">
            <input type="text" name="table_search" class="form-control float-right" placeholder="Search">

            <div class="input-group-append">
              <button type="submit" class="btn btn-default">
                <i class="fas fa-search"></i>
              </button>
            </div>
          </div>
        </div>
      </div>

      <div class="card-body table-responsive p-0">
        <?php
        $conn = dbConnect();
        $Sql = "SELECT * FROM counselors";
        $stmt = $conn->prepare($Sql);
        $stmt->execute();
        ?>
        <table class="table table-hover text-nowrap">
          <thead>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Mobile</th>
              <th>Profile_Picture</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
              <tr>
                <td>
    <a href="<?= SYS_URL ?>counselor/profile.php?id=<?= $row['counselorid'] ?>">
      <?= $row['counselorid'] ?>  
    </a>
</td>
                <td><?= $row['title'] ?> <?= $row['first_name'] ?> <?= $row['last_name'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['mobile'] ?></td>
                <td><img src="../../web/assets/img/uploads/<?= $row['profile_picture'] ?>" alt="profile_picture" width="50"> </td>
              </tr>
              <tr>
              
</tr>
            <?php
            } 
            ?>
        </table>
      </div>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();
include '../layout.php';
?>