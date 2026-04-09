<?php include(APPPATH."views/admin_new/header_table.php"); ?>
<?php include(APPPATH."views/admin_new/menu.php"); ?>

        <!-- page content -->
        <div class="right_col" role="main">
          <div class="">
            <div class="page-title">
              <div class="title_left">
                <h3>Available Cards</h3>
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
                                    <!-- BEGIN FORM-->
                                    <form method="post" action=""  enctype="multipart/form-data" id="" class="form-horizontal">

                                        <input id="token" type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                                          <table cellpadding="0" cellspacing="0" border="0" class="table table-striped">
                                            <tr>
                                              <th>Card Name</th>
                                              <th>Amount</th>
                                              <th>Card Status</th>
                                              <th>Action</th>
                                            </tr>
                                            <tr>
                                              <td>
                                                <select id="" class="form-control" name="card_service_id">
                                                  <option value="">Select...</option>
                                                  <?php foreach($service_list as $list) : ?>
                                                    <option value="<?php echo $list->CARD_SERVICE_ID; ?>"><?php echo $list->OPERATOR_NAME . " (" . ucwords($list->SERVICE_TYPE) . ")"; ?></option>
                                                  <?php endforeach; ?>
                                                </select>
                                              </td>
                                              <td>
                                                <select id="amount" class="form-control" name="amount">
                                                  <option value="">Select...</option>
                                                  <?php foreach($amount_list as $amount_val) : ?>
                                                    <option value="<?php echo $amount_val->AMOUNT?>"><?php echo $this->webspice->enc($amount_val->AMOUNT, 'decrypt'); ?></option>
                                                  <?php endforeach; ?>
                                                </select>
                                              </td>
                                              <td>
                                                <select id="card_status" class="form-control" name="card_status">
                                                  <option value="">Select...</option>
                                                  <option value="1">Avaiable</option>
                                                  <option value="2">Purchased</option>
                                                  <option value="3">Invalid</option>
                                                  <option value="4">Expired</option>
                                                </select>
                                              </td>
                                              <td>
                                                <input type="submit" name="filter" class="btn btn-primary" value="Submit Data"  />
                                                <a href="<?php echo $url_prefix . 'available_cards' ?>"><button class="btn btn-success">Refresh</button></a>
                                              </td>
                                            </tr>
                                          </table>
                                        </form>

                                          <!-- <div style="margin-top: 100px;"></div> -->
                  <div class="x_title">
                    <h2>Available Cards</h2>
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

                  <?php if(isset($get_record)) : ?>

                    <table>
                        <?php if(isset($service_name)) : ?>
                          <tr>
                            <td><p>Card Name :</p></td>
                            <td><p><?php echo $service_name; ?></p></td>
                          </tr>
                        <?php endif; ?>

                        <?php if(isset($service_type)) : ?>
                          <tr>
                            <td><p>Service Type : </p></td>
                            <td><p><?php echo $service_type; ?></p></td>
                          </tr>
                        <?php endif; ?>

                        <?php if(isset($amount)) : ?>
                          <tr>
                            <td><p>Amount :</p></td>
                            <td><p><?php echo $amount; ?></p></td>
                          </tr>
                        <?php endif; ?>
                    </table>
                    <table id="" class="table table-striped table-bordered">
                      <thead>
                        <tr>
                          <th>Operator Name</th>
                          <th>Service Type</th>
                          <th>Logo</th>
                          <th>Serial No</th>
                          <th>Amount</th>
                          <th>Expire Date</th>
                          <th>Card Status</th>
                        </tr>
                      </thead>

                      <tbody>
                        <?php $amt = array(); foreach($get_record as $v) : ?>
                          <tr>
                            <td><?php echo $v->OPERATOR_NAME; ?></td>
                            <td><?php echo $v->SERVICE_TYPE; ?></td>
                            <td>
                              <?php if( file_exists($this->webspice->get_path('card_service_full').$v->LOGO) ): ?>
                                  <img src="<?php echo $this->webspice->get_path('card_service').$v->LOGO; ?>"  alt="" class="img-responsive" width="70px;"/>
                              <?php endif;  ?>
                            </td>
                            <td><?php echo $this->webspice->enc($v->SERIAL_NO, 'decrypt'); ?></td>
                            <td>
                              <?php
                                $card_amount = $this->webspice->enc($v->AMOUNT, 'decrypt');
                                $amt[] = $card_amount;
                                echo $card_amount;
                              ?>
                            </td>
                            <td><?php echo $this->webspice->enc($v->EXPIRE_DATE, 'decrypt'); ?></td>
                            <td>
                              <?php
                                if($v->CARD_STATUS == 1) {
                                  echo '<span class="label label-success">Available</span>';
                                }
                                else if($v->CARD_STATUS == 2) {
                                  echo '<span class="label label-warning">Purchased</span>';
                                }
                                else if($v->CARD_STATUS == 3) {
                                  echo '<span class="label label-info">Invalid</span>';
                                }
                                else if($v->CARD_STATUS == 4) {
                                  echo '<span class="label label-primary">Expired</span>';
                                }
                              ?>
                            </td>
                          </tr>
                        <?php endforeach; ?>
                        <tr>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td><b>Total: </b></td>
                          <td><b><?php echo array_sum($amt); ?> /-</b></td>
                          <td></td>
                          <td></td>
                        </tr>
                      </tbody>
                      
                    </table>

                    <?php else: ?>
                    <!-- data nai vai -->
                    <?php endif; ?>

                  </div>
                </div>
              </div>

            </div>
          </div>
        </div>
        <!-- /page content -->

<?php include(APPPATH."views/admin_new/footer_table.php"); ?>