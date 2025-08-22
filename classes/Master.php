<?php

require_once('../config.php');

class Master extends DBConnection {
	// Delete all inventory items
	   public function delete_all_inventory() {
		   $resp = ['status' => 'failed'];
		   $table = isset($_POST['table']) && preg_match('/^[a-zA-Z0-9_]+$/', $_POST['table']) ? $_POST['table'] : 'inventory';
		   $del = $this->conn->query("DELETE FROM `$table`");
		   if ($del) {
			   $resp['status'] = 'success';
			   $resp['msg'] = 'All inventory records deleted.';
		   } else {
			   $resp['msg'] = 'Failed to delete all: ' . $this->conn->error;
		   }
		   header('Content-Type: application/json');
		   echo json_encode($resp);
		   exit;
	   }
	// Export inventory to Excel (stub)
	public function export_inventory_excel() {
		require_once __DIR__ . '/../vendor/autoload.php';
		$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();

		// --- HEADER ---
		$sheet->mergeCells('A1:H1')->setCellValue('A1', 'COMBAT SUPPORT BRIGADE');
		$sheet->mergeCells('A2:H2')->setCellValue('A2', value: 'HEADQUARTERS ASSAULT ARMOR BATTALION');
		$sheet->mergeCells('A3:H3')->setCellValue('A3', 'MBAA, Brgy Cabatangan, Zamboanga City');
		$sheet->mergeCells('A4:H4')->setCellValue('A4', 'HAABN6 ' . date('d F Y'));
		$sheet->mergeCells('A5:H5')->setCellValue('A5', 'CEIS MONTHLY REPORT');
		$sheet->mergeCells('A6:H6')->setCellValue('A6', '(For ' . date('F Y') . ')');

		$rowNum = 8;

		// --- SECTION: A.1 HARRIS RADIOS ---
		$sheet->setCellValue('A'.$rowNum, 'A.1 HARRIS RADIOS');
		$rowNum++;
		$sheet->setCellValue('A'.$rowNum, 'QTY')
			->setCellValue('B'.$rowNum, 'EQMT')
			->setCellValue('C'.$rowNum, 'MODEL')
			->setCellValue('D'.$rowNum, 'SERIAL NR')
			->setCellValue('E'.$rowNum, 'STATUS')
			->setCellValue('F'.$rowNum, 'REMARKS')
			->setCellValue('G'.$rowNum, 'OPERATOR/ MAINTAINER')
			->setCellValue('H'.$rowNum, 'CEIS RATING');
		$rowNum++;
		// Fetch inventory data for A.1
		$qry = $this->conn->query("SELECT qty, equipment, model, serial_number, status, remarks, operator, ceis_rating FROM inventory ORDER BY date_acquired DESC");
		while($row = $qry->fetch_assoc()) {
			$sheet->setCellValue('A'.$rowNum, $row['qty'])
				->setCellValue('B'.$rowNum, $row['equipment'])
				->setCellValue('C'.$rowNum, $row['model'])
				->setCellValue('D'.$rowNum, $row['serial_number'])
				->setCellValue('E'.$rowNum, $row['status'])
				->setCellValue('F'.$rowNum, $row['remarks'])
				->setCellValue('G'.$rowNum, $row['operator'])
				->setCellValue('H'.$rowNum, $row['ceis_rating']);
			$rowNum++;
		}

		// --- CERTIFICATION ROWS ---
		$rowNum += 2;
		$sheet->setCellValue('A'.$rowNum, 'Prepared by:')
			->setCellValue('F'.$rowNum, 'Certified correct:');

		// --- OUTPUT ---
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="CEIS_Monthly_Report_' . date('Y_m') . '.xlsx"');
		header('Cache-Control: max-age=0');

		$writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
		$writer->save('php://output');
		exit;
	}

	// Import inventory from Excel (stub)
	public function import_inventory_excel() {
		// Import inventory from uploaded Excel file
		require_once __DIR__ . '/../vendor/autoload.php';
		$resp = ['status' => 'failed', 'msg' => ''];

		if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
			$resp['msg'] = 'No file uploaded or upload error.';
			header('Content-Type: application/json');
			echo json_encode($resp);
			exit;
		}
		// Only allow .xlsx or .xls files
		$allowedExts = ['xlsx', 'xls'];
		$filename = $_FILES['file']['name'];
		$ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
		if (!in_array($ext, $allowedExts)) {
			$resp['msg'] = 'Invalid file type. Only Excel files (.xlsx, .xls) are allowed.';
			header('Content-Type: application/json');
			echo json_encode($resp);
			exit;
		}

		$filePath = $_FILES['file']['tmp_name'];
		try {
			$spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filePath);
			$sheet = $spreadsheet->getActiveSheet();
			$highestRow = $sheet->getHighestRow();
			$imported = 0;
			// Find header row (look for 'QTY' in column A)
			$headerRow = 0;
			for ($r = 1; $r <= $highestRow; $r++) {
				if (strtoupper(trim($sheet->getCell('A'.$r)->getValue())) === 'QTY') {
					$headerRow = $r;
					break;
				}
			}
			if ($headerRow === 0) {
				$resp['msg'] = 'Header row not found.';
				header('Content-Type: application/json');
				echo json_encode($resp);
				exit;
			}
			// Import rows below header
			for ($row = $headerRow + 1; $row <= $highestRow; $row++) {
				$qty = $sheet->getCell('A'.$row)->getValue();
				$equipment = $sheet->getCell('B'.$row)->getValue();
				$model = $sheet->getCell('C'.$row)->getValue();
				$serial_number = $sheet->getCell('D'.$row)->getValue();
				$status = $sheet->getCell('E'.$row)->getValue();
				$remarks = $sheet->getCell('F'.$row)->getValue();
				$operator = $sheet->getCell('G'.$row)->getValue();
				$ceis_rating = $sheet->getCell('H'.$row)->getValue();
				// Skip empty rows and certification rows
				if (empty($qty) && empty($equipment)) continue;
				if (trim($qty) === 'Prepared by:' || trim($remarks) === 'Certified correct:') continue;
				// Insert into inventory
				$qty = $this->conn->real_escape_string($qty);
				$equipment = $this->conn->real_escape_string($equipment);
				$model = $this->conn->real_escape_string($model);
				$serial_number = $this->conn->real_escape_string($serial_number);
				$status = $this->conn->real_escape_string($status);
				$remarks = $this->conn->real_escape_string($remarks);
				$operator = $this->conn->real_escape_string($operator);
				$ceis_rating = $this->conn->real_escape_string($ceis_rating);
				$sql = "INSERT INTO inventory (qty, equipment, model, serial_number, status, remarks, operator, ceis_rating, date_acquired) VALUES ('{$qty}', '{$equipment}', '{$model}', '{$serial_number}', '{$status}', '{$remarks}', '{$operator}', '{$ceis_rating}', NOW())";
				$save = $this->conn->query($sql);
				if ($save) $imported++;
			}
			$resp['status'] = 'success';
			$resp['msg'] = "Imported $imported records.";
		} catch (Exception $e) {
			$resp['msg'] = 'Import error: ' . $e->getMessage();
		}
		header('Content-Type: application/json');
		echo json_encode($resp);
		exit;
	}
	public function delete_supplier() {
		// TODO: Implement delete_supplier logic
		return json_encode(['status'=>'failed','msg'=>'Not implemented']);
	}

	public function save_item() {
		// TODO: Implement save_item logic
		return json_encode(['status'=>'failed','msg'=>'Not implemented']);
	}

	public function delete_item() {
		// TODO: Implement delete_item logic
		return json_encode(['status'=>'failed','msg'=>'Not implemented']);
	}

	public function get_item() {
		// TODO: Implement get_item logic
		return json_encode(['status'=>'failed','msg'=>'Not implemented']);
	}

	public function save_po() {
		// TODO: Implement save_po logic
		return json_encode(['status'=>'failed','msg'=>'Not implemented']);
	}

	public function delete_po() {
		// TODO: Implement delete_po logic
		return json_encode(['status'=>'failed','msg'=>'Not implemented']);
	}

	public function save_receiving() {
		// TODO: Implement save_receiving logic
		return json_encode(['status'=>'failed','msg'=>'Not implemented']);
	}

	public function delete_receiving() {
		// TODO: Implement delete_receiving logic
		return json_encode(['status'=>'failed','msg'=>'Not implemented']);
	}

	public function save_return() {
		// TODO: Implement save_return logic
		return json_encode(['status'=>'failed','msg'=>'Not implemented']);
	}

	public function delete_return() {
		// TODO: Implement delete_return logic
		return json_encode(['status'=>'failed','msg'=>'Not implemented']);
	}

	public function save_sale() {
		// TODO: Implement save_sale logic
		return json_encode(['status'=>'failed','msg'=>'Not implemented']);
	}
	private $settings;
	public function __construct(){
		parent::__construct();
		$this->settings = new SystemSettings();
	}

	public function __destruct(){
		parent::__destruct();
	}

	public function capture_err(){
			   if(!$this->conn->error)
					   return false;
			   else{
					   $resp['status'] = 'failed';
					   $resp['error'] = $this->conn->error;
					   return json_encode($resp);
					   exit;
			   }
	   }

   public function save_supplier(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				$data .= " `{$k}`='{$v}' ";
			}
		}
		$check = $this->conn->query("SELECT * FROM `supplier_list` where `name` = '{$name}' ".(!empty($id) ? " and id != {$id} " : "")." ")->num_rows;
		if($this->capture_err())
			return $this->capture_err();
		if($check > 0){
			$resp['status'] = 'failed';
			$resp['msg'] = "supplier Name already exist.";
			return json_encode($resp);
			exit;
		}
		if(empty($id)){
			$sql = "INSERT INTO `supplier_list` set {$data} ";
			$save = $this->conn->query($sql);
		}else{
			$sql = "UPDATE `supplier_list` set {$data} where id = '{$id}' ";
			$save = $this->conn->query($sql);
		}
		if($save){
			$resp['status'] = 'success';
			if(empty($id)){
				$this->settings->set_flashdata('success'," New Supplier was Successfully created.");
			}else{
				$this->settings->set_flashdata('success'," Supplier's Details Successfully updated.");
			}
		}else{
			$resp['status'] = 'failed';
			$resp['msg'] = 'An error occured. Error: '.$this->conn->error;
		}
		return json_encode($resp);
	}
   public function delete_sale(){
		extract($_POST);
		$get = $this->conn->query("SELECT * FROM sales_list where id = '{$id}'");
		if($get->num_rows > 0){
			$res = $get->fetch_array();
		}
		$del = $this->conn->query("DELETE FROM `sales_list` where id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success',"Sales Record's Successfully deleted.");
			if(isset($res)){
				$this->conn->query("DELETE FROM `stock_list` where id in ({$res['stock_ids']})");
			}
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);

	}


	// --- Add Inventory Management Methods ---
	public function get_section_counts() {
		$resp = ['status' => 'failed'];
		$table = isset($_POST['table']) && preg_match('/^[a-zA-Z0-9_]+$/', $_POST['table']) ? $_POST['table'] : '';
		file_put_contents(__DIR__ . '/debug_section_counts.log', date('Y-m-d H:i:s') . " | Table: $table\n", FILE_APPEND);
		if (!$table) {
			$resp['msg'] = 'Invalid table name.';
			file_put_contents(__DIR__ . '/debug_section_counts.log', date('Y-m-d H:i:s') . " | Invalid table name\n", FILE_APPEND);
			return json_encode($resp);
		}
		$qty = $opnl = $non_opnl = $total = 0;
		$sql = "SELECT * FROM `$table`";
		$result = $this->conn->query($sql);
		file_put_contents(__DIR__ . '/debug_section_counts.log', date('Y-m-d H:i:s') . " | SQL: $sql | Rows: " . ($result ? $result->num_rows : 'ERROR') . "\n", FILE_APPEND);
		if ($result && $result->num_rows > 0) {
			while($row = $result->fetch_assoc()) {
				file_put_contents(__DIR__ . '/debug_section_counts.log', date('Y-m-d H:i:s') . ' | Row: ' . print_r($row, true) . "\n", FILE_APPEND);
				$qty += isset($row['qty']) ? (int)$row['qty'] : 0;
				$opnl += isset($row['opnl']) ? (int)$row['opnl'] : 0;
				$non_opnl += isset($row['non_opnl']) ? (int)$row['non_opnl'] : 0;
				if(isset($row['opnl']) && isset($row['non_opnl'])) {
					$total += (int)$row['opnl'] + (int)$row['non_opnl'];
				} else if(isset($row['total'])) {
					$total += (int)$row['total'];
				} else if(isset($row['qty'])) {
					$total += (int)$row['qty'];
				}
			}
			$resp = [
				'status' => 'success',
				'qty' => $qty,
				'opnl' => $opnl,
				'non_opnl' => $non_opnl,
				'total' => $total
			];
			file_put_contents(__DIR__ . '/debug_section_counts.log', date('Y-m-d H:i:s') . ' | RESP: ' . print_r($resp, true) . "\n", FILE_APPEND);
		} else {
			$resp['msg'] = 'No data found.';
			file_put_contents(__DIR__ . '/debug_section_counts.log', date('Y-m-d H:i:s') . " | No data found\n", FILE_APPEND);
		}
		return json_encode($resp);
	}

   public function save_inventory_item() {
	// Debug: log POST data
	file_put_contents(__DIR__ . '/debug_save_inventory_item.log', date('Y-m-d H:i:s') . ' POST: ' . print_r($_POST, true) . "\n", FILE_APPEND);
	extract($_POST);
		$resp = ['status' => 'failed'];

		// Determine table name
		$table = isset($table) && preg_match('/^[a-zA-Z0-9_]+$/', $table) ? $table : 'inventory';

	// Sanitize and prepare fields
	$section_name = isset($section_name) ? $this->conn->real_escape_string($section_name) : '';
	$qty = isset($qty) ? $this->conn->real_escape_string($qty) : '';
	$equipment = isset($equipment) ? $this->conn->real_escape_string($equipment) : '';
	$model = isset($model) ? $this->conn->real_escape_string($model) : '';
	$serial_number = isset($serial_number) ? $this->conn->real_escape_string($serial_number) : '';
	$status_val = isset($status) ? $this->conn->real_escape_string($status) : '';
	$remarks = isset($remarks) ? $this->conn->real_escape_string($remarks) : '';
	$operator = isset($operator) ? $this->conn->real_escape_string($operator) : '';
	$ceis_rating = isset($ceis_rating) ? $this->conn->real_escape_string($ceis_rating) : 'None';

		if (empty($qty) || empty($equipment)) {
			$resp['msg'] = 'Quantity and Equipment are required.';
			return json_encode($resp);
		}

		if (empty($id)) {
			// Insert
			$sql = "INSERT INTO `$table` 
				(section_name, qty, equipment, model, serial_number, status, remarks, operator, ceis_rating, date_acquired)
				VALUES 
				('{$section_name}', '{$qty}', '{$equipment}', '{$model}', '{$serial_number}', '{$status_val}', '{$remarks}', '{$operator}', '{$ceis_rating}', NOW())";
			$save = $this->conn->query($sql);
			if ($save) {
				$resp['status'] = 'success';
				$resp['id'] = $this->conn->insert_id;
			} else {
				$resp['msg'] = 'Failed to save inventory: ' . $this->conn->error;
				error_log('Inventory INSERT error: ' . $this->conn->error . " | SQL: $sql");
			}
		} else {
			// Update
			$sql = "UPDATE `$table` SET 
				section_name='{$section_name}',
				qty='{$qty}', 
				equipment='{$equipment}', 
				model='{$model}', 
				serial_number='{$serial_number}', 
				status='{$status_val}', 
				remarks='{$remarks}', 
				operator='{$operator}', 
				ceis_rating='{$ceis_rating}' WHERE id='{$id}'";
			$save = $this->conn->query($sql);
			if ($save) {
				$resp['status'] = 'success';
				$resp['id'] = $id;
			} else {
				$resp['msg'] = 'Failed to update inventory: ' . $this->conn->error;
				error_log('Inventory UPDATE error: ' . $this->conn->error . " | SQL: $sql");
			}
		}
		return json_encode($resp);
	}

   public function get_inventory_item() {
		extract($_POST);
		$resp = ['status' => 'failed'];
		$table = isset($table) && preg_match('/^[a-zA-Z0-9_]+$/', $table) ? $table : 'inventory';
		if (!isset($id) || !is_numeric($id)) {
			$resp['msg'] = 'Invalid ID';
			return json_encode($resp);
		}
		$qry = $this->conn->query("SELECT * FROM `$table` WHERE id = '{$id}'");
		if ($qry && $qry->num_rows > 0) {
			$resp['status'] = 'success';
			$resp['data'] = $qry->fetch_assoc();
		} else {
			$resp['msg'] = 'Item not found';
		}
		return json_encode($resp);
	}

   public function delete_inventory_item() {
		extract($_POST);
		$resp = ['status' => 'failed'];
		$table = isset($table) && preg_match('/^[a-zA-Z0-9_]+$/', $table) ? $table : 'inventory';
		if (!isset($id) || !is_numeric($id)) {
			$resp['msg'] = 'Invalid ID';
			return json_encode($resp);
		}
		$del = $this->conn->query("DELETE FROM `$table` WHERE id = '{$id}'");
		if ($del) {
			$resp['status'] = 'success';
		} else {
			$resp['msg'] = 'Failed to delete: ' . $this->conn->error;
		}
		return json_encode($resp);
	}
}

// Move the following code outside the class definition

$Master = new Master();
$action = !isset($_GET['f']) ? 'none' : strtolower($_GET['f']);
$sysset = new SystemSettings();
switch ($action) {
	case 'get_section_counts':
		echo $Master->get_section_counts();
		break;
	case 'delete_all_inventory':
		$Master->delete_all_inventory();
		break;
	case 'export_inventory_excel':
		$Master->export_inventory_excel();
		break;
	case 'import_inventory_excel':
		$Master->import_inventory_excel();
		break;
	case 'save_supplier':
		echo $Master->save_supplier();
	break;
	case 'delete_supplier':
		echo $Master->delete_supplier();
	break;
	case 'save_item':
		echo $Master->save_item();
	break;
	case 'delete_item':
		echo $Master->delete_item();
	break;
	case 'get_item':
		echo $Master->get_item();
	break;
	case 'save_po':
		echo $Master->save_po();
	break;
	case 'delete_po':
		echo $Master->delete_po();
	break;
	case 'save_receiving':
		echo $Master->save_receiving();
	break;
	case 'delete_receiving':
		echo $Master->delete_receiving();
	break;
	case 'save_return':
		echo $Master->save_return();
	break;
	case 'delete_return':
		echo $Master->delete_return();
	break;
	case 'save_sale':
		echo $Master->save_sale();
	break;
	case 'delete_sale':
		echo $Master->delete_sale();
	break;
	case 'save_inventory_item':
		echo $Master->save_inventory_item();
		break;
	case 'get_inventory_item':
		echo $Master->get_inventory_item();
		break;
	case 'delete_inventory_item':
		echo $Master->delete_inventory_item();
		break;
	default:
		// echo $sysset->index();
		break;
}
