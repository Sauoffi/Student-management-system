<?php include 'header.php'; ?>

<?php 

//print_r($_POST);

?>
<div class="container">
	<div class="ManagementSystem">
		<h1 class="form-title">Bulk Category Edit</h1>
		<div class="option-buttons">
		<div class="row">
			<div class="col-lg-8 col-md-8 col-sm-8">
			</div>
		</div>
		</div>
                <form action="" method="post">
		<div class="table-responsive">
			<table class="user-detail">			
				<thead>
					<tr>
						<th><input type="checkbox" name="all-selected" value=""/></th>
						<th>Category Id</th>
						<th>Name</th>
						<th>Status</th>
						<th>Parent Category</th>
					</tr>
				</thead>
				<tbody>
					<tr>
                                            <td><input type="checkbox" name="selected1" value=""/></td>
                                            <td>22</td>
                                            <td>
                                                <h4 class="user-name"><input type="category_name[1]"  value="Shoes"/></h4>
                                            </td>
                                            <td>
                                                <select name="status[1]">
                                                    <option>Active</option>
                                                    <option>Inactive</option>
                                                </select>
                                            </td>
                                            <td>
                                                <select name="child_cat_name[1]">
                                                    <option>Formal Shoes</option>
                                                </select>
                                                
                                            </td>
                                            
					</tr>
                                        
                                        <tr>
                                            <td><input type="checkbox" name="selected1" value=""/></td>
                                            <td>22</td>
                                            <td>
                                                <h4 class="user-name"><input type="text" name="category_name[2]"  value="Clothes"/></h4>
                                            </td>
                                            <td>
                                                <select name="status[2]">
                                                    <option>Active</option>
                                                    <option>Inactive</option>
                                                </select>
                                            </td>
                                            <td>
                                                <select name="child_cat_name[2]">
                                                    <option>T-Shirts</option>
                                                </select>
                                                
                                            </td>
                                            
					</tr>
                                        <tr>
                                            <td><input type="checkbox" name="selected1" value=""/></td>
                                            <td>22</td>
                                            <td>
                                                <h4 class="user-name"><input type="text" name="category_name[3]"  value="Software"/></h4>
                                            </td>
                                            <td>
                                                <select name="status[1]">
                                                    <option>Active</option>
                                                    <option>Inactive</option>
                                                </select>
                                            </td>
                                            <td>
                                                <!--<input type="child_cat_name[1]"  value="T-Shirts"/>-->
                                                
                                            </td>
                                            
					</tr>
                                        
                                        
				</tbody>
			</table>
		</div>
		<div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="action-button">
                                        <input type="submit" class="btn btn-green submit-form" value="Submit"/>
                                </div>
                        </div>
                </div>
                </form>
	</div>
</div>
<?php // include 'footer.php'; ?>