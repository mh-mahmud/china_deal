<?php include(APPPATH."views/admin/admin_header.php"); ?>

        <div class="container" id="wrapper">
            <div id="page_payment_report" class="row-fluid page_identifier">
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
                                          <b>Payment Report</b>
                                      </li>
                                  </ul>
                              </div>
                          </div>
                      </div>


                         <!-- validation -->
                        <div class="row-fluid">
                             <!-- block -->
                            <div class="block">
                                <div class="navbar navbar-inner block-header">
                                    <div class="muted pull-left">Payment Report</div>
                                </div>
                                <div class="block-content collapse in">
                                  <div class="span12">

                                    <?php if(isset($errors) && count($errors)) : ?>
                                      <div class="alert alert-error alert-block">
                                        <a class="close" data-dismiss="alert" href="#">&times;</a>
                                        <h4 class="alert-heading">Error!</h4>
                                        <?php
                                          foreach($errors as $error) {
                                            echo $error . "<br />";
                                          }
                                        ?>
                                      </div>
                                    <?php endif; ?>

                                    <!-- BEGIN FORM-->
                                    <form method="post" action=""  enctype="multipart/form-data" id="" class="form-horizontal">

                                        <input id="token" type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                                        <fieldset>
                                          <table cellpadding="0" cellspacing="0" border="0" class="table table-striped">
                                            <tr>
                                              <th>Card Name</th>
                                              <th>Amount</th>
                                              <th>Card Status</th>
                                              <th>Action</th>
                                            </tr>
                                            <tr>
                                              <td>
                                                <select id="" class="span12 m-wrap" name="card_service_id">
                                                  <option value="">Select...</option>
                                                  <?php foreach($service_list as $list) : ?>
                                                    <option value="<?php echo $list->CARD_SERVICE_ID; ?>"><?php echo $list->OPERATOR_NAME . " (" . ucwords($list->SERVICE_TYPE) . ")"; ?></option>
                                                  <?php endforeach; ?>
                                                </select>
                                              </td>
                                              <td>
                                                <select id="amount" class="span12 m-wrap" name="amount">
                                                  <option value="">Select...</option>
                                                  <?php foreach($amount_list as $amount_val) : ?>
                                                    <option value="<?php echo $amount_val->AMOUNT?>"><?php echo $this->webspice->enc($amount_val->AMOUNT, 'decrypt'); ?></option>
                                                  <?php endforeach; ?>
                                                </select>
                                              </td>
                                              <td>
                                                <select id="card_status" class="span12 m-wrap" name="card_status">
                                                  <option value="">Select...</option>
                                                  <option value="1">Avaiable</option>
                                                  <option value="2">Purchased</option>
                                                  <option value="3">Invalid</option>
                                                  <option value="4">Expired</option>
                                                </select>
                                              </td>
                                              <td>
                                                <input type="submit" name="filter" class="btn btn-primary" value="Submit Data"  />

                                                <div class="btn-group">
                                                   <a href="<?php echo $url_prefix . 'available_cards' ?>"><button class="btn btn-success">Refresh</button></a>
                                                </div>
                                              </td>
                                            </tr>
                                          </table>

                                          <div style="margin-top: 100px;"></div>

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

                                            <div style="margin-top: 20px;"></div>

                                            <table cellpadding="0" cellspacing="0" border="0" class="table table-striped table-bordered" id="example2">
                                              <tr>
                                                <th>Operator Name</th>
                                                <th>Service Type</th>
                                                <th>Logo</th>
                                                <th>Serial No</th>
                                                <th>Amount</th>
                                                <th>Expire Date</th>
                                                <th>Card Status</th>
                                              </tr>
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

                                            </table>
                                         <?php else: ?>
                                          <!-- data nai vai -->
                                        <?php endif; ?>
                                        </fieldset>
                                    </form>
                                    <!-- END FORM-->
                                  </div>
                                </div>
                            </div>
                            <!-- /block -->
                        </div>
                         <!-- /validation -->
                    
                    
                    
                </div>
        
            </div>
            
<?php include(APPPATH."views/admin/admin_footer.php"); ?>