<?php include(APPPATH."views/admin_new/header_form.php"); ?>
<?php include(APPPATH."views/admin_new/menu.php"); ?>

        <!-- page content -->
        <div class="right_col" role="main">
          <div class="">
            <div class="page-title">
              <div class="title_left">
                <h3>Add New Number</h3>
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
                    <h2>Add New Number  </h2>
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
                    <input type="hidden" name="group_num_id" value="<?php if( isset($edit['GROUP_NUM_ID']) && $edit['GROUP_NUM_ID']){echo $this->webspice->encrypt_decrypt($edit['GROUP_NUM_ID'], 'encrypt');} ?>" />

                    <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Group Name</label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                      <select name="group_id" class="select2_single form-control" tabindex="-1">
                        <option>-- Select One --</option>
                          <?php
                            if($this->webspice->admin_verify()) {
                              $options = $this->db->query("SELECT * FROM group_data WHERE STATUS = 7")->result();
                            }
                            else {
                              $options = $this->db->query("SELECT * FROM group_data WHERE STATUS=7 AND CREATED_BY='".$this->webspice->get_user_id()."'")->result();
                            }
                          ?>
                        <?php foreach($options as $option) : ?>
                          <option value="<?php echo $option->GROUP_ID; ?>" <?php echo (isset($edit['GROUP_ID']) && $edit['GROUP_ID'] == $option->GROUP_ID) ? "selected" : ""; ?> ><?php echo $option->GROUP_NAME ?></option>
                        <?php endforeach; ?>
                      </select>
                      <span class="fred"><?php echo form_error('group_id'); ?></span>
                    </div>
                    </div>

                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Number<span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" name="number" id="" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo set_value('number', $edit['NUMBER']); ?>">
                          <span class="fred"><?php echo form_error('number'); ?></span>
                        </div>
                      </div>

                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Amount<span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" name="amount" id="" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo set_value('amount', $edit['AMOUNT']); ?>">
                          <span class="fred"><?php echo form_error('amount'); ?></span>
                        </div>
                      </div>

                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12">Service Type</label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <select name="number_type" class="form-control" tabindex="-1">
                            <option value="">-- Select One --</option>
                            <option value="1" <?php echo (isset($edit['NUMBER_TYPE']) && $edit['NUMBER_TYPE'] == "1") ? "selected" : ""; ?> >Prepaid</option>
                            <option value="2" <?php echo (isset($edit['NUMBER_TYPE']) && $edit['NUMBER_TYPE'] == "2") ? "selected" : ""; ?> >Postpaid</option>
                          </select>
                          <span class="fred"><?php echo form_error('number_type'); ?></span>
                        </div>
                      </div>

                      <div class="ln_solid"></div>
                      <div class="form-group">
                        <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                          <a href="<?php echo $url_prefix; ?>manage_group" class="btn btn-primary">Cancel</a>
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