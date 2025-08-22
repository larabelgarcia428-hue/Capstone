</div>

<!-- jQuery and Bootstrap JS -->
<script src="/sms/plugins/jquery/jquery.min.js"></script>
<script src="/sms/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<div class="card card-outline card-primary">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title">Recapitulation</h5>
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
    <!-- Removed duplicate modal and script code for inventory form -->
        <table class="table table-bordered table-stripped">
            <thead>
                <tr>
                    <th>Section Name</th>
                    <th>QTY</th>
                    <th>OPNL</th>
                    <th>NON-OPNL</th>
                    <th>TOTAL</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    $qry = $conn->query("SELECT * FROM inventory_sales ORDER BY date_acquired DESC");
                if($qry->num_rows > 0) {
                    while($row = $qry->fetch_assoc()) {
                        $opnl = isset($row['opnl']) ? $row['opnl'] : '';
                        $non_opnl = isset($row['non_opnl']) ? $row['non_opnl'] : '';
                        $total = (is_numeric($opnl) && is_numeric($non_opnl)) ? ($opnl + $non_opnl) : '';
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['section_name'] ?? '') ?></td>
                        <td class="text-center"><?php echo $row['qty'] ?></td>
                        <td><?php echo $opnl ?></td>
                        <td><?php echo $non_opnl ?></td>
                        <td class="total-cell"><?php echo $total ?></td>
                        <td>
                            <?php if(isset($_SESSION['userdata']) && $_SESSION['userdata']['role'] == 2): ?>
                                <button class="btn btn-sm btn-success print_inventory" data-id="<?php echo $row['id'] ?>"><i class="fa fa-print"></i> Print</button>
                            <?php else: ?>
                                <button class="btn btn-sm btn-primary edit_inventory" data-id="<?php echo $row['id'] ?>">Edit</button>
                                <button class="btn btn-sm btn-danger delete_inventory" data-id="<?php echo $row['id'] ?>">Delete</button>
                                <button class="btn btn-sm btn-info print_inventory" data-id="<?php echo $row['id'] ?>"><i class="fa fa-print"></i> Print</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php } 
                } else { ?>
                    <tr>
                        <td colspan="6" class="text-center">No data available in table</td>
                    </tr>
                <?php } ?>
            </tbody>
            <tfoot>
    <tr>
        <th colspan="4" class="text-right">Grand Total:</th>
        <th id="grand_total"></th>
        <th></th>
    </tr>
</tfoot>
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
                    <h5 class="modal-title">Add Inventory Item</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="inventory_id">
                    <!-- Hidden required fields for backend compatibility -->
                    <input type="hidden" name="equipment" id="equipment" value="Default Equipment">
                    <input type="hidden" name="model" id="model" value="N/A">
                    <input type="hidden" name="serial_number" id="serial_number" value="N/A">
                    <input type="hidden" name="status" id="status" value="N/A">
                    <input type="hidden" name="remarks" id="remarks" value="N/A">
                    <input type="hidden" name="operator" id="operator" value="N/A">
                    <input type="hidden" name="ceis_rating" id="ceis_rating" value="N/A">
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="section_name">Section Name</label>
                            <select name="section_name" id="section_name" class="form-control" required>
                                <option value="">Select Section</option>
                                <option value="A.1  HARRIS RADIO">A.1  HARRIS RADIO</option>
                                <option value="A.2  FIXED COMMUNICATION">A.2  FIXED COMMUNICATION</option>
                                <option value="B.  ELECTRONIC SET">B.  ELECTRONIC SET</option>
                                <option value="C.  INFORMATION SYSTEM">C.  INFORMATION SYSTEM</option>
                                <option value="D.  Firearms">D.  Firearms</option>
                                
                            </select>
                        </div>
                        <div class="form-group col-md-2">
                            <label for="qty">QTY</label>
                            <input type="number" name="qty" id="qty" class="form-control" required>
                        </div>
                        <div class="form-group col-md-2">
                            <label for="opnl">OPNL</label>
                            <input type="number" name="opnl" id="opnl" class="form-control">
                        </div>
                        <div class="form-group col-md-2">
                            <label for="non_opnl">NON-OPNL</label>
                            <input type="number" name="non_opnl" id="non_opnl" class="form-control">
                        </div>
                        <div class="form-group col-md-2">
                            <label for="total">TOTAL</label>
                            <input type="number" name="total" id="total" class="form-control" readonly>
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
    // Add Inventory button
    $('#add_inventory').click(function(){
        $('#inventoryForm')[0].reset();
        $('#inventory_id').val('');
        // Always set equipment field to a valid value
        $('#equipment').val('Default Equipment');
        if ($('#inventoryForm input[name="table"]').length === 0) {
            $('<input>').attr({type: 'hidden', name: 'table', value: 'inventory_sales'}).appendTo('#inventoryForm');
        } else {
            $('#inventoryForm input[name="table"]').val('inventory_sales');
        }
        $('#inventoryModal').modal('show');
    });

    // Edit Inventory button
    $('.edit_inventory').click(function(){
        var id = $(this).data('id');
        $.ajax({
            url: _base_url_ + "classes/Master.php?f=get_inventory_item",
            method: "POST",
            data: {id: id, table: 'inventory_sales'},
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
                    // Set table name for Sales
                    if ($('#inventoryForm input[name="table"]').length === 0) {
                        $('<input>').attr({type: 'hidden', name: 'table', value: 'inventory_sales'}).appendTo('#inventoryForm');
                    } else {
                        $('#inventoryForm input[name="table"]').val('inventory_sales');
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
        // Ensure table name is set
        if ($('#inventoryForm input[name="table"]').length === 0) {
            $('<input>').attr({type: 'hidden', name: 'table', value: 'inventory_sales'}).appendTo('#inventoryForm');
        } else {
            $('#inventoryForm input[name="table"]').val('inventory_sales');
        }
    // Ensure opnl, non_opnl, and total are not blank
    if (!$('#opnl').val()) $('#opnl').val(0);
    if (!$('#non_opnl').val()) $('#non_opnl').val(0);
    if (!$('#total').val()) $('#total').val(0);
    // Ensure section_name is the readable label
    // Remove any hidden input named section_name (if exists)
    $('#inventoryForm input[name="section_name"]').remove();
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
                data: {id: id, table: 'inventory_sales'},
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

    // Mapping from label to table name
    var sectionTableMap = {
        'A.1  HARRIS RADIO': 'inventory_harris_radio',
        'A.2  FIXED COMMUNICATION': 'inventory_fixed_communication',
        'B.  ELECTRONIC SET': 'inventory_electronics',
        'C.  INFORMATION SYSTEM': 'inventory_information_systems',
        'D.  Firearms': 'inventory_firearms'
    };

    // Auto-calculate TOTAL
    $('#opnl, #non_opnl').on('input', function() {
        var opnl = parseInt($('#opnl').val()) || 0;
        var non_opnl = parseInt($('#non_opnl').val()) || 0;
        $('#total').val(opnl + non_opnl);
    });

    // Auto-fill fields when section changes
    $('#section_name').change(function() {
        var sectionLabel = $(this).val();
        var tableName = sectionTableMap[sectionLabel] || '';
        if(tableName) {
            $.ajax({
                url: _base_url_ + 'classes/Master.php?f=get_section_counts',
                method: 'POST',
                data: {table: tableName},
                dataType: 'json',
                success: function(resp) {
                    if(resp.status === 'success') {
                        $('#qty').val(resp.qty);
                        $('#opnl').val(resp.opnl);
                        $('#non_opnl').val(resp.non_opnl);
                        $('#total').val(resp.total);
                    } else {
                        $('#qty').val('');
                        $('#opnl').val('');
                        $('#non_opnl').val('');
                        $('#total').val('');
                    }
                },
                error: function() {
                    $('#qty').val('');
                    $('#opnl').val('');
                    $('#non_opnl').val('');
                    $('#total').val('');
                }
            });
        } else {
            $('#qty').val('');
            $('#opnl').val('');
            $('#non_opnl').val('');
            $('#total').val('');
        }
    });

    // Calculate and display grand total
    function updateGrandTotal() {
        var sum = 0;
        $('.total-cell').each(function(){
            var val = parseInt($(this).text()) || 0;
            sum += val;
        });
        $('#grand_total').text(sum);
    }
    updateGrandTotal();
    // Recalculate grand total after any AJAX reload
    $(document).ajaxComplete(function(){
        updateGrandTotal();
    });
    // Print button for staff
    $(document).on('click', '.print_inventory', function(){
        var id = $(this).data('id');
        var printWindow = window.open(_base_url_ + 'admin/sales/print_inventory.php?id=' + id, '_blank');
        var printInterval = setInterval(function() {
            if (printWindow.document.readyState === 'complete') {
                clearInterval(printInterval);
                printWindow.print();
            }
        }, 500);
    });
    // Ensure loader ends on AJAX error
    $(document).ajaxError(function() { end_loader(); });
});
</script>