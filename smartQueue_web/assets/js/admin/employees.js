$(document).ready(function () {
	const $tbl = $("table");

	if (!$.fn.dataTable.isDataTable($tbl)) {
		$($tbl).DataTable({
			responsive: true,
			paging: true,
			searching: true,
		});
	}

	displayEmployees();
	deleteEmployee();
	addEmployee();
	editEmployee();
});

function displayEmployees() {
	var table = $("#employeesTable");
	$.ajax({
		url: "../phpscripts/admin/fetch-employees",
		type: "GET",
		dataType: "json",
		success: function (response) {
			if (response.status === "success") {
				table.DataTable().clear().draw();

				response.employees.forEach(function (employee) {
					var rowData = [
						employee.username || "",
						employee.position || "",
						employee.email || "",
						employee.f_name || "",
						employee.l_name || "",
						`<div class="d-flex align-items-center justify-content-center gap-2">
              <button type="button" class="btn btn-warning btn-sm btn-edit">Edit</button>
              <button type="button" class="btn btn-danger btn-sm btn-delete">Delete</button>
            </div>`,
					];

					var $tr = $("<tr>").attr("data-id", employee.id);

					rowData.forEach(function (cellData) {
						$("<td>").html(cellData).appendTo($tr);
					});

					table.DataTable().row.add($tr).draw();
				});
			} else {
				console.log("Error: " + response.message);
			}
		},
		error: function (error) {
			console.log("AJAX Error:", error);
		},
	});
}

function deleteEmployee() {
	var modal = $("#modalDeleteConfirmation");
	var bsModal = new bootstrap.Modal(
		document.getElementById("modalDeleteConfirmation")
	);

	$(document)
		.off("click", ".btn-delete")
		.on("click", ".btn-delete", function () {
			var $tr = $(this).closest("tr");
			var employeeId = $tr.data("id");
			var username = ($tr.find("td").eq(0).text() || "").trim();

			modal.find(".employee-username").text(username ? `"${username}"` : "");
			modal
				.find(".btn-yes")
				.data("id", employeeId)
				.prop("disabled", false)
				.text("Yes");

			bsModal.show();
		});

	$(document)
		.off("click", "#modalDeleteConfirmation .btn-yes")
		.on("click", "#modalDeleteConfirmation .btn-yes", function () {
			var employeeId = $(this).data("id");
			var $btn = $(this).prop("disabled", true).text("Deleting...");

			$.ajax({
				method: "POST",
				url: "../phpscripts/admin/delete-employee.php",
				data: { employeeId: employeeId },
				dataType: "json",
				success: function (response) {
					if (response.status === "success") {
						location.reload();
					} else {
						alert(response.message || "Delete failed.");
						$btn.prop("disabled", false).text("Yes");
					}
				},
				error: function (xhr, status, error) {
					console.log("AJAX Error:", error);
					$btn.prop("disabled", false).text("Yes");
				},
			});
		});

	document
		.getElementById("modalDeleteConfirmation")
		.addEventListener("hidden.bs.modal", function () {
			$modal.find(".employee-username").text("");
			$modal
				.find(".btn-yes")
				.removeData("id")
				.prop("disabled", false)
				.text("Yes");
		});
}

function addEmployee() {
	$(document).on("click", ".btn-add-employee", function () {
		var modalBody = $(this).closest(".modal-body");
		var fName = modalBody.find("#fName").val();
		var lName = modalBody.find("#lName").val();
		var email = modalBody.find("#email").val();
		var username = modalBody.find("#username").val();
		var position = modalBody.find("#position").val();
		var password = modalBody.find("#password").val();

		$.ajax({
			method: "POST",
			url: "../phpscripts/admin/add-employee.php",
			data: { fName, lName, email, username, position, password },
			dataType: "json",
			success: function (response) {
				if (response.status === "success") {
					location.reload();
				} else {
					alert(response.message);
				}
			},
			error: function (xhr, status, error) {
				console.log("AJAX Error:", error);
			},
		});
	});
}

function editEmployee() {
	var $edit = $("#modalEditEmployee");
	var $confirm = $("#modalEditConfirmation");

	var bsEdit = new bootstrap.Modal(
		document.getElementById("modalEditEmployee")
	);
	var bsConfirm = new bootstrap.Modal(
		document.getElementById("modalEditConfirmation")
	);

	$(document)
		.off("click", ".btn-edit")
		.on("click", ".btn-edit", function () {
			var $tr = $(this).closest("tr");
			var id = $tr.data("id");

			var username = ($tr.find("td").eq(0).text() || "").trim();
			var position = ($tr.find("td").eq(1).text() || "").trim();
			var email = ($tr.find("td").eq(2).text() || "").trim();
			var fName = ($tr.find("td").eq(3).text() || "").trim();
			var lName = ($tr.find("td").eq(4).text() || "").trim();

			$edit.find(".form-fName").val(fName);
			$edit.find(".form-lName").val(lName);
			$edit.find(".form-email").val(email);
			$edit.find(".form-username").val(username);
			$edit.find(".form-position").val(position);
			$edit.find(".form-password").val("");

			$edit.find(".btn-update-employee").data("id", id);

			bsEdit.show();
		});

	$(document)
		.off("click", "#modalEditEmployee .btn-update-employee")
		.on("click", "#modalEditEmployee .btn-update-employee", function () {
			var id = $(this).data("id");

			var payload = {
				fName: $edit.find(".form-fName").val().trim(),
				lName: $edit.find(".form-lName").val().trim(),
				email: $edit.find(".form-email").val().trim(),
				username: $edit.find(".form-username").val().trim(),
				position: $edit.find(".form-position").val().trim(),
				password: $edit.find(".form-password").val(),
			};

			if (
				!payload.fName ||
				!payload.lName ||
				!payload.email ||
				!payload.username ||
				!payload.position
			) {
				alert("Please fill all required fields.");
				return;
			}

			$confirm.find(".employee-username").text(`"${payload.username}"`);
			$confirm
				.find(".btn-yes")
				.data("id", id)
				.data("payload", payload)
				.prop("disabled", false)
				.text("Yes");

			bsEdit.hide();
			bsConfirm.show();
		});

	$(document)
		.off("click", "#modalEditConfirmation .btn-yes")
		.on("click", "#modalEditConfirmation .btn-yes", function () {
			var id = $(this).data("id");
			var payload = $(this).data("payload") || {};
			var $btn = $(this).prop("disabled", true).text("Updating...");

			$.ajax({
				method: "POST",
				url: "../phpscripts/admin/update-employee.php",
				data: $.extend({ employeeId: id }, payload),
				dataType: "json",
				success: function (response) {
					if (response.status === "success") {
						location.reload();
					} else {
						alert(response.message || "Update failed.");
						$btn.prop("disabled", false).text("Yes");
					}
				},
				error: function (xhr, status, error) {
					console.log("AJAX Error:", error);
					$btn.prop("disabled", false).text("Yes");
				},
			});
		});

	document
		.getElementById("modalEditConfirmation")
		.addEventListener("hidden.bs.modal", function () {
			$confirm.find(".employee-username").text("");
			$confirm
				.find(".btn-yes")
				.removeData("id")
				.removeData("payload")
				.prop("disabled", false)
				.text("Yes");
		});
}
