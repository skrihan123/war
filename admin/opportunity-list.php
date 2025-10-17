<?php
session_start();
require_once 'config/config.php';
require_once 'config/helper.php';
//require_once 'config/auth_helper.php';
$a_idchk = $_SESSION['a_id'];
ob_start("ob_html_compress");
include_once 'header.php';
?>
<div id="page-wrapper">
  <?php include_once 'msg.php'; ?>
  <div class="row">
    <div class="col-lg-12">
      <h2 class="page-header">Ready to Pursue Opportunity List</h2>
    </div>
  </div>
  <div class="row">
    <div class="col-lg-12">
      <div class="panel panel-default">
        <div class="panel-body">
          <div class="dataTable_wrapper">
            <table width="100%" class="table table-striped table-bordered table-hover table-condensed" id="dataTables-example">
              <thead>
                <tr>
                  <th class="no-sort">Sl.</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th>Upload Document</th>
                  <th>Opportunity</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $sl = 0;
                $data = $db->query("SELECT * FROM `opportunity` ORDER BY op_id ASC");
                while ($value = $data->fetch_object()) {
                  $sl++;
                ?>
                  <tr>
                    <td><?php echo $sl; ?></td>
                    <td><?php echo (!empty($value->op_name)) ? $value->op_name : ''; ?></td>
                    <td><?php echo (!empty($value->op_email)) ? $value->op_email : ''; ?></td>
                    <td><?php echo (!empty($value->op_phone)) ? $value->op_countrycode . '-' . $value->op_phone : ''; ?></td>

                    <td>
                      <?php
                      if (!empty($value->op_document)) {
                        $filePath = '../uploads/' . $value->op_document;
                        if (file_exists($filePath)) {
                          $fileExt = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

                          if (in_array($fileExt, ['pdf', 'doc', 'docx'])) {
                            echo '<a href="' . $filePath . '" target="_blank">📄 View Document</a>';
                          } else {

                            echo '<img src="' . $filePath . '" width="50" height="50" alt="Uploaded File">';
                          }
                        } else {
                          echo '❌ File not found.';
                        }
                      } else {
                        echo 'No file uploaded.';
                      }
                      ?>
                    </td>

                    <td><?php echo (!empty($value->op_opportunity)) ? $value->op_opportunity : ''; ?></td>
                  </tr>
                <?php
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include_once 'footer.php'; ?>