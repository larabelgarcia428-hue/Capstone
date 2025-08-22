<?php
require_once '../../config.php';
$bo_id = isset($_GET['id']) ? $_GET['id'] : '';
// Handle add/edit/delete logic here as needed
?>
<div class="card card-outline card-primary">
    <div class="card-header">
        <h4 class="card-title"><?php echo $bo_id ? 'Edit Back Order' : 'Add Back Order'; ?></h4>
    </div>
    <div class="card-body">
        <form id="bo-form">
            <input type="hidden" name="id" value="<?php echo $bo_id; ?>">
            <div class="form-group row">
                <label for="supplier_id" class="col-sm-2 col-form-label">Supplier</label>
                <div class="col-sm-10">
                    <select name="supplier_id" id="supplier_id" class="form-control form-control-sm" required>
                        <option value="">Select Supplier</option>
                        <?php
                        $suppliers = $conn->query("SELECT id, name FROM supplier_list ORDER BY name ASC");
                        while($row = $suppliers->fetch_assoc()):
                        ?>
                        <option value="<?php echo $row['id']; ?>" <?php if(isset($bo_id) && $bo_id && isset($bo_res) && $bo_res['supplier_id'] == $row['id']) echo 'selected'; ?>><?php echo htmlspecialchars($row['name']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
            <div class="container-fluid">
                <table class="table table-bordered table-striped" id="bo-list">
                    <thead>
                        <tr>
                            <th>QTY</th>
                            <th>EQMT</th>
                            <th>MODEL</th>
                            <th>SERIAL NR</th>
                            <th>STATUS</th>
                            <th>REMARKS</th>
                            <th>OPERATOR/MAINTAINER</th>
                            <th>CEIS RATING</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if($bo_id) {
                            $items_q = $conn->query("SELECT * FROM bo_items WHERE bo_id = '{$bo_id}'");
                            while($item = $items_q->fetch_assoc()):
                        ?>
                        <tr data-id="<?php echo $item['id']; ?>">
                            <td><input type="number" name="quantity[<?php echo $item['id']; ?>]" value="<?php echo $item['quantity']; ?>" class="form-control form-control-sm" min="0" step="any"></td>
                            <td><input type="text" name="eqmt[<?php echo $item['id']; ?>]" value="<?php echo $item['eqmt'] ?? ''; ?>" class="form-control form-control-sm"></td>
                            <td><input type="text" name="model[<?php echo $item['id']; ?>]" value="<?php echo $item['model'] ?? ''; ?>" class="form-control form-control-sm"></td>
                            <td><input type="text" name="serial_nr[<?php echo $item['id']; ?>]" value="<?php echo $item['serial_nr'] ?? ''; ?>" class="form-control form-control-sm"></td>
                            <td><input type="text" name="status[<?php echo $item['id']; ?>]" value="<?php echo $item['status'] ?? ''; ?>" class="form-control form-control-sm"></td>
                            <td><input type="text" name="remarks[<?php echo $item['id']; ?>]" value="<?php echo $item['remarks'] ?? ''; ?>" class="form-control form-control-sm"></td>
                            <td><input type="text" name="operator[<?php echo $item['id']; ?>]" value="<?php echo $item['operator'] ?? ''; ?>" class="form-control form-control-sm"></td>
                            <td><input type="text" name="ceis_rating[<?php echo $item['id']; ?>]" value="<?php echo $item['ceis_rating'] ?? ''; ?>" class="form-control form-control-sm"></td>
                            <td>
                                <button type="button" class="btn btn-danger btn-sm delete-row" data-id="<?php echo $item['id']; ?>"><i class="fa fa-trash"></i></button>
                            </td>
                        </tr>
                        <?php endwhile; } ?>
                    </tbody>
                </table>
                <button type="button" class="btn btn-success btn-sm" id="add-row"><i class="fa fa-plus"></i> Add Row</button>
            </div>
            <div class="text-center mt-3">
                <button class="btn btn-primary" type="submit">Save</button>
                <a class="btn btn-dark" href="<?php echo base_url.'/admin?page=back_order' ?>">Cancel</a>
            </div>
        </form>
    </div>
</div>
<script>
$(function(){
    // Add new row
    $('#add-row').click(function(){
        var row = `<tr>
            <td><input type="number" name="quantity[]" class="form-control form-control-sm" step="any" inputmode="decimal" autocomplete="on"></td>
            <td><input type="text" name="eqmt[]" class="form-control form-control-sm"></td>
            <td><input type="text" name="model[]" class="form-control form-control-sm"></td>
            <td><input type="text" name="serial_nr[]" class="form-control form-control-sm"></td>
            <td><input type="text" name="status[]" class="form-control form-control-sm"></td>
            <td><input type="text" name="remarks[]" class="form-control form-control-sm"></td>
            <td><input type="text" name="operator[]" class="form-control form-control-sm"></td>
            <td><input type="text" name="ceis_rating[]" class="form-control form-control-sm"></td>
            <td><button type="button" class="btn btn-danger btn-sm delete-row"><i class="fa fa-trash"></i></button></td>
        </tr>`;
        $('#bo-list tbody').append(row);
    });

    // Delete row (from DOM or DB)
    $(document).on('click','.delete-row',function(){
        var tr = $(this).closest('tr');
        var id = $(this).data('id');
        if(id){ // Existing row in DB
            if(confirm('Delete this item?')){
                $.ajax({
                    url: _base_url_ + "classes/Master.php?f=delete_bo_item",
                    method: "POST",
                    data: {id: id},
                    dataType: "json",
                    success: function(resp){
                        if(resp.status == 'success'){
                            tr.remove();
                        }else{
                            alert_toast('Failed to delete item.','error');
                        }
                    },
                    error: function(){ alert_toast('Error deleting item.','error'); }
                });
            }
        }else{
            tr.remove();
        }
    });

    // Save form (add/edit)
    $('#bo-form').submit(function(e){
        e.preventDefault();
        var _this = $(this);
        start_loader();
        $.ajax({
            url: _base_url_ + "classes/Master.php?f=save_bo",
            data: _this.serialize(),
            method: 'POST',
            dataType: 'json',
            error: function(xhr, status, err) {
                alert_toast("An error occurred.", 'error');
                end_loader();
            },
            success: function(resp){
                if(resp.status == 'success'){
                    alert_toast("Back Order saved successfully!", 'success');
                    setTimeout(function(){
                        location.href = _base_url_ + "admin/?page=back_order";
                    }, 1000);
                } else {
                    alert_toast(resp.msg || "An error occurred.", 'error');
                    end_loader();
                }
            }
        });
    });
});
</script>
