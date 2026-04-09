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
                                          <b>Payment History</b>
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
                                <div class="muted pull-left">Payment History</div>
                            </div>
                            <div class="block-content collapse in" style="overflow: hidden !important;">
                                <div class="span12">
                                   <div class="table-toolbar">
                                      <div class="btn-group">
                                         <a href="<?php echo $url_prefix . 'manage_reseller' ?>"><button class="btn btn-danger">Back</button></a>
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
                                    <table cellpadding="0" cellspacing="0" border="0" class="table table-striped table-bordered" id="" style="width: 100%">
                                        <thead>
                                            <tr>
                                                <th>Reseller Name</th>
                                                <th>Sender Name</th>
                                                <th>Pay Amount</th>
                                                <th>Return Amount</th>
                                                <th>Balance</th>
                                                <th>Sent Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                              $pay = array();
                                              $return = array();
                                              $last_balance = 0;
                                              foreach($get_record as $v) :

                                              ?>
                                            <tr class="odd gradeX">
                                                
                                                <td><?php echo $this->webspice->admin_name($v->USER_ID); ?></td>
                                                <td><?php echo $this->webspice->admin_name($v->SENDER_ID); ?></td>
                                                <td>
                                                  <?php
                                                    if($v->TRANS_TYPE == 'transaction') {
                                                      echo $v->AMOUNT;
                                                      $pay[] = $v->AMOUNT;
                                                    }
                                                  ?>
                                                </td>
                                                <td>
                                                  <?php
                                                    if($v->TRANS_TYPE == 'return') {
                                                      echo $v->AMOUNT;
                                                      $return[] = $v->AMOUNT;
                                                    }
                                                  ?>
                                                </td>
                                                <td>
                                                  <?php
                                                    echo $v->BALANCE;
                                                    $last_balance = $v->BALANCE;
                                                  ?>
                                                </td>
                                                <td><?php echo date("D jS F Y g:iA", strtotime($v->SEND_DATE)); ?></td>
                                            </tr>
                                          <?php endforeach; ?>
                                            <tr>
                                              <td></td>
                                              <td><b>Total:</b></td>
                                              <td><b><?php echo array_sum($pay); ?>/-</b></td>
                                              <td><b><?php echo array_sum($return); ?>/-</b></td>
                                              <td><b><?php echo $last_balance; ?>/-</b></td>
                                              <td></td>
                                            </tr>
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