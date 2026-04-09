<?php include(APPPATH."views/admin/admin_header.php"); ?>

        <div class="container">
            <div class="row-fluid">
                <div class="span12" id="content">
                    <div class="row-fluid">

                        <!-- here will goes alert message -->
                        <!-- <div class="alert alert-success">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            <h4>Success</h4>
                            The operation completed successfully
                        </div> -->
                        <!-- alert message end -->

                          <div class="navbar">
                              <div class="navbar-inner">
                                  <ul class="breadcrumb">
                                      <li>
                                          <b>Send Money History</b>
                                      </li>
                                  </ul>
                              </div>
                          </div>
                      </div>
<!-- table start -->
                    <div class="row-fluid">
                        <!-- block -->
                        <div class="block">
                            <div class="navbar navbar-inner block-header">
                                <div class="muted pull-left">Send Money History</div>
                            </div>
                            <div class="block-content collapse in">
                                <div class="span12">
                                   <div class="table-toolbar">
                                      <div class="btn-group">
                                         <a href="<?php echo $url_prefix . 'flexi_send_money' ?>"><button class="btn btn-success">Add New <i class="icon-plus icon-white"></i></button></a>
                                      </div>
                                      <!-- <div class="btn-group pull-right">
                                         <button data-toggle="dropdown" class="btn dropdown-toggle">Tools <span class="caret"></span></button>
                                         <ul class="dropdown-menu">
                                            <li><a href="#">Print</a></li>
                                            <li><a href="#">Save as PDF</a></li>
                                            <li><a href="#">Export to Excel</a></li>
                                         </ul>
                                      </div> -->
                                   </div>
                                    <table cellpadding="0" cellspacing="0" border="0" class="table table-striped table-bordered" id="example2">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Number</th>
                                                <th>Service</th>
                                                <th>Amount</th>
                                                <th>Cost</th>
                                                <th>Type</th>
                                                <th>Sender</th>
                                                <th>Reseller</th>
                                                <th>Last Balance</th>
                                                <th>IP</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                          <?php foreach($get_record as $v) : ?>
                                            <tr class="odd gradeX">
                                              <td><?php echo $v->FLEXI_TRANS_ID; ?></td>
                                              <td><?php echo $v->MOBILE_NUMBER; ?></td>
                                              <td>
                                                <?php
                                                  $type = $this->db->query("SELECT SERVICE_NAME FROM service_settings WHERE SERVICE_ID='".$v->SERVICE_ID."'")->row()->SERVICE_NAME;
                                                  echo $type;
                                                ?>
                                              </td>
                                              <td><?php echo $v->AMOUNT; ?></td>
                                              <td><?php echo $v->COST; ?></td>
                                              <td>
                                                <?php
                                                  /*
                                                   * 1 - prepaid
                                                   * 2 - postpaid
                                                  */

                                                  if($v->TRANS_TYPE == 1) {
                                                    echo '<span class="label label-info">Prepaid</span>';
                                                  }
                                                  else if($v->TRANS_TYPE == 2) {
                                                    echo '<span class="label label-warning">Postpaid</span>';
                                                  }
                                                ?>
                                              </td>
                                              <td>
                                                <?php
                                                  /*
                                                   * here sender comes from USER_ID
                                                  */

                                                  if($v->USER_ID > 0) {
                                                    echo $v->USER_ID;
                                                  }
                                                ?>
                                              </td>
                                              <td>
                                                <?php
                                                  /*
                                                   * here reseller comes from PARENT_ID
                                                  */

                                                  if($v->PARENT_ID > 0) {
                                                    echo $v->PARENT_ID;
                                                  }
                                                ?>
                                              </td>
                                              <td></td>
                                              <td></td>
                                              <td>
                                                <?php
                                                  /*
                                                   * 0 - pending
                                                   * 1 - completed
                                                   * 2 - failed
                                                   * 3 - canceled
                                                   * 4 - waiting
                                                  */

                                                  if($v->TRANS_STATUS == 0) {
                                                    echo '<span class="label label-warning">Pending</span>';
                                                  }
                                                  else if($v->TRANS_STATUS == 1) {
                                                    echo '<span class="label label-success">Completed</span>';
                                                  }
                                                  else if($v->TRANS_STATUS == 2) {
                                                    echo '<span class="label label-danger">Failed</span>';
                                                  }
                                                  else if($v->TRANS_STATUS == 3) {
                                                    echo '<span class="label label-danger">Canceled</span>';
                                                  }
                                                  else if($v->TRANS_STATUS == 4) {
                                                    echo '<span class="label label-info">Waiting</span>';
                                                  }
                                                ?>
                                              </td>
                                            </tr>
                                          <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-- /block -->
                    </div>
<!-- table end -->
                    
                    
                    
                </div>
        
            </div>
            
<?php include(APPPATH."views/admin/admin_footer.php"); ?>