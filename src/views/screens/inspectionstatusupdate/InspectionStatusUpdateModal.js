import React, { useState } from "react";
import { Button } from "../../../components/CustomControl/Button";
import {
  apiCall,
  apiOption,
  LoginUserInfo,
  language,
} from "../../../actions/api";
import Autocomplete from "@material-ui/lab/Autocomplete";
import { Typography, TextField } from "@material-ui/core";

/**Editable dropdowns of this page. All are optional.
 * action = combo_generic.php action that returns the dropdown list
 * (PO Number per inspection is the only other editable field, a free text) */
const dropdownFields = [
  {
    name: "InspectionTypeId",
    label: "Inspection Type",
    action: "InspectionTypeList",
  },
  {
    name: "InspectionResultId",
    label: "Inspection Result",
    action: "InspectionResultList",
  },
  {
    name: "ReasonForFailureId",
    label: "Reason for Failure",
    action: "ReasonForFailureList",
  },
  {
    name: "ProductCategoryId",
    label: "Product Category",
    action: "InspectionProductCategoryList",
  },
];

const InspectionStatusUpdateModal = (props) => {
  const serverpage = "inspectionstatusupdate"; // this is .php server page
  const [currentRow, setCurrentRow] = useState(props.currentRow);
  const [dropdownLists, setDropdownLists] = useState({});
  const UserInfo = LoginUserInfo();

  React.useEffect(() => {
    dropdownFields.forEach((field) => getDropdownList(field));
  }, []);

  function getDropdownList(field) {
    let params = {
      action: field.action,
      lan: language(),
      UserId: UserInfo.UserId,
    };

    apiCall.post("combo_generic", { params }, apiOption()).then((res) => {
      // First option is blank because the field is not mandatory
      let list = [{ id: "", name: "Select " + field.label }].concat(
        res.data.datalist ? res.data.datalist : []
      );

      setDropdownLists((prev) => ({ ...prev, [field.name]: list }));
    });
  }

  const handleChangeDropDown = (name, value) => {
    let data = { ...currentRow };
    data[name] = value;
    setCurrentRow(data);
  };

  const handleChange = (e) => {
    const { name, value } = e.target;
    let data = { ...currentRow };
    data[name] = value;
    setCurrentRow(data);
  };

  /**Selected option of a dropdown. Not selected (null/""/0) = blank first option */
  function getSelectedOption(field) {
    let list = dropdownLists[field.name];
    if (!list) {
      return null;
    }

    let currValue = currentRow[field.name] ? String(currentRow[field.name]) : "";
    let selected = list.find((option) => String(option.id) === currValue);

    return selected ? selected : list[0];
  }

  function addEditAPICall() {
    let params = {
      action: "dataAddEdit",
      lan: language(),
      UserId: UserInfo.UserId,
      rowData: {
        id: currentRow.id,
        InspectionTypeId: currentRow.InspectionTypeId,
        InspectionResultId: currentRow.InspectionResultId,
        ReasonForFailureId: currentRow.ReasonForFailureId,
        ProductCategoryId: currentRow.ProductCategoryId,
        PONumber: currentRow.PONumber,
      },
    };

    apiCall.post(serverpage, { params }, apiOption()).then((res) => {
      props.masterProps.openNoticeModal({
        isOpen: true,
        msg: res.data.message,
        msgtype: res.data.success,
      });

      if (res.data.success === 1) {
        props.modalCallback("addedit");
      }
    });
  }

  function modalClose() {
    props.modalCallback("close");
  }

  function dropdownControl(field) {
    return (
      <>
        <label>{field.label}</label>
        <Autocomplete
          autoHighlight
          disableClearable
          className="chosen_dropdown"
          id={field.name}
          name={field.name}
          autoComplete
          options={dropdownLists[field.name] ? dropdownLists[field.name] : []}
          getOptionLabel={(option) => option.name}
          getOptionSelected={(option, value) => option.id === value.id}
          value={getSelectedOption(field)}
          onChange={(event, valueobj) =>
            handleChangeDropDown(field.name, valueobj ? valueobj.id : "")
          }
          renderOption={(option) => (
            <Typography className="chosen_dropdown_font">
              {option.name}
            </Typography>
          )}
          renderInput={(params) => (
            <TextField {...params} variant="standard" fullWidth />
          )}
        />
      </>
    );
  }

  return (
    <>
      {/* <!-- GROUP MODAL START --> */}
      <div id="groupModal" class="modal">
        {/* <!-- Modal content --> */}
        {/* wider than the default 40% so long dropdown names fit */}
        <div class="modal-content-reportblock" style={{ width: "60%" }}>
          <div class="modalHeader">
            <h4>Inspection Status Update - {currentRow.InvoiceNo}</h4>
          </div>

          {/* Report information is read only in this page */}
          <div class="contactmodalBody pt-10">
            <label>Report Number</label>
            <input type="text" value={currentRow.InvoiceNo || ""} disabled />

            <label>Report Date</label>
            <input
              type="date"
              value={currentRow.TransactionDate || ""}
              disabled
            />
          </div>

          <div class="contactmodalBody pt-10">
            <label>Buyer Name</label>
            <input type="text" value={currentRow.BuyerName || ""} disabled />

            <label>Supplier Name</label>
            <input type="text" value={currentRow.SupplierName || ""} disabled />
          </div>

          <div class="contactmodalBody pt-10">
            <label>Factory Name</label>
            <input type="text" value={currentRow.FactoryName || ""} disabled />

            <label>Status</label>
            <input type="text" value={currentRow.StatusName || ""} disabled />
          </div>

          <div class="contactmodalBody pt-10">
            {dropdownControl(dropdownFields[0])}
            {dropdownControl(dropdownFields[1])}
          </div>

          <div class="contactmodalBody pt-10">
            {dropdownControl(dropdownFields[2])}
            {dropdownControl(dropdownFields[3])}
          </div>

          <div class="contactmodalBody pt-10">
            <label>PO Number per Inspection</label>
            <input
              type="text"
              id="PONumber"
              name="PONumber"
              maxLength={150}
              placeholder="Enter PO Number per Inspection"
              value={currentRow.PONumber || ""}
              onChange={(e) => handleChange(e)}
            />
          </div>

          <div class="modalItem">
            <Button label={"Close"} class={"btnClose"} onClick={modalClose} />
            <Button
              label={"Update"}
              class={"btnUpdate"}
              onClick={addEditAPICall}
            />
          </div>
        </div>
      </div>
      {/* <!-- GROUP MODAL END --> */}
    </>
  );
};

export default InspectionStatusUpdateModal;
