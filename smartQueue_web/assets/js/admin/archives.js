$(document).ready(function () {
	const $tbl = $("table");

	if (!$.fn.dataTable.isDataTable($tbl)) {
		$($tbl).DataTable({
			responsive: true,
			paging: true,
			searching: true,
		});
	}

	$tbl.on("draw.dt", function () {
		initTooltips(this);
	});

	displayArchiveEmployees();
	restoreEmployee();
});

function displayArchiveEmployees() {
	var table = $("#archivesTable");
	$.ajax({
		url: "../phpscripts/admin/fetch-archive-employees.php",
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
						`<div class="d-flex align-items-center justify-content-center gap-3">
              <button type="button" class="btn btn-success btn-sm btn-restore">Restore</button>
              <i class="fa-solid fa-circle-info text-primary fs-3" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="30 days will be given after which the account will be permanently deleted."></i>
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

function restoreEmployee() {
	$(document).on("click", ".btn-restore", function () {
		var employeeId = $(this).closest("tr").data("id");

		$.ajax({
			method: "POST",
			url: "../phpscripts/admin/restore-employee.php",
			data: { employeeId },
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

function initTooltips(ctx) {
	$(ctx)
		.find('[data-bs-toggle="tooltip"]')
		.each(function () {
			const existing = bootstrap.Tooltip.getInstance(this);
			if (existing) existing.dispose();
			new bootstrap.Tooltip(this, { container: "body" });
		});
}
