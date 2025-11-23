$(document).ready(function () {
	const $tbl = $("table");

	if (!$.fn.dataTable.isDataTable($tbl)) {
		$($tbl).DataTable({
			responsive: true,
			paging: true,
			searching: true,
		});
	}

	displayTickets();
});

function displayTickets() {
	var table = $("#ticketsTable");
	$.ajax({
		url: "../phpscripts/admin/fetch-tickets",
		type: "GET",
		dataType: "json",
		success: function (response) {
			if (response.status === "success") {
				table.DataTable().clear().draw();

				response.tickets.forEach(function (ticket) {
					var rowData = [
						ticket.ticket_number || "",
						ticket.service_type || "",
						ticket.sub_service || "",
						ticket.last_update || "",
						renderStatusBadge(ticket.status) || "",
					];

					var $tr = $("<tr>").attr("data-id", ticket.id);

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

function renderStatusBadge(status) {
	const s = (status || "").toString().trim().toLowerCase();
	const clsMap = {
		// Ticket Status
		pending: "bg-warning text-dark",
		done: "bg-success",
		"in progress": "bg-info",
		cancelled: "bg-danger",
		// Employee Status
		is_active: "bg-success",
		is_archived: "bg-danger",
		is_deleted: "bg-danger",
	};
	const cls = clsMap[s] || "bg-secondary";
	const label = status || "Unknown";
	return `<span class="badge rounded-pill ${cls}">${label}</span>`;
}
