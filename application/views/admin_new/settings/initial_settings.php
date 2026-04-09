  <?php include(APPPATH."views/admin_new/header_form.php"); ?>
<?php include(APPPATH."views/admin_new/menu.php"); ?>

        <!-- page content -->
        <div class="right_col" role="main">
          <div class="">
            <div class="page-title">
              <div class="title_left">
                <h3>Software Settings</h3>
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
              <!-- flash message -->
              <?php include(APPPATH."views/admin_new/flash_message.php"); ?>
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Software Settings</h2>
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
                    <br />
                    <form id="demo-form2"  method="post" action=""  enctype="multipart/form-data" data-parsley-validate class="form-horizontal form-label-left">

                      <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                      <input type="hidden" name="settings_id" value="<?php if( isset($edit['SETTINGS_ID']) && $edit['SETTINGS_ID'] ){echo $this->webspice->encrypt_decrypt($edit['SETTINGS_ID'], 'encrypt');} ?>" />

                        <div class="form-group">
                          <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Level One Commission In Percent (%)<span class="required">*</span>
                          </label>
                          <div class="col-md-6 col-sm-6 col-xs-12">
                            <input type="text" id="first-name" name="level_one" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo set_value('level_one', $edit['LEVEL_ONE']); ?>">
                            <span class="fred"><?php echo form_error('level_one'); ?></span>
                          </div>
                        </div>

                        <div class="form-group">
                          <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Level Two Commission In Percent (%)<span class="required">*</span>
                          </label>
                          <div class="col-md-6 col-sm-6 col-xs-12">
                            <input type="text" id="first-name" name="level_two" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo set_value('level_two', $edit['LEVEL_TWO']); ?>">
                            <span class="fred"><?php echo form_error('level_two'); ?></span>
                          </div>
                        </div>

                        <div class="form-group">
                          <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Level Three Commission In Percent (%)<span class="required">*</span>
                          </label>
                          <div class="col-md-6 col-sm-6 col-xs-12">
                            <input type="text" id="first-name" name="level_three" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo set_value('level_three', $edit['LEVEL_THREE']); ?>">
                            <span class="fred"><?php echo form_error('level_three'); ?></span>
                          </div>
                        </div>

                        <div class="form-group">
                          <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Level Four Commission In Percent (%)<span class="required">*</span>
                          </label>
                          <div class="col-md-6 col-sm-6 col-xs-12">
                            <input type="text" id="first-name" name="level_four" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo set_value('level_four', $edit['LEVEL_FOUR']); ?>">
                            <span class="fred"><?php echo form_error('level_four'); ?></span>
                          </div>
                        </div>

                        <div class="form-group">
                          <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Level Five Commission In Percent (%)<span class="required">*</span>
                          </label>
                          <div class="col-md-6 col-sm-6 col-xs-12">
                            <input type="text" id="first-name" name="level_five" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo set_value('level_five', $edit['LEVEL_FIVE']); ?>">
                            <span class="fred"><?php echo form_error('level_five'); ?></span>
                          </div>
                        </div>

                        <div class="form-group">
                          <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Per Month Share Given In Percent (%)<span class="required">*</span>
                          </label>
                          <div class="col-md-6 col-sm-6 col-xs-12">
                            <input type="text" id="first-name" name="per_month_share_given" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo set_value('per_month_share_given', $edit['PER_MONTH_SHARE_GIVEN']); ?>">
                            <span class="fred"><?php echo form_error('per_month_share_given'); ?></span>
                          </div>
                        </div>

                        <div class="form-group">
                          <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Share Amount Mature Period In Days<span class="required">*</span>
                          </label>
                          <div class="col-md-6 col-sm-6 col-xs-12">
                            <input type="text" id="first-name" name="share_amount_mature" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo set_value('share_amount_mature', $edit['SHARE_AMOUNT_MATURE']); ?>">
                            <span class="fred"><?php echo form_error('share_amount_mature'); ?></span>
                          </div>
                        </div>

                        <div class="form-group">
                          <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Share Expired Period In Days<span class="required">*</span>
                          </label>
                          <div class="col-md-6 col-sm-6 col-xs-12">
                            <input type="text" id="first-name" name="share_expired" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo set_value('share_expired', $edit['SHARE_EXPIRED']); ?>">
                            <span class="fred"><?php echo form_error('share_expired'); ?></span>
                          </div>
                        </div>

                        <div class="form-group">
                          <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Joining Reffer Income In Percent (%)<span class="required">*</span>
                          </label>
                          <div class="col-md-6 col-sm-6 col-xs-12">
                            <input type="text" id="first-name" name="reffre_income" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo set_value('reffre_income', $edit['REFFER_INCOME']); ?>">
                            <span class="fred"><?php echo form_error('reffre_income'); ?></span>
                          </div>
                        </div>

                        <div class="form-group">
                          <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Minimum Investment Amount In USD<span class="required">*</span>
                          </label>
                          <div class="col-md-6 col-sm-6 col-xs-12">
                            <input type="text" id="first-name" name="minimum_investment" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo set_value('minimum_investment', $edit['MINIMUM_INVESTMENT']); ?>">
                            <span class="fred"><?php echo form_error('minimum_investment'); ?></span>
                          </div>
                        </div>

                        <div class="form-group">
                          <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Withdraw Charge For bKah Request<span class="required">*</span>
                          </label>
                          <div class="col-md-6 col-sm-6 col-xs-12">
                            <input type="text" id="first-name" name="withdraw_charge_bk" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo set_value('withdraw_charge_bk', $edit['WITHDRAW_CHARGE_BK']); ?>">
                            <span class="fred"><?php echo form_error('withdraw_charge_bk'); ?></span>
                          </div>
                        </div>

                        <div class="form-group">
                          <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Withdraw Charge For PM Request<span class="required">*</span>
                          </label>
                          <div class="col-md-6 col-sm-6 col-xs-12">
                            <input type="text" id="first-name" name="withdraw_charge_pm" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo set_value('withdraw_charge_pm', $edit['WITHDRAW_CHARGE_PM']); ?>">
                            <span class="fred"><?php echo form_error('withdraw_charge_pm'); ?></span>
                          </div>
                        </div>

                        <div class="ln_solid"></div>
                        <div class="form-group">
                          <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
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