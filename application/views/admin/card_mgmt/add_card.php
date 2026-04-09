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
                                          <b>Add Card</b>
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
                              <div class="muted pull-left">Add Card</div>
                          </div>
                          <div class="block-content collapse in" style="overflow: hidden !important;">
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

                                  <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                                  <input type="hidden" name="card_trans_id" value="<?php if( isset($edit['CARD_TRANS_ID']) && $edit['CARD_TRANS_ID']){echo $this->webspice->encrypt_decrypt($edit['CARD_TRANS_ID'], 'encrypt');} ?>" />
                                  <fieldset>

                                    <div class="control-group">
                                      <label class="control-label">Service Name<span class="required">*</span></label>
                                      <div class="controls">
                                        <select class="span6 m-wrap" name="card_service_id">
                                          <option value="">Select...</option>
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

									<div class="control-group">
									    <label class="control-label">Serial No<span class="required">*</span></label>
									    <div class="controls">
									        <input type="text" name="serial_no" data-required="1" class="span6 m-wrap" value="<?php echo set_value('serial_no', $this->webspice->enc($edit['SERIAL_NO'], 'decrypt')); ?>" />
									        <span class="fred"><?php echo form_error('serial_no'); ?></span>
									    </div>
									</div>

									<div class="control-group">
									    <label class="control-label">Pin No<span class="required">*</span></label>
									    <div class="controls">
									        <input type="text" name="pin_no" data-required="1" class="span6 m-wrap" value="<?php echo set_value('pin_no', $this->webspice->enc($edit['PIN_NO'], 'decrypt')); ?>" />
									        <span class="fred"><?php echo form_error('pin_no'); ?></span>
									    </div>
									</div>

									<div class="control-group">
									    <label class="control-label">Amount<span class="required">*</span></label>
									    <div class="controls">
									        <input type="text" name="amount" data-required="1" class="span6 m-wrap" value="<?php echo set_value('amount', $this->webspice->enc($edit['AMOUNT'], 'decrypt')); ?>" />
									        <span class="fred"><?php echo form_error('amount'); ?></span>
									    </div>
									</div>

									<div class="control-group">
										<label class="control-label">Expire Date<span class="required">*</span></label>
										<div class="controls">
											<input type="text" name="expire_date" data-required="1" class="span6 m-wrap datepicker" value="<?php echo set_value('expire_date', $this->webspice->enc($edit['EXPIRE_DATE'], 'decrypt')); ?>" />
										<span class="fred"><?php echo form_error('expire_date'); ?></span>
										</div>
									</div>
                                    
                                    <div class="form-actions">
                                        <input type="submit" name="submit" class="btn btn-primary" value="Submit Data"  />
                                         <a class="btn btn-danger" href="<?php echo $url_prefix; ?>manage_flexi_service_setup">Cancel</a>
                                    </div>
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