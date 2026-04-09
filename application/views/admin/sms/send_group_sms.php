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
                                          <b>Group SMS Panel</b>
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
                                <div class="muted pull-left">Group SMS Panel</div>
                            </div>
                            <div class="block-content collapse in" style="overflow: scroll !important;">
                                <div class="span12">
                                   <div class="table-toolbar">
                                      <div class="btn-group">
                                         <a href="<?php echo $url_prefix . 'create_group_sms' ?>"><button class="btn btn-success">Send Group SMS <i class="icon-plus icon-white"></i></button></a>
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
                                                <th>Group Name</th>
                                                <th>Message Body</th>
                                                <th>Sent By</th>
                                                <th>Sent Date</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php foreach($get_record as $v) : ?>
                                            <tr class="odd gradeX">
                                              <td>
                                                <?php
                                                  $name = $this->db->query("SELECT BOOK_NAME FROM address_book WHERE ADD_BOOK_ID='".$v->ADD_BOOK_ID."'")->row()->BOOK_NAME;
                                                  echo $name;
                                                ?>
                                              </td>
                                              <td><?php echo $v->SMS; ?></td>
                                              <td><?php echo $this->webspice->admin_name($v->CREATED_BY); ?></td>
                                              <td><?php echo date("D jS F Y", strtotime($v->CREATED_DATE)); ?></td>
                                              <td>
                                                <?php
                                                  if($v->STATUS == -7) {
                                                    echo '<span class="label label-warning">Inactive</span>';
                                                  }
                                                  else if($v->STATUS == 7) {
                                                    echo '<span class="label label-success">Active</span>';
                                                  }
                                                  else {
                                                    echo '<span class="label label-default">Unknown</span>';
                                                  }
                                                ?>
                                              </td>
                                              <td>
                                                <?php if( $this->webspice->permission_verify('send_group_sms',true) && $v->STATUS!=9 ): ?>
                                                    <a href="<?php echo $url_prefix; ?>send_group_sms/delete/<?php echo $this->webspice->encrypt_decrypt($v->BULK_SMS_ID,'encrypt'); ?>" class="btn btn-danger">Delete</a>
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