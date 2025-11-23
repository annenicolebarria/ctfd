$(document).ready(function () {
	const $tbl = $("table");

	if (!$.fn.dataTable.isDataTable($tbl)) {
		$($tbl).DataTable({
			responsive: true,
			paging: true,
			searching: true,
		});
	}
});
