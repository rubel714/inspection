<?php
try {

	apiLogWrite("\n\n========$PageName=======Called (" . date('Y_m_d_H_i_s') . ")===================");
	apiLogWrite("Params (" . date('Y_m_d_H_i_s') . "): " . json_encode($data));

	$db = new Db();
	$TransactionId = isset($data['TransactionId']) ? checkNull($data['TransactionId']) : "";
	
	$InspectionTypeId = isset($data['InspectionTypeId']) ? checkNull($data['InspectionTypeId']) : null;
	$InspectionResultId = isset($data['InspectionResultId']) ? checkNull($data['InspectionResultId']) : null;
	$ReasonForFailureId = isset($data['ReasonForFailureId']) ? checkNull($data['ReasonForFailureId']) : null;
	$ProductCategoryId = isset($data['ProductCategoryId']) ? checkNull($data['ProductCategoryId']) : null;
	$PONumber = isset($data['PONumber']) ? checkNull($data['PONumber']) : null;

	if ($TransactionId == "") {
		$apiResponse = json_encode(recordNotFoundMsg(0, "Report Id param is missing"));
		apiLogWrite("Output (" . date('Y_m_d_H_i_s') . "): " . $apiResponse);
		echo $apiResponse;
		return;
	}

	$query = "UPDATE t_transaction set InspectionTypeId=:InspectionTypeId, 
	InspectionResultId=:InspectionResultId,ReasonForFailureId=:ReasonForFailureId,ProductCategoryId=:ProductCategoryId,PONumber=:PONumber
	where TransactionId=:TransactionId;";

	$pList = array(
		'InspectionTypeId' => $InspectionTypeId,
		'InspectionResultId' => $InspectionResultId,
		'ReasonForFailureId' => $ReasonForFailureId,
		'ProductCategoryId' => $ProductCategoryId,
		'PONumber' => $PONumber,
		'TransactionId' => $TransactionId
	);
		 

	$db->bindMore($pList);
	$resultdata = $db->query($query);

	if (is_object($resultdata)) {
		$errormsg = $resultdata->errorInfo;
		$apiResponse = json_encode(recordNotFoundMsg(0, $errormsg[2]));
		apiLogWrite("Output (" . date('Y_m_d_H_i_s') . "): " . $apiResponse);
		echo $apiResponse;
	} else {
		$response = array(["SysValue" => 1, "SysMessage" => "Data has been saved successfully", "TransactionId" => $TransactionId]);
		$apiResponse = json_encode($response);
		echo $apiResponse;
		apiLogWrite("Output (" . date('Y_m_d_H_i_s') . "): " . $apiResponse);
	}
} catch (PDOException $e) {
	$apiResponse = json_encode(recordNotFoundMsg(0, $e->getMessage()));
	apiLogWrite("Output (" . date('Y_m_d_H_i_s') . "): " . $apiResponse);
	echo $apiResponse;
}
