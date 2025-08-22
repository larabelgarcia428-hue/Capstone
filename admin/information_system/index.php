</div>

<!-- jQuery and Bootstrap JS -->
<script src="/sms/plugins/jquery/jquery.min.js"></script>
<script src="/sms/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<div class="card card-outline card-primary">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title">C. INFORMATION SYSTEMS</h5>
        <?php if(isset($_SESSION['userdata']) && $_SESSION['userdata']['login_type'] == 1): ?>
        <?php if(isset($_SESSION['userdata']) && $_SESSION['userdata']['login_type'] == 1): ?>
        <?php if(isset($_SESSION['userdata']) && $_SESSION['userdata']['role'] == 1): ?>
        <div>
            <button class="btn btn-flat btn-success btn-sm" id="export_excel"><i class="fa fa-file-excel"></i> Export Excel</button>
            <button class="btn btn-flat btn-info btn-sm" id="import_excel_btn"><i class="fa fa-upload"></i> Import Excel</button>
            <button class="btn btn-flat btn-primary btn-sm" id="add_inventory"><i class="fa fa-plus"></i> Add Inventory Item</button>
            
        </div>
        <?php endif; ?>
        <?php endif; ?>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <div class="container-fluid">
        <!-- Import Excel Modal -->
        <div class="modal fade" id="importExcelModal" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <form id="importExcelForm" enctype="multipart/form-data">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Import Inventory from Excel</h5>
                            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="file">Select Excel File (.xlsx, .xls)</label>
                                <input type="file" name="file" id="file" class="form-control" accept=".xlsx,.xls" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-primary" type="submit">Import</button>
                            <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
            <table class="table table-bordered table-stripped">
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
                    $i = 1;
                    $qry = $conn->query("SELECT * FROM inventory_information_systems ORDER BY date_acquired DESC");
                    while($row = $qry->fetch_assoc()):
                    ?>
                        <tr>
                            <td class="text-center"><?php echo $row['qty'] ?></td>
                            <td><?php echo $row['equipment'] ?></td>
                            <td><?php echo $row['model'] ?></td>
                            <td><?php echo $row['serial_number'] ?></td>
                            <td><?php echo $row['status'] ?></td>
                            <td><?php echo $row['remarks'] ?></td>
                            <td><?php echo $row['operator'] ?></td>
                            <td><?php echo $row['ceis_rating'] ?? 'None' ?></td>
                            <td>
                                <?php if(isset($_SESSION['userdata']) && $_SESSION['userdata']['role'] == 2): ?>
                                    <button class="btn btn-sm btn-success print_inventory" data-id="<?php echo $row['id'] ?>"><i class="fa fa-print"></i> Print</button>
                                <?php else: ?>
                                    <button class="btn btn-sm btn-primary edit_inventory" data-id="<?php echo $row['id'] ?>">Edit</button>
                                    <button class="btn btn-sm btn-danger delete_inventory" data-id="<?php echo $row['id'] ?>">Delete</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Inventory Modal (Add/Edit) -->
<div class="modal fade" id="inventoryModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <form id="inventoryForm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Inventory Item </h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="inventory_id">
                    <div class="form-row">
                        <div class="form-group col-md-2">
                            <label for="qty">QTY</label>
                            <input type="number" name="qty" id="qty" class="form-control" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="equipment">Equipment</label>
                            <input type="text" name="equipment" id="equipment" class="form-control" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="model">Model</label>
                            <input type="text" name="model" id="model" class="form-control" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="serial_number">Serial Number</label>
                            <input type="text" name="serial_number" id="serial_number" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-3">
                            <label for="status">Status</label>
                            <input type="text" name="status" id="status" class="form-control" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="remarks">Remarks</label>
                            <input type="text" name="remarks" id="remarks" class="form-control">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="operator">Operator/Maintainer</label>
                            <input type="text" name="operator" id="operator" class="form-control">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="ceis_rating">CEIS Rating</label>
                            <input type="text" name="ceis_rating" id="ceis_rating" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary" type="submit">Save</button>
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>
<script>
$(document).ready(function(){
    // Print Inventory button (for staff)
    $('.print_inventory').click(function(){
        var id = $(this).data('id');
        var printWindow = window.open(_base_url_ + 'admin/return/print_inventory.php?id=' + id, '_blank');
        var printInterval = setInterval(function() {
            if (printWindow.document.readyState === 'complete') {
                clearInterval(printInterval);
                printWindow.print();
            }
        }, 500);
    });
    // Add Inventory button
    $('#add_inventory').click(function(){
        $('#inventoryForm')[0].reset();
        $('#inventory_id').val('');
        if ($('#inventoryForm input[name="table"]').length === 0) {
            $('<input>').attr({type: 'hidden', name: 'table', value: 'inventory_information_systems'}).appendTo('#inventoryForm');
        } else {
            $('#inventoryForm input[name="table"]').val('inventory_information_systems');
        }
        $('#inventoryModal').modal('show');
    });

    // Edit Inventory button
    $('.edit_inventory').click(function(){
        var id = $(this).data('id');
        $.ajax({
            url: _base_url_ + "classes/Master.php?f=get_inventory_item",
            method: "POST",
            data: {id: id, table: 'inventory_information_systems'},
            dataType: "json",
            success: function(resp){
                if(resp.status === 'success'){
                    var data = resp.data;
                    $('#inventory_id').val(data.id);
                    $('#qty').val(data.qty);
                    $('#equipment').val(data.equipment);
                    $('#model').val(data.model);
                    $('#serial_number').val(data.serial_number);
                    $('#status').val(data.status);
                    $('#remarks').val(data.remarks);
                    $('#operator').val(data.operator);
                    $('#ceis_rating').val(data.ceis_rating);
                    if ($('#inventoryForm input[name="table"]').length === 0) {
                        $('<input>').attr({type: 'hidden', name: 'table', value: 'inventory_information_systems'}).appendTo('#inventoryForm');
                    } else {
                        $('#inventoryForm input[name="table"]').val('inventory_information_systems');
                    }
                    $('#inventoryModal').modal('show');
                } else {
                    alert_toast("Failed to fetch item.", 'error');
                }
            }
        });
    });

    // Save Inventory (form submit)
    $('#inventoryForm').submit(function(e){
        e.preventDefault();
        start_loader();
        if ($('#inventoryForm input[name="table"]').length === 0) {
            $('<input>').attr({type: 'hidden', name: 'table', value: 'inventory_information_systems'}).appendTo('#inventoryForm');
        } else {
            $('#inventoryForm input[name="table"]').val('inventory_information_systems');
        }
        $.ajax({
            url: _base_url_ + "classes/Master.php?f=save_inventory_item",
            method: "POST",
            data: $(this).serialize(),
            dataType: "json",
            error: err => {
                console.log(err);
                alert_toast("An error occurred.", 'error');
                end_loader();
            },
            success: function(resp){
                if(resp.status === 'success'){
                    alert_toast("Inventory item saved successfully!", 'success');
                    location.reload();
                } else {
                    alert_toast("Failed to save item: " + (resp.msg || ''), 'error');
                    end_loader();
                }
            }
        });
    });

    // Delete Inventory button
    $('.delete_inventory').click(function(){
        if(confirm('Are you sure to delete this item?')){
            var id = $(this).data('id');
            start_loader();
            $.ajax({
                url: _base_url_ + "classes/Master.php?f=delete_inventory_item",
                method: "POST",
                data: {id: id, table: 'inventory_information_systems'},
                dataType: "json",
                success: function(resp){
                    if(resp.status === 'success'){
                        location.reload();
                    } else {
                        alert_toast("Failed to delete item.", 'error');
                        end_loader();
                    }
                }
            });
        }
    });
});
</script>