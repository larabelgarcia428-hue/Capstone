<?php 
$qry = $conn->query("SELECT b.*,s.name as supplier,p.po_code FROM back_order_list b inner join supplier_list s on b.supplier_id = s.id inner join purchase_order_list p on b.po_id = p.id  where b.id = '{$_GET['id']}'");
if($qry->num_rows >0){
    foreach($qry->fetch_array() as $k => $v){
        $$k = $v;
    }
}
?>
<div class="card card-outline card-primary">
    <div class="card-header text-center">
        <div>
            <strong>COMBAT SUPPORT BRIGADE</strong><br>
            <strong>HEADQUARTERS ASSAULT ARMOR BATTALION</strong><br>
            MBAA, Brgy Cabatangan, Zamboanga City
        </div>
        <div class="mt-2">
            HAABN6 12 June 2025
        </div>
        <div class="mt-2">
            <h4 class="mb-0">CEIS MONTHLY REPORT</h4>
            <small>(For June 2025)</small>
        </div>
        <div class="mt-3 text-left">
            <strong>A.1 HARRIS RADIOS</strong>
        </div>
    </div>
    <div class="card-body" id="print_out">
        <div class="container-fluid">
            <table class="table table-striped table-bordered" id="list">
                <colgroup>
                    <col width="5%">
                    <col width="15%">
                    <col width="15%">
                    <col width="15%">
                    <col width="10%">
                    <col width="15%">
                    <col width="15%">
                    <col width="10%">
                </colgroup>
                <thead>
                    <tr class="text-light bg-navy">
                        <th class="text-center py-1 px-2">QTY</th>
                        <th class="text-center py-1 px-2">EQMT</th>
                        <th class="text-center py-1 px-2">MODEL/DESCRIPTION</th>
                        <th class="text-center py-1 px-2">UNIT</th>
                        <th class="text-center py-1 px-2">PRICE</th>
                        <th class="text-center py-1 px-2">TOTAL</th>
                        <th class="text-center py-1 px-2">OPERATOR/MAINTAINER</th>
                        <th class="text-center py-1 px-2">CEIS RATING</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Use LEFT JOIN to ensure items always show, even if missing in item_list
                    $qry = $conn->query("SELECT b.*, i.name, i.description FROM `bo_items` b LEFT JOIN item_list i ON b.item_id = i.id WHERE b.bo_id = '{$id}'");
                    while($row = $qry->fetch_assoc()):
                    ?>
                    <tr>
                        <td class="py-1 px-2 text-center"><?php echo isset($row['quantity']) ? number_format($row['quantity'],2) : 'N/A' ?></td>
                        <td class="py-1 px-2 text-center"><?php echo !empty($row['name']) ? $row['name'] : 'Unknown Item' ?></td>
                        <td class="py-1 px-2 text-center"><?php echo !empty($row['description']) ? $row['description'] : 'N/A' ?></td>
                        <td class="py-1 px-2 text-center"><?php echo isset($row['unit']) ? $row['unit'] : 'N/A' ?></td>
                        <td class="py-1 px-2 text-center"><?php echo isset($row['price']) ? number_format($row['price'],2) : 'N/A' ?></td>
                        <td class="py-1 px-2 text-center"><?php echo isset($row['total']) ? number_format($row['total'],2) : 'N/A' ?></td>
                        <td class="py-1 px-2 text-center">N/A</td>
                        <td class="py-1 px-2 text-center">N/A</td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer py-1 text-center">
        <button class="btn btn-flat btn-success" type="button" id="print">Print</button>
        <a class="btn btn-flat btn-dark" href="<?php echo base_url.'/admin?page=back_order' ?>">Back To List</a>
    </div>
</div>
<table id="clone_list" class="d-none">
    <tr>
        <td class="py-1 px-2 text-center">
            <button class="btn btn-outline-danger btn-sm rem_row" type="button"><i class="fa fa-times"></i></button>
        </td>
        <td class="py-1 px-2 text-center qty">
            <span class="visible"></span>
            <input type="hidden" name="item_id[]">
            <input type="hidden" name="unit[]">
            <input type="hidden" name="qty[]">
            <input type="hidden" name="price[]">
            <input type="hidden" name="total[]">
        </td>
        <td class="py-1 px-2 text-center unit">
        </td>
        <td class="py-1 px-2 item">
        </td>
        <td class="py-1 px-2 text-right cost">
        </td>
        <td class="py-1 px-2 text-right total">
        </td>
    </tr>
</table>
<script>
    $(function(){
        $('#print').click(function(){
            start_loader()
            var _el = $('<div>')
            var _head = $('head').clone()
                _head.find('title').text("Purchase Order Details - Print View")
            var p = $('#print_out').clone()
            p.find('tr.text-light').removeClass("text-light bg-navy")
            _el.append(_head)
            _el.append('<div class="d-flex justify-content-center">'+
                      '<div class="col-1 text-right">'+
                      '<img src="<?php echo validate_image($_settings->info('logo')) ?>" width="65px" height="65px" />'+
                      '</div>'+
                      '<div class="col-10">'+
                      '<h4 class="text-center"><?php echo $_settings->info('name') ?></h4>'+
                      '<h4 class="text-center">Back Order</h4>'+
                      '</div>'+
                      '<div class="col-1 text-right">'+
                      '</div>'+
                      '</div><hr/>')
            _el.append(p.html())
            var nw = window.open("","","width=1200,height=900,left=250,location=no,titlebar=yes")
                     nw.document.write(_el.html())
                     nw.document.close()
                     setTimeout(() => {
                         nw.print()
                         setTimeout(() => {
                            nw.close()
                            end_loader()
                         }, 200);
                     }, 500);
        })
    })
</script>