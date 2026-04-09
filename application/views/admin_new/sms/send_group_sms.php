<?php include(APPPATH."views/admin_new/header_table.php"); ?>
<?php include(APPPATH."views/admin_new/menu.php"); ?>

        <!-- page content -->
        <div class="right_col" role="main">
          <div class="">
            <div class="page-title">
              <div class="title_left">
                <h3>Group SMS Panel</h3>
              </div>

              <div class="title_right">
                <div class="col-md-5 col-sm-5 col-xs-12 form-group pull-right top_search">
                  <div class="input-group">
                    <input type="text" class="form-control" placeholder="Search for...">
                    <span class="input-group-btn">
                      <button class="btn btn-default" type="button">Go!</button>
                    </span>
                  </div>
                </div>
              </div>
            </div>

            <div class="clearfix"></div>

            <div class="row">

              <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Group SMS Panel</h2>
                    <ul class="nav navbar-right panel_toolbox">
                      <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                      </li>
                      <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i class="fa fa-wrench"></i></a>
                        <ul class="dropdown-menu" role="menu">
                          <li><a href="#">Settings 1</a>
                          </li>
                          <li><a href="#">Settings 2</a>
                          </li>
                        </ul>
                      </li>
                      <li><a class="close-link"><i class="fa fa-close"></i></a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                    <table id="datatable" class="table table-striped table-bordered">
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

            </div>
          </div>
        </div>
        <!-- /page content -->

<?php include(APPPATH."views/admin_new/footer_table.php"); ?>