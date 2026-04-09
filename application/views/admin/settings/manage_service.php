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
                                          <b>Service Settings</b>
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
                                <div class="muted pull-left">Service Settings</div>
                            </div>
                            <div class="block-content collapse in">
                                <div class="span12">
                                   <div class="table-toolbar">
                                      <div class="btn-group">
                                         <a href="<?php echo $url_prefix . 'create_service' ?>"><button class="btn btn-success">Add New Service<i class="icon-plus icon-white"></i></button></a>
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
                                    <table cellpadding="0" cellspacing="0" border="0" class="table table-striped table-bordered" id="example2" width="120%">
                                        <thead>
                                            <tr>
                                                
                                                <th>Service Name</th>
                                                <th>Service Type</th>
                                                <th>Service Code</th>
                                                <th>Prefix</th>
                                                <th>Minimum Amount</th>
                                                <th>Maximum Amount</th>
                                                <th>Bulk Limit</th>
                                                <th>Logo</th>
                                                <th>Created Date</th>
                                                <th>Created By</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php foreach($get_record as $v) : ?>
                                            <tr class="odd gradeX">
                                                
                                                <td><?php echo $v->SERVICE_NAME; ?></td>
                                                <td><?php echo ucwords(str_replace("_", " ", $v->SERVICE_TYPE)); ?></td>
                                                <td><?php echo $v->SERVICE_CODE; ?></td>
                                                <td><?php echo $v->PREFIX; ?></td>
                                                <td><?php echo $v->MIN_AMOUNT; ?></td>
                                                <td><?php echo $v->MAX_AMOUNT; ?></td>
                                                <td><?php echo $v->BULK_LIMIT; ?></td>
                                                <td>
                                                  <?php if( file_exists($this->webspice->get_path('service_full').$v->LOGO) ): ?>
                                                      <img src="<?php echo $this->webspice->get_path('service').$v->LOGO; ?>"  alt="" class="img-responsive" width="70px;"/>
                                                  <?php endif;  ?>
                                                </td>
                                                <td><?php echo $v->CREATED_DATE; ?></td>
                                                <td><?php echo $this->webspice->admin_name($v->CREATED_BY); ?></td>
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
                                                  <div class="btn-group" role="group">
                                                    <button type="button" class="btn btn-default dropdown-toggle customized-button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                      Action
                                                      <span class="caret"></span>
                                                    </button>
                                                    <ul class="dropdown-menu customized-menu">
                                                      <li>
                                                        <?php if( $this->webspice->permission_verify('manage_service',true) && $v->STATUS!=9 ): ?>
                                                            <a href="<?php echo $url_prefix; ?>manage_service/edit/<?php echo $this->webspice->encrypt_decrypt($v->SERVICE_ID,'encrypt'); ?>" class="btn btn-success">Edit</a>
                                                        <?php endif; ?>
                                                      </li>
                                                      <li>
                                                        <?php if( $this->webspice->permission_verify('manage_service',true) && $v->STATUS==7 ): ?>
                                                            <a href="<?php echo $url_prefix; ?>manage_service/inactive/<?php echo $this->webspice->encrypt_decrypt($v->SERVICE_ID,'encrypt'); ?>" class="btn btn-warning">Inactive</a>
                                                        <?php endif; ?>
                                                      </li>
                                                      <li>
                                                        <?php if( $this->webspice->permission_verify('manage_service',true) && $v->STATUS==-7 ): ?>
                                                            <a href="<?php echo $url_prefix; ?>manage_service/active/<?php echo $this->webspice->encrypt_decrypt($v->SERVICE_ID,'encrypt'); ?>" class="btn btn-warning">Active</a>
                                                        <?php endif; ?>
                                                      </li>
                                                      <li>
                                                        <?php if( $this->webspice->permission_verify('manage_service',true)): ?>
                                                            <a href="<?php echo $url_prefix; ?>manage_service/delete/<?php echo $this->webspice->encrypt_decrypt($v->SERVICE_ID,'encrypt'); ?>" class="btn btn-danger">Delete</a>
                                                        <?php endif; ?>
                                                      </li>
                                                    </ul>
                                                  </div>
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