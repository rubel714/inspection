<?php

try{
	apiLogWrite("\n\n========$PageName=======Called (".date('Y_m_d_H_i_s').")===================");
	apiLogWrite("Params (".date('Y_m_d_H_i_s')."): ".json_encode($data));
	
	$dbh = new Db();
	$Search =  isset($data['Search'])?$data['Search']:'';
	
	$sWhere="";
	if($Search){
		$sWhere=" and a.InvoiceNo like '%$Search%' ";
	}
	
	$StartDate = date('Y-m-d');
	$EndDate = date('Y-m-d') . " 23-59-59";


	$query = "SELECT a.TransactionId AS id,a.TransactionTypeId,
	DATE_FORMAT(a.TransactionDate, '%d-%b-%Y') AS TransactionDate,
		a.InvoiceNo,a.BuyerName,a.SupplierName,a.FactoryName,
		a.`UserId`, a.StatusId, b.`UserName`,c.`StatusName`,
		a.InspectionTypeId, d.InspectionTypeName,
		a.InspectionResultId, e.InspectionResultName,
		a.ReasonForFailureId, f.ReasonForFailureName,
		a.ProductCategoryId, g.ProductCategoryName,a.PONumber
	   FROM `t_transaction` a
	   INNER JOIN `t_users` b ON a.`UserId` = b.`UserId`
	   INNER JOIN `t_status` c ON a.`StatusId` = c.`StatusId`

	   LEFT JOIN `t_inspection_type` d ON a.`InspectionTypeId` = d.`InspectionTypeId`
	   LEFT JOIN `t_inspection_result` e ON a.`InspectionResultId` = e.`InspectionResultId`
	   LEFT JOIN `t_reason_for_failure` f ON a.`ReasonForFailureId` = f.`ReasonForFailureId`
	   LEFT JOIN `t_product_category` g ON a.`ProductCategoryId` = g.`ProductCategoryId`

		where (a.TransactionDate between '$StartDate' and '$EndDate')

	   $sWhere
	   ORDER BY a.`TransactionDate` DESC, a.InvoiceNo ASC;";

		$resultdatalist = $dbh->query($query);
		
		
	if (is_object($resultdatalist)) {
		$errormsg = $resultdatalist->errorInfo;
		$apiResponse = json_encode(recordNotFoundMsg(0,$errormsg[2]));
		apiLogWrite("Output (".date('Y_m_d_H_i_s')."): ".$apiResponse);
		echo $apiResponse;
	}else if(count($resultdatalist)===0){
		$apiResponse = json_encode(recordNotFoundMsg());
		apiLogWrite("Output (".date('Y_m_d_H_i_s')."): ".$apiResponse);
		echo $apiResponse;
	}else{

		// $resultdata = array();
		// foreach ($resultdatalist as $row) {
		// 	$TransactionId = $row['id'];
		// 	$FooterFileUrl = $row['FooterFileUrl'];
		// 	if($FooterFileUrl && $FooterFileUrl !='' && $FooterFileUrl !=null){
		// 		$FooterFileUrlList = explode(',',$FooterFileUrl);
		// 		$row['FooterFileUrl'] = $FooterFileUrlList[0];
		// 	}


		// 	$query = "SELECT a.TransactionItemId as autoId,a.`TransactionItemId`, a.`TransactionId`, a.`CheckName`,
		// 	a.RowNo,a.ColumnNo,a.PhotoUrl,'' PhotoUrlChanged, '' PhotoUrlPreview, '' PhotoUrlUpload, a.SortOrder
		// 	FROM t_transaction_items a
		// 	where a.TransactionId=$TransactionId
		// 	order by a.SortOrder ASC;";
		// 	$resultdataItems = $dbh->query($query);
		// 	$row['Items'] = $resultdataItems;
		// 	$resultdata[] = $row;
		// }

		echo json_encode($resultdatalist);
		apiLogWrite("Output (".date('Y_m_d_H_i_s')."): Success");
	}
	
}catch(PDOException $e){
	$apiResponse = json_encode(recordNotFoundMsg(0,$e->getMessage()));
	apiLogWrite("Output (".date('Y_m_d_H_i_s')."): ".$apiResponse);
	echo $apiResponse;	
}

?>