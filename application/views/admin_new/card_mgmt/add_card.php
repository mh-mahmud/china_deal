<?php include(APPPATH."views/admin_new/header_form.php"); ?>
<?php include(APPPATH."views/admin_new/menu.php"); ?>

        <!-- page content -->
        <div class="right_col" role="main">
          <div class="">
            <div class="page-title">
              <div class="title_left">
                <h3>Add Recharge Card</h3>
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

            <!-- start form -->
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Add Recharge Card</h2>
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
                    <br />
                    <form id="demo-form2"  method="post" action=""  enctype="multipart/form-data" data-parsley-validate class="form-horizontal form-label-left">

                    <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="card_trans_id" value="<?php if( isset($edit['CARD_TRANS_ID']) && $edit['CARD_TRANS_ID']){echo $this->webspice->encrypt_decrypt($edit['CARD_TRANS_ID'], 'encrypt');} ?>" />

            					<div class="form-group">
            						<label class="control-label col-md-3 col-sm-3 col-xs-12">Service Name</label>
            						<div class="col-md-6 col-sm-6 col-xs-12">
            						  <select name="card_service_id" class="select2_single form-control" tabindex="-1">
            						    <option>-- Select One --</option>
            							<?php
            								$options = $this->db->query("SELECT * FROM card_service WHERE STATUS = 7")->result();
            							?>
            							<?php foreach($options as $option) : ?>
            								<option value="<?php echo $option->CARD_SERVICE_ID; ?>" <?php echo (isset($edit['CARD_SERVICE_ID']) && $edit['CARD_SERVICE_ID'] == $option->CARD_SERVICE_ID) ? "selected" : ""; ?> ><?php echo $option->OPERATOR_NAME . " (" . ucwords($option->SERVICE_TYPE) . ") "; ?></option>
            							<?php endforeach; ?>
            						  </select>
            						  <span class="fred"><?php echo form_error('card_service_id'); ?></span>
            						</div>
            					</div>

            					<div class="form-group">
            						<label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Serial No<span class="required">*</span>
            						</label>
            						<div class="col-md-6 col-sm-6 col-xs-12">
            						  <input type="text" id="" name="serial_no" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo set_value('serial_no', $this->webspice->enc($edit['SERIAL_NO'], 'decrypt')); ?>">
            						  <span class="fred"><?php echo form_error('serial_no'); ?></span>
            						</div>
            					</div>

            					<div class="form-group">
            						<label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Pin No<span class="required">*</span>
            						</label>
            						<div class="col-md-6 col-sm-6 col-xs-12">
            						  <input type="text" name="pin_no" id="" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo set_value('pin_no', $this->webspice->enc($edit['PIN_NO'], 'decrypt')); ?>">
            						  <span class="fred"><?php echo form_error('pin_no'); ?></span>
            						</div>
            					</div>

            					<div class="form-group">
            						<label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Amount<span class="required">*</span>
            						</label>
            						<div class="col-md-6 col-sm-6 col-xs-12">
            						  <input type="text" name="amount" id="" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo set_value('amount', $this->webspice->enc($edit['AMOUNT'], 'decrypt')); ?>">
            						  <span class="fred"><?php echo form_error('amount'); ?></span>
            						</div>
            					</div>


            					<div class="form-group">
            						<label class="control-label col-md-3 col-sm-3 col-xs-12">Expire Date<span class="required">*</span>
            						</label>
            						<div class="col-md-6 col-sm-6 col-xs-12">
            						  <input id="birthday" name="expire_date" class="date-picker form-control col-md-7 col-xs-12" required="required" value="<?php echo set_value('expire_date', $this->webspice->enc($edit['EXPIRE_DATE'], 'decrypt')); ?>" type="text">
            						  <span class="fred"><?php echo form_error('expire_date'); ?></span>
            						</div>
            					</div>

                      <div class="ln_solid"></div>
                      <div class="form-group">
                        <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                          <a href="<?php echo $url_prefix; ?>manage_card" class="btn btn-primary">Cancel</a>
                          <input type="submit" name="submit" value="Submit" class="btn btn-success" />
                        </div>
                      </div>

                    </form>
                  </div>
                </div>
              </div>
            </div>
            <!-- end form -->

          </div>
        </div>
        <!-- /page content -->

<?php include(APPPATH."views/admin_new/footer_form.php"); ?>