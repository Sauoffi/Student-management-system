<?php include 'header.php'; ?>
<div class="container">
    <div class="ManagementSystem">
        <h1 class="form-title">Student Management System</h1>
        <form id="sample" method="post" action="">
            <span id="Success"></span>
            <div class="row">
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 pull-right">
                    <div class="profile-pic">
                        <div class="form-group">
                            <label>Upload Image</label>
                            <img id='img-upload' src="images/user.png"/>
                            <div class="input-group">
                                <span class="input-group-btn">
                                    <span class="btn btn-default btn-file">
                                        Browse… <input type="file" id="imgInp">
                                    </span>
                                </span>
                                <input type="text" class="form-control" readonly>
                            </div>
                            
                            <div class="form-group">
                                <label>Upload Documents</label>
                                <div class="box">
                                    <input type="file" name="file" id="file-1" class="inputfile inputfile-1" data-multiple-caption="{count} files selected"/>
                                    <label for="file-1"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="17" viewBox="0 0 20 17"><path d="M10 0l-5.2 4.9h3.3v5.1h3.8v-5.1h3.3l-5.2-4.9zm9.3 11.5l-3.2-2.1h-2l3.4 2.6h-3.5c-.1 0-.2.1-.2.1l-.8 2.3h-6l-.8-2.2c-.1-.1-.1-.2-.2-.2h-3.6l3.4-2.6h-2l-3.2 2.1c-.4.3-.7 1-.6 1.5l.6 3.1c.1.5.7.9 1.2.9h16.3c.6 0 1.1-.4 1.3-.9l.6-3.1c.1-.5-.2-1.2-.7-1.5z"/></svg> <span>Choose a file&hellip;</span></label>
                                </div>
                            </div>						
                        </div>
                    </div>	
                </div>
                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="form-group">
                                <label>First Name <span class="color-danger">*</span></label>
                                <input type="text" class="form-control" id="first_name" name="first_name" data-rule-firstname="true" value=""/>
                                <div id="firstName-error" class="alert"></div>
                            </div>
                        </div>						
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="form-group">
                                <label>Last Name <span class="color-danger">*</span></label>
                                <input type="text" class="form-control" id="last_name" name="last_name" data-rule-lastname="true" value=""/>
                                <div id="lastName-error" class="alert"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="form-group">
                                <label>Date of Birth <span class="color-danger">*</span></label>
                                <input placeholder="DD/MM/YYYY" type="text" class="form-control" id="date1" name="date" value="" data-rule-requiredmmddyy="true"/>	
                                <div id="date-error" class="alert"></div>								
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="form-group">
                                <label>Email <span class="color-danger">*</span></label>
                                <input type="text" id="email" name="email" class="form-control" value="" data-rule-email="true"/>
                                <div id="email-error" class="alert"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="form-group">
                                <label>Password <span class="color-danger">*</span></label>
                                <input type="password" class="form-control" id="password" name="password" value="" data-rule-passwd="true"/>
                                <div id="password-error" class="alert"></div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="form-group">
                                <label>Confirm Password <span class="color-danger">*</span></label>
                                <input type="password" name="confirm_password" class="form-control" value=""/>
                                <div id="confirm-password-error" class="alert"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="form-group">
                                <label>Mobile Number <span class="color-danger">*</span></label>
                                <input type="text" id="contact_no" name="contact_no" value="" class="form-control" />
                                <div id="contact-error" class="alert"></div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="form-group">
                                <label>Gender <span class="color-danger">*</span></label>
                                <div class="gender_controls">
                                    <label class="radio-inline" for="gender-0">
                                      <input name="gender" id="gender-0" value="Male" type="radio" checked="checked">
                                      Male
                                    </label>
                                    <label class="radio-inline" for="gender-1">
                                      <input name="gender" id="gender-1" value="Female" type="radio" >
                                      Female
                                    </label>
                                  </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="form-group">
                                <label>Address <span class="color-danger">*</span></label>
                                <textarea class="form-control" id="address_line1" name="address_line1" value=""></textarea>
                                <div id="address-error" class="alert"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="form-group">
                                <label>City <span class="color-danger">*</span></label>
                                <input type="text" name="city" id="city" class="form-control" value="" />
                                <div id="city-error" class="alert"></div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="form-group">
                                <label>Zip Code<span class="color-danger">*</span></label>
                                <input type="text" name="pincode" id="pincode" class="form-control" value="" />
                                <div id="pincode-error" class="alert"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="form-group">
                                <label>State <span class="color-danger">*</span></label>
                                <input type="text" name="state" id="state" class="form-control" value="" />
                                <div id="state-error" class="alert"></div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="form-group">
                                <label>Country <span class="color-danger">*</span></label>
                                <select name="country" class="form-control" >
                                    <option value="" selected="">(please select a country)</option>
                                    <option value="AF">Afghanistan </option>
                                    <option value="AL">Albania </option>
                                    <option value="DZ">Algeria </option>
                                </select>
                                <div id="country-error" class="alert"></div>
                            </div>
                        </div>						
                    </div>	
                    <div class="row">						
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="form-group">
                                <label>Hobbies <span class="color-danger">*</span></label>
                                <div class="controls" id="hobbies">
                                    <label class="checkbox-inline"><input type="checkbox" value="drawing">Drawing</label>
                                    <label class="checkbox-inline"><input type="checkbox" value="singing">Singing</label>
                                    <label class="checkbox-inline"><input type="checkbox" value="dancing">Dancing</label>
                                    <label class="checkbox-inline"><input type="checkbox" value="sketching">Sketching</label>
                                    <label class="checkbox-inline"><input type="checkbox" value="others">Others</label>
                                </div>
                                <div id="hobby-error" class="alert"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="form-group">
                                <label>Courses Applied for <span class="color-danger">*</span></label>
                                <div class="controls" id="courses">
                                    <label class="radio-inline" for="course-0">
                                      <input name="course" id="course-0" value="bca" type="radio">
                                      BCA
                                    </label>
                                    <label class="radio-inline" for="course-1">
                                      <input name="course" id="course-1" value="bcom" type="radio">
                                      B.COM
                                    </label>
                                    <label class="radio-inline" for="course-2">
                                      <input name="course" id="course-2" value="bsc" type="radio">
                                      B.Sc
                                    </label>
                                    <label class="radio-inline" for="course-3">
                                      <input name="course" id="course-3" value="ba" type="radio">
                                      B.A
                                    </label>
                                </div>
                                <div id="course-error" class="alert"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="action-button">
                                <input type="submit" class="btn btn-green submit-form" value="Submit"/>
                                <input type="reset" class="btn btn-orange" value="Reset"/>
                            </div>
                        </div>
                    </div>
                </div>				
            </div>
        </form>
    </div>
</div>
<?php include 'footer.php'; ?>