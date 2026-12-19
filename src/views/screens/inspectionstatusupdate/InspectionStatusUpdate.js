import React, { useEffect } from "react";
import { Edit } from "@material-ui/icons";

import CustomTable from "components/CustomTable/CustomTable";
import { LoginUserInfo, language } from "../../../actions/api";
import ExecuteQueryHook from "../../../components/hooks/ExecuteQueryHook";
import moment from "moment";
import InspectionStatusUpdateModal from "./InspectionStatusUpdateModal";

const InspectionStatusUpdate = (props) => {
  const serverpage = "inspectionstatusupdate"; // this is .php server page

  const { useState } = React;
  const [currentRow, setCurrentRow] = useState([]);
  const [showModal, setShowModal] = useState(false); //true=show modal, false=hide modal

  const { data: dataList, ExecuteQuery } = ExecuteQueryHook(); //Fetch data
  const UserInfo = LoginUserInfo();

  const [StartDate, setStartDate] = useState(moment().format("YYYY-MM-DD"));
  const [EndDate, setEndDate] = useState(moment().format("YYYY-MM-DD"));

  const handleChangeFilterDate = (e) => {
    const { name, value } = e.target;
    if (name === "StartDate") {
      setStartDate(value);
    }

    if (name === "EndDate") {
      setEndDate(value);
    }
  };

  useEffect(() => {
    getDataList();
  }, [StartDate, EndDate]);

  const columnList = [
    { field: "rownumber", label: "SL", align: "center", width: "3%" },
    {
      field: "InvoiceNo",
      label: "Report Number",
      align: "left",
      visible: true,
      sort: true,
      filter: true,
      width: "7%",
    },
    {
      field: "TransactionDate",
      label: "Report Date",
      align: "left",
      visible: true,
      sort: true,
      filter: true,
      width: "6%",
    },
    {
      field: "BuyerName",
      label: "Buyer",
      align: "left",
      visible: true,
      sort: true,
      filter: true,
    },
    {
      field: "SupplierName",
      label: "Supplier",
      align: "left",
      visible: true,
      sort: true,
      filter: true,
    },
    {
      field: "FactoryName",
      label: "Factory",
      align: "left",
      visible: true,
      sort: true,
      filter: true,
    },

    {
      field: "InspectionTypeName",
      label: "Inspection Type",
      align: "left",
      visible: true,
      sort: true,
      filter: true,
      width: "10%",
    },
    {
      field: "InspectionResultName",
      label: "Inspection Result",
      align: "left",
      visible: true,
      sort: true,
      filter: true,
      width: "5%",
    },
    {
      field: "ReasonForFailureName",
      label: "Reason for Failure",
      align: "left",
      visible: true,
      sort: true,
      filter: true,
      width: "8%",
    },
    {
      field: "ProductCategoryName",
      label: "Product Category",
      align: "left",
      visible: true,
      sort: true,
      filter: true,
      width: "10%",
    },
        {
      field: "PONumber",
      label: "PO Number per Inspection",
      align: "left",
      visible: true,
      sort: true,
      filter: true,
      width: "7%",
    },
    {
      field: "StatusName",
      label: "Status",
      align: "center",
      visible: true,
      sort: true,
      filter: true,
      width: "5%",
    },
    {
      field: "custom",
      label: "Action",
      width: "4%",
      align: "center",
      visible: true,
      sort: false,
      filter: false,
    },
  ];

  /**Get data for table list */
  function getDataList() {
    let params = {
      action: "getDataList",
      lan: language(),
      UserId: UserInfo.UserId,
      StartDate: StartDate,
      EndDate: EndDate,
    };

    ExecuteQuery(serverpage, params);
  }

  /** Action from table row buttons*/
  function actioncontrol(rowData) {
    return (
      <>
        <Edit
          titleAccess="Update Inspection Status"
          className={"table-edit-icon"}
          onClick={() => {
            editData(rowData);
          }}
        />
      </>
    );
  }

  const editData = (rowData) => {
    setCurrentRow(rowData);
    setShowModal(true); //true=modal show, false=modal hide
  };

  function modalCallback(response) {
    if (response === "addedit") {
      getDataList();
    }
    setShowModal(false); //true=modal show, false=modal hide
  }

  return (
    <>
      <div class="bodyContainer">
        {/* <!-- ######-----TOP HEADER-----####### --> */}
        <div class="topHeader">
          <h4>Home ❯ Report Entry ❯ Inspection Status Update</h4>
        </div>

        {/* <!-- TABLE SEARCH --> */}
        <div class="searchAdd">
          <div>
            <label>Report Start Date</label>
            <div class="">
              <input
                type="date"
                id="StartDate"
                name="StartDate"
                value={StartDate}
                onChange={(e) => handleChangeFilterDate(e)}
              />
            </div>
          </div>

          <div>
            <label>Report End Date</label>

            <div class="">
              <input
                type="date"
                id="EndDate"
                name="EndDate"
                value={EndDate}
                onChange={(e) => handleChangeFilterDate(e)}
              />
            </div>
          </div>
        </div>

        <CustomTable
          columns={columnList}
          rows={dataList ? dataList : {}}
          actioncontrol={actioncontrol}
        />
      </div>
      {/* <!-- BODY CONTAINER END --> */}

      {showModal && (
        <InspectionStatusUpdateModal
          masterProps={props}
          currentRow={currentRow}
          modalCallback={modalCallback}
        />
      )}
    </>
  );
};

export default InspectionStatusUpdate;
