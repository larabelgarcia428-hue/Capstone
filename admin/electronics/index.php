</div>

<!-- jQuery and Bootstrap JS -->
<script src="/sms/plugins/jquery/jquery.min.js"></script>
<script src="/sms/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<div class="card card-outline card-primary">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title">B. Electronics</h5>
        <?php if(isset($_SESSION['userdata']) && $_SESSION['userdata']['role'] == 1): ?>
            <div>
                <button class="btn btn-flat btn-success btn-sm" id="export_excel"><i class="fa fa-file-excel"></i> Export Excel</button>
                <button class="btn btn-flat btn-info btn-sm" id="import_excel_btn"><i class="fa fa-upload"></i> Import Excel</button>
                <button class="btn btn-flat btn-primary btn-sm" id="add_inventory"><i class="fa fa-plus"></i> Add Inventory Item</button>
                
            </div>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <div class="container-fluid">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="/sms/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="/sms/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
    <!-- DataTables JS -->
    <script src="/sms/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="/sms/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="/sms/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="/sms/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script src="/sms/plugins/jszip/jszip.min.js"></script>
    <script src="/sms/plugins/pdfmake/pdfmake.min.js"></script>
    <script src="/sms/plugins/pdfmake/vfs_fonts.js"></script>
    <script src="/sms/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
    <script src="/sms/plugins/datatables-buttons/js/buttons.print.min.js"></script>
    <script src="/sms/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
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
                    $qry = $conn->query("SELECT * FROM inventory_electronics ORDER BY date_acquired DESC");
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
        <script>
        // Delete All Inventory Handler
        $('#delete_all_inventory').click(function(){
            if(confirm('Are you sure you want to delete ALL inventory records? This action cannot be undone.')){
                start_loader();
                $.ajax({
                    url: _base_url_ + 'classes/Master.php?f=delete_all_inventory',
                    method: 'POST',
                    data: {table: 'inventory_electronics'},
                    dataType: 'json',
                    success: function(resp){
                        if(resp.status === 'success'){
                            alert_toast('All inventory records deleted!', 'success');
                            location.reload();
                        } else {
                            alert_toast('Delete all failed: ' + (resp.msg || ''), 'error');
                            end_loader();
                        }
                    },
                    error: function(){
                        alert_toast('An error occurred during delete all.', 'error');
                        end_loader();
                    }
                });
            }
        });
        // Excel Export Handler
        $('#export_excel').click(function(){
            window.location = _base_url_ + 'classes/Master.php?f=export_inventory_excel&table=inventory_electronics';
        });
        // Show Import Excel modal
        $('#import_excel_btn').click(function(){
            $('#importExcelForm')[0].reset();
            $('#importExcelModal').modal('show');
        });
        // Handle Import Excel form submit
        $('#importExcelForm').submit(function(e){
            e.preventDefault();
            var formData = new FormData(this);
            formData.append('table', 'inventory_electronics');
            start_loader();
            $.ajax({
                url: _base_url_ + 'classes/Master.php?f=import_inventory_excel',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(resp){
                    if(resp.status === 'success'){
                        alert_toast('Inventory imported successfully!', 'success');
                        location.reload();
                    } else {
                        alert_toast('Import failed: ' + (resp.msg || ''), 'error');
                        end_loader();
                    }
                },
                error: function(){
                    alert_toast('An error occurred during import.', 'error');
                    end_loader();
                }
            });
        });
        $(document).ready(function(){
    // Print Inventory button (for staff)
    $('.print_inventory').click(function(){
        var id = $(this).data('id');
        var printWindow = window.open(_base_url_ + 'admin/back_order/print_inventory.php?id=' + id, '_blank');
        // Wait for the new window to load, then trigger print
        var printInterval = setInterval(function() {
            if (printWindow.document.readyState === 'complete') {
                clearInterval(printInterval);
                printWindow.print();
            }
        }, 500);
    });
            $('#add_inventory').click(function(){
                $('#inventoryForm')[0].reset();
                $('#inventory_id').val('');
                // Set table name for back_order
                if ($('#inventoryForm input[name="table"]').length === 0) {
                    $('<input>').attr({type: 'hidden', name: 'table', value: 'inventory_electronics'}).appendTo('#inventoryForm');
                } else {
                    $('#inventoryForm input[name="table"]').val('inventory_electronics');
                }
                $('#inventoryModal').modal('show');
            });
            $('.edit_inventory').click(function(){
                var id = $(this).data('id');
                $.ajax({
                    url: _base_url_ + "classes/Master.php?f=get_inventory_item",
                    method: "POST",
                    data: {id: id, table: 'inventory_electronics'},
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
                            // Set table name for back_order
                            if ($('#inventoryForm input[name="table"]').length === 0) {
                                $('<input>').attr({type: 'hidden', name: 'table', value: 'inventory_electronics'}).appendTo('#inventoryForm');
                            } else {
                                $('#inventoryForm input[name="table"]').val('inventory_electronics');
                            }
                            $('#inventoryModal').modal('show');
                        } else {
                            alert_toast("Failed to fetch item.", 'error');
                        }
                    }
                });
            });
            $('#inventoryForm').submit(function(e){
                e.preventDefault();
                start_loader();
                // Ensure table name is set
                if ($('#inventoryForm input[name="table"]').length === 0) {
                    $('<input>').attr({type: 'hidden', name: 'table', value: 'inventory_electronics'}).appendTo('#inventoryForm');
                } else {
                    $('#inventoryForm input[name="table"]').val('inventory_electronics');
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
            $('.delete_inventory').click(function(){
                if(confirm('Are you sure to delete this item?')){
                    var id = $(this).data('id');
                    start_loader();
                    $.ajax({
                        url: _base_url_ + "classes/Master.php?f=delete_inventory_item",
                        method: "POST",
                        data: {id: id, table: 'inventory_electronics'},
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
                            <label for="equipment">EQMT</label>
                            <input type="text" name="equipment" id="equipment" class="form-control" required>
                        </div>
                        <div class="form-group col-md-2">
                            <label for="model">MODEL</label>
                            <input type="text" name="model" id="model" class="form-control">
                        </div>
                        <div class="form-group col-md-2">
                            <label for="serial_number">SERIAL NR</label>
                            <input type="text" name="serial_number" id="serial_number" class="form-control">
                        </div>
                        <div class="form-group col-md-2">
                            <label for="status">STATUS</label>
                            <input type="text" name="status" id="status" class="form-control">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="remarks">REMARKS</label>
                            <input type="text" name="remarks" id="remarks" class="form-control">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="operator">OPERATOR/MAINTAINER</label>
                            <input type="text" name="operator" id="operator" class="form-control">
                        </div>
                        <div class="form-group col-md-2">
                            <label for="ceis_rating">CEIS RATING</label>
                            <select name="ceis_rating" id="ceis_rating" class="form-control">
                                <option value="None">None</option>
                                <option value="CEIS SEM">CEIS SEM</option>
                            </select>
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
