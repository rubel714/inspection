<?php

$task = '';
if (isset($data->action)) {
	$task = trim($data->action);
}

switch ($task) {

	case "getDataList":
		$returnData = getDataList($data);
		break;
	case "dataAddEdit":
		$returnData = dataAddEdit($data);
		break;
	default:
		echo "{failure:true}";
		break;
}

/**Inspection report list with the 4 status fields and PO Number */
function getDataList($data)
{

	$StartDate = isset($data->StartDate) ? trim($data->StartDate) : "";
	$EndDate = isset($data->EndDate) ? trim($data->EndDate) : "";

	try {
		$dbh = new Db();

		$query = "SELECT a.TransactionId AS id, DATE(a.`TransactionDate`) TransactionDate,
		a.InvoiceNo, a.BuyerName, a.SupplierName, a.FactoryName,
		a.StatusId, c.`StatusName`, d.TemplateName, e.`UserName` AS InspectorUserName,
		a.InspectionTypeId, IFNULL(f.InspectionTypeName,'') AS InspectionTypeName,
		a.InspectionResultId, IFNULL(g.InspectionResultName,'') AS InspectionResultName,
		a.ReasonForFailureId, IFNULL(h.ReasonForFailureName,'') AS ReasonForFailureName,
		a.ProductCategoryId, IFNULL(i.ProductCategoryName,'') AS ProductCategoryName,
		IFNULL(a.PONumber,'') AS PONumber
	   FROM `t_transaction` a
	   INNER JOIN `t_status` c ON a.`StatusId` = c.`StatusId`
	   LEFT JOIN `t_template` d ON a.`TemplateId` = d.`TemplateId`
	   LEFT JOIN `t_users` e ON a.`InspectorUserId` = e.`UserId`
	   LEFT JOIN `t_inspection_type` f ON a.`InspectionTypeId` = f.`InspectionTypeId`
	   LEFT JOIN `t_inspection_result` g ON a.`InspectionResultId` = g.`InspectionResultId`
	   LEFT JOIN `t_reason_for_failure` h ON a.`ReasonForFailureId` = h.`ReasonForFailureId`
	   LEFT JOIN `t_product_category` i ON a.`ProductCategoryId` = i.`ProductCategoryId`
	   WHERE a.TransactionDate >= :StartDate
	   AND a.TransactionDate < DATE_ADD(:EndDate, INTERVAL 1 DAY)
	   ORDER BY a.`TransactionDate` DESC, a.InvoiceNo ASC;";

		$resultdata = $dbh->query($query, array("StartDate" => $StartDate, "EndDate" => $EndDate));
		if (!is_array($resultdata)) {
			$resultdata = array();
		}

		$returnData = [
			"success" => 1,
			"status" => 200,
			"message" => "",
			"datalist" => $resultdata
		];
	} catch (PDOException $e) {
		$returnData = msg(0, 500, $e->getMessage());
	}

	return $returnData;
}

/**Blank / 0 from the dropdown means "not selected" and is stored as NULL */
function nullableId($value)
{
	$id = intval($value);
	return $id > 0 ? $id : null;
}

/**Only InspectionTypeId, InspectionResultId, ReasonForFailureId, ProductCategoryId and PONumber are updated. All are optional. */
function dataAddEdit($data)
{

	if ($_SERVER["REQUEST_METHOD"] != "POST") {
		return $returnData = msg(0, 404, 'Page Not Found!');
	} else {

		$lan = trim($data->lan);
		$UserId = trim($data->UserId);

		$id = isset($data->rowData->id) ? intval($data->rowData->id) : 0;
		if ($id <= 0) {
			return $returnData = msg(0, 500, 'Inspection report not found.');
		}

		$InspectionTypeId = nullableId(isset($data->rowData->InspectionTypeId) ? $data->rowData->InspectionTypeId : null);
		$InspectionResultId = nullableId(isset($data->rowData->InspectionResultId) ? $data->rowData->InspectionResultId : null);
		$ReasonForFailureId = nullableId(isset($data->rowData->ReasonForFailureId) ? $data->rowData->ReasonForFailureId : null);
		$ProductCategoryId = nullableId(isset($data->rowData->ProductCategoryId) ? $data->rowData->ProductCategoryId : null);

		// Free text. Blank is stored as NULL
		$PONumber = isset($data->rowData->PONumber) ? trim($data->rowData->PONumber) : "";
		if (mb_strlen($PONumber) > 150) {
			return $returnData = msg(0, 500, 'PO Number per Inspection can not be more than 150 characters.');
		}
		$PONumber = ($PONumber === "") ? null : $PONumber;

		try {
			$aQuerys = array();

			$u = new updateq();
			$u->table = 't_transaction';
			$u->columns = ['InspectionTypeId', 'InspectionResultId', 'ReasonForFailureId', 'ProductCategoryId', 'PONumber'];
			$u->values = [$InspectionTypeId, $InspectionResultId, $ReasonForFailureId, $ProductCategoryId, $PONumber];
			$u->pks = ['TransactionId'];
			$u->pk_values = [$id];
			$u->build_query();
			$aQuerys[] = $u;

			$res = exec_query($aQuerys, $UserId, $lan);
			$success = ($res['msgType'] == 'success') ? 1 : 0;
			$status = ($res['msgType'] == 'success') ? 200 : 500;

			$returnData = [
				"success" => $success,
				"status" => $status,
				"UserId" => $UserId,
				"message" => $res['msg']
			];
		} catch (PDOException $e) {
			$returnData = msg(0, 500, $e->getMessage());
		}

		return $returnData;
	}
}
