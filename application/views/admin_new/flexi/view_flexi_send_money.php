<?php include(APPPATH."views/admin_new/header_table.php"); ?>
<?php include(APPPATH."views/admin_new/menu.php"); ?>

        <!-- page content -->
        <div class="right_col" role="main">
          <div class="">
            <div class="page-title">
              <div class="title_left">
                <h3>Send Money History</h3>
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
                    <h2>Send Money History</h2>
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
                            <td><?php echo $v->TU_TRX; ?></td>
                            <td><?php echo $v->TU_DI; ?></td>
                            <td>
                              <?php
                                $type = $this->db->query("SELECT SERVICE_NAME FROM service_settings WHERE SERVICE_ID='".$v->SRV_ID."'")->row()->SERVICE_NAME;
                                echo $type;
                              ?>
                            </td>
                            <td><?php echo $v->SLD; ?></td>
                            <td><?php echo $v->CST; ?></td>
                            <td>
                              <?php
                                /*
                                 * 1 - prepaid
                                 * 2 - postpaid
                                */

                                if($v->TRX_TY == 1) {
                                  echo '<span class="label label-info">Prepaid</span>';
                                }
                                else if($v->TRX_TY == 2) {
                                  echo '<span class="label label-warning">Postpaid</span>';
                                }
                              ?>
                            </td>
                            <td>
                              <?php
                                /*
                                 * here sender comes from USER_ID
                                */

                                if($v->USR_NM > 0) {
                                  echo $this->webspice->admin_name($v->USR_NM);
                                }
                              ?>
                            </td>
                            <td>
                              <?php
                                /*
                                 * here reseller comes from PARENT_ID
                                */

                                if($v->RSL_NM > 0) {
                                  echo $this->webspice->admin_name($v->RSL_NM);
                                }
                              ?>
                            </td>
                            <td><?php echo $v->LST_SLD; ?></td>
                            <td><?php echo $v->IPR; ?></td>
                            <td>
                              <?php
                                /*
                                 * 0 - pending
                                 * 1 - completed
                                 * 2 - failed
                                 * 3 - canceled
                                 * 4 - waiting
                                */

                                if($v->TRX_STS == 0) {
                                  echo '<span class="label label-warning">Pending</span>';
                                }
                                else if($v->TRX_STS == 1) {
                                  echo '<span class="label label-success">Completed</span>';
                                }
                                else if($v->TRX_STS == 2) {
                                  echo '<span class="label label-danger">Failed</span>';
                                }
                                else if($v->TRX_STS == 3) {
                                  echo '<span class="label label-danger">Canceled</span>';
                                }
                                else if($v->TRX_STS == 4) {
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

            </div>
          </div>
        </div>
        <!-- /page content -->

<?php include(APPPATH."views/admin_new/footer_table.php"); ?>