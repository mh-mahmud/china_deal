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
                                          <b>Pin Management</b>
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
                                <div class="muted pull-left">Pin Management</div>
                            </div>
                            <div class="block-content collapse in" style="overflow: scroll !important;">
                                <div class="span12">
                                   <div class="table-toolbar">
                                      <div class="btn-group">
                                         <a href="<?php echo $url_prefix . 'create_pin' ?>"><button class="btn btn-success">Add New Service Pin <i class="icon-plus icon-white"></i></button></a>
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
                                    <table cellpadding="0" cellspacing="0" border="0" class="table table-striped table-bordered" id="">
                                        <thead>
                                            <tr>
                                                <th>Service Name</th>
                                                <th>Reseller Name</th>
                                                <th>Pin Expire Date</th>
                                                <th>Pin</th>
                                                <th>Created Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($get_record as $v) : ?>
                                            <tr class="odd gradeX">
                                                
                                              <td>
                                                <?php
                                                  echo $this->webspice->service_name($v->SERVICE_ID);
                                                ?>
                                              </td>
                                              <td>
                                                <?php
                                                  echo $this->webspice->reseller_name($v->RESELLER_ID);
                                                ?>
                                              </td>
                                              <td><?php echo date("D jS F Y", strtotime($v->PIN_EXPIRE_DATE)); ?></td>
                                              <td>**********</td>
                                              <td><?php echo $v->CREATED_DATE; ?></td>
                                              <td>
                                                <?php if( $this->webspice->permission_verify('manage_reseller',true) && $v->STATUS!=9 ): ?>
                                                    <a href="<?php echo $url_prefix; ?>manage_pin/edit/<?php echo $this->webspice->encrypt_decrypt($v->PIN_ID,'encrypt'); ?>" class="btn btn-primary">Edit</a>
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