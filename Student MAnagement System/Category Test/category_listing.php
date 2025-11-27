<?php include 'header.php'; ?>
<div class="container">
    <div class="ManagementSystem">
        <h1 class="form-title">Category Detail</h1>
        <div class="option-buttons">
            <div class="row">
                <div class="col-lg-8 col-md-8 col-sm-8">
                    <a href="bulk_category_edit.php" class="btn btn-orange"><i class="fa fa-plus-circle"></i> Bulk Editing</a>
                    <a href="#" class="btn btn-green" data-toggle="modal" data-target="#addCategoryModal"><i class="fa fa-plus-circle"></i> Add Category</a>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-4">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Search for...">
                        <span class="input-group-btn">
                            <button class="btn btn-search btn-green" type="button"><i class="fa fa-search fa-fw"></i> Search</button>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="user-detail">            
                <thead>
                    <tr>
                        <th><input type="checkbox" name="all-selected" value=""/></th>
                        <th>Category Id</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Parent Category</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><input type="checkbox" name="selected1" value=""/></td>
                        <td>22</td>
                        <td><h4 class="user-name">Shoes</h4></td>
                        <td>Active</td>
                        <td>Formal Shoes</td>
                        <td>
                            <div class="user-actions">
                                <a href="#" class="btn btn-orange" title="Edit" data-toggle="modal" data-target="#editCategoryModal" data-id="22" data-name="Shoes" data-status="Active" data-parent="Formal Shoes"><i class="fa fa-pencil"></i></a>
                                <a href="#" class="btn btn-orange" title="Delete"><i class="fa fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><input type="checkbox" name="selected1" value=""/></td>
                        <td>23</td>
                        <td><h4 class="user-name">Clothes</h4></td>
                        <td>Inactive</td>
                        <td>T-Shirts</td>
                        <td>
                            <div class="user-actions">
                                <a href="#" class="btn btn-orange" title="Edit" data-toggle="modal" data-target="#editCategoryModal" data-id="23" data-name="Clothes" data-status="Inactive" data-parent="T-Shirts"><i class="fa fa-pencil"></i></a>
                                <a href="#" class="btn btn-orange" title="Delete"><i class="fa fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><input type="checkbox" name="selected1" value=""/></td>
                        <td>25</td>
                        <td><h4 class="user-name">Software</h4></td>
                        <td>Active</td>
                        <td></td>
                        <td>
                            <div class="user-actions">
                                <a href="#" class="btn btn-orange" title="Edit" data-toggle="modal" data-target="#editCategoryModal" data-id="25" data-name="Software" data-status="Active" data-parent=""><i class="fa fa-pencil"></i></a>
                                <a href="#" class="btn btn-orange" title="Delete"><i class="fa fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="pager-navigation">
            <ul class="pagination">
                <li><a href="#">&laquo;</a></li>
                <li class="active"><a href="#">1</a></li>
                <li><a href="#">2</a></li>
                <li><a href="#">3</a></li>
                <li><a href="#">4</a></li>
                <li><a href="#">&raquo;</a></li>
            </ul>
        </div>
    </div>
</div>

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" role="dialog" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addCategoryModalLabel">Add Category</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addCategoryForm" method="post" action="add_category.php">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="categoryName">Category Name <span class="color-danger">*</span></label>
                        <input type="text" class="form-control" id="categoryName" name="category_name" required>
                    </div>
                    <div class="form-group">
                        <label for="categoryDetails">Category Details <span class="color-danger">*</span></label>
                        <textarea class="form-control" id="categoryDetails" name="category_details" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Status <span class="color-danger">*</span></label>
                        <div class="status_controls">
                            <label class="radio-inline">
                                <input name="status" value="Active" type="radio" required> Active
                            </label>
                            <label class="radio-inline">
                                <input name="status" value="Inactive" type="radio"> Inactive
                            </label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="parentCategory">Parent Category <span class="color-danger">*</span></label>
                        <select name="parent_category" class="form-control" required>
                            <option value="" selected>(please select a parent category)</option>
                            <option value="Formal Shoes">Formal Shoes</option>
                            <option value="T-Shirts">T-Shirts</option>
                            <option value="Software">Software</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <input type="submit" class="btn btn-primary" value="Add Category">
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" role="dialog" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editCategoryModalLabel">Edit Category</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editCategoryForm" method="post" action="edit_category.php">
                <div class="modal-body">
                    <input type="hidden" id="editCategoryId" name="category_id">
                    <div class="form-group">
                        <label for="editCategoryName">Category Name <span class="color-danger">*</span></label>
                        <input type="text" class="form-control" id="editCategoryName" name="category_name" required>
                    </div>
                    <div class="form-group">
                        <label>Status <span class="color-danger">*</span></label>
                        <div class="status_controls">
                            <label class="radio-inline">
                                <input name="status" id="editStatusActive" value="Active" type="radio" required> Active
                            </label>
                            <label class="radio-inline">
                                <input name="status" id="editStatusInactive" value="Inactive" type="radio"> Inactive
                            </label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="editParentCategory">Parent Category <span class="color-danger">*</span></label>
                        <select name="parent_category" id="editParentCategory" class="form-control" required>
                            <option value="" selected>(please select a parent category)</option>
                            <option value="Formal Shoes">Formal Shoes</option>
                            <option value="T-Shirts">T-Shirts</option>
                            <option value="Software">Software</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <input type="submit" class="btn btn-primary" value="Update Category">
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<script>
    // Populate edit modal with category data
    $('#editCategoryModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget); // Button that triggered the modal
        var id = button.data('id'); // Extract info from data-* attributes
        var name = button.data('name');
        var status = button.data('status');
        var parent = button.data('parent');

        var modal = $(this);
        modal.find('#editCategoryId').val(id);
        modal.find('#editCategoryName').val(name);
        modal.find('input[name="status"][value="' + status + '"]').prop('checked', true);
        modal.find('#editParentCategory').val(parent);
    });
</script>