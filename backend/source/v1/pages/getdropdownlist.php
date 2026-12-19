<?php

try{
	apiLogWrite("\n\n========$PageName=======Called (".date('Y_m_d_H_i_s').")===================");
	apiLogWrite("Params (".date('Y_m_d_H_i_s')."): ".json_encode($data));
	
	$dbh = new Db();
	$DropdownType =  isset($data['DropdownType'])?$data['DropdownType']:'';
	$Search =  isset($data['Search'])?$data['Search']:'';
	
	$sWhere="";

	if($DropdownType=="InspectionType"){
		if($Search){
			$sWhere=" where InspectionTypeName like '%$Search%' ";
		}
		
		$query = "SELECT InspectionTypeId, InspectionTypeName
		FROM t_inspection_type
		$sWhere
		ORDER BY InspectionTypeId ASC;";	
	}
	else if($DropdownType=="InspectionResult"){
		if($Search){
			$sWhere=" where InspectionResultName like '%$Search%' ";
		}
		
		$query = "SELECT InspectionResultId, InspectionResultName
		FROM t_inspection_result
		$sWhere
		ORDER BY InspectionResultId ASC;";	
	}	
	else if($DropdownType=="ReasonForFailure"){
		if($Search){
			$sWhere=" where ReasonForFailureName like '%$Search%' ";
		}
		
		$query = "SELECT ReasonForFailureId, ReasonForFailureName
		FROM t_reason_for_failure
		$sWhere
		ORDER BY ReasonForFailureId ASC;";	
	}	
	else if($DropdownType=="ProductCategory"){
		if($Search){
			$sWhere=" where ProductCategoryName like '%$Search%' ";
		}
		
		$query = "SELECT ProductCategoryId, ProductCategoryName
		FROM t_product_category
		$sWhere
		ORDER BY ProductCategoryId ASC;";	
	}
	else{
		$apiResponse = json_encode(recordNotFoundMsg(0, "Enter valid Dropdown Type parameter"));
		apiLogWrite("Output (" . date('Y_m_d_H_i_s') . "): " . $apiResponse);
		echo $apiResponse;
		return;
	}



		
	$resultdata = $dbh->query($query);
	
	if (is_object($resultdata)) {
		$errormsg = $resultdata->errorInfo;
		$apiResponse = json_encode(recordNotFoundMsg(0,$errormsg[2]));
		apiLogWrite("Output (".date('Y_m_d_H_i_s')."): ".$apiResponse);
		echo $apiResponse;					
	}else if(count($resultdata)===0){
		$apiResponse = json_encode(recordNotFoundMsg());
		apiLogWrite("Output (".date('Y_m_d_H_i_s')."): ".$apiResponse);
		echo $apiResponse;
	}else{
		echo json_encode($resultdata);
		apiLogWrite("Output (".date('Y_m_d_H_i_s')."): Success");
	}
	
}catch(PDOException $e){
	$apiResponse = json_encode(recordNotFoundMsg(0,$e->getMessage()));
	apiLogWrite("Output (".date('Y_m_d_H_i_s')."): ".$apiResponse);
	echo $apiResponse;	
}

?>