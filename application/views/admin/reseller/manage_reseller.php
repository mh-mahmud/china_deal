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
                                          <b>Manage Reseller</b>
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
                                <div class="muted pull-left">Manage Reseller</div>
                            </div>
                            <div class="block-content collapse in" style="overflow: scroll !important;">
                                <div class="span12">
                                   <div class="table-toolbar">
                                      <div class="btn-group">
                                         <a href="<?php echo $url_prefix . 'create_reseller' ?>"><button class="btn btn-success">Add New Reseller<i class="icon-plus icon-white"></i></button></a>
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
                                    <table cellpadding="0" cellspacing="0" border="0" class="table table-striped table-bordered" id="" style="width: 120%">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <!-- <th>Password</th> -->
                                                <!-- <th>Pin</th> -->
                                                <th>Mobile</th>
                                                <th>Balance</th>
                                                <th>Last Login</th>
                                                <th>Up Reseller</th>
                                                <th>Created Date</th>
                                                <!-- <th>Created By</th> -->
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											<?php foreach($get_record as $v) : ?>
                                            <tr class="odd gradeX">
                                                
                                                <td><?php echo $v->USER_NAME; ?></td>
                                                <td><?php echo $v->USER_EMAIL; ?></td>
                                                <!-- <td>
                                                  <?php //echo $this->webspice->enc($v->USER_PASSWORD, 'decrypt'); ?>
                                                </td>
                                                <td>
                                                  <?php //echo $this->webspice->enc($v->PIN, 'decrypt'); ?>
                                                </td> -->
                                                <td><?php echo $v->USER_PHONE; ?></td>
                                                <td>
                                                  <?php echo $this->webspice->get_reseller_cur_balance($v->RESELLER_ID); ?>
                                                </td>
                                                <td><?php echo $this->webspice->user_last_login($v->USER_ID); ?></td>
                                                <td><?php echo $this->webspice->admin_name($v->CREATED_BY); ?></td>
                                                <td><?php echo $v->CREATED_DATE; ?></td>
                                                <td>
                                                  <?php
                                                    if($v->STATUS == -7) {
                                                      echo '<span class="label label-warning">Inactive</span>';
                                                    }
                                                    else if($v->STATUS == 2) {
                                                      echo '<span class="label label-warning">Assigned</span>';
                                                    }
                                                    else if($v->STATUS == 7) {
                                                      echo '<span class="label label-success">Active</span>';
                                                    }
                                                  ?>
                                                </td>
                                                <td>
                                                  <?php if( $this->webspice->permission_verify('manage_reseller',true) && $v->STATUS!=9 ): ?>
                                                      <a href="<?php echo $url_prefix; ?>manage_reseller/payment/<?php echo $this->webspice->encrypt_decrypt($v->RESELLER_ID,'encrypt'); ?>" class="btn btn-primary">Payment</a>
                                                  <?php endif; ?>

                                                  <?php if( $this->webspice->permission_verify('manage_reseller',true) && $v->STATUS!=9 ): ?>
                                                      <a href="<?php echo $url_prefix; ?>manage_reseller/payment_history/<?php echo $this->webspice->encrypt_decrypt($v->RESELLER_ID,'encrypt'); ?>" class="btn btn-primary">History</a>
                                                  <?php endif; ?>

                                                  <?php if( $this->webspice->permission_verify('manage_reseller',true) && $v->STATUS!=9 && $this->webspice->permission_verify('create_rate_module',true) && !$this->webspice->reseller_rate_mod($v->RESELLER_ID) ): ?>
                                                      <a href="<?php echo $url_prefix; ?>manage_reseller/set_rates/<?php echo $this->webspice->encrypt_decrypt($v->RESELLER_ID,'encrypt'); ?>" class="btn btn-primary">Set Rates</a>
                                                  <?php endif; ?>

                                                  <?php if( $this->webspice->permission_verify('manage_reseller',true) && $v->STATUS!=9 && $this->webspice->permission_verify('manage_rate_module',true) && $this->webspice->reseller_rate_mod($v->RESELLER_ID) ): ?>
                                                      <a href="<?php echo $url_prefix; ?>manage_reseller/view_rates/<?php echo $this->webspice->encrypt_decrypt($v->RESELLER_ID,'encrypt'); ?>" class="btn btn-primary">View Rates</a>
                                                  <?php endif; ?>

                                                  <?php if( $this->webspice->permission_verify('manage_reseller',true) && $v->STATUS==7 ): ?>
                                                      <a href="<?php echo $url_prefix; ?>manage_reseller/inactive/<?php echo $this->webspice->encrypt_decrypt($v->RESELLER_ID,'encrypt'); ?>" class="btn btn-warning">Inactive</a>
                                                  <?php endif; ?>

                                                  <?php if( $this->webspice->permission_verify('manage_reseller',true) && $v->STATUS==-7 ): ?>
                                                      <a href="<?php echo $url_prefix; ?>manage_reseller/active/<?php echo $this->webspice->encrypt_decrypt($v->RESELLER_ID,'encrypt'); ?>" class="btn btn-warning">Active</a>
                                                  <?php endif; ?>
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