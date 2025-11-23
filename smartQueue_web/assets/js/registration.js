$(document).ready(function () {
	userLogin();
	userRegister();
});

function userLogin() {
	$(document).on("submit", "#loginForm", function (event) {
		event.preventDefault();
		var form = $(this);
		var userEmail = form.find("#loginEmail").val();
		var userPassword = form.find("#loginPassword").val();

		console.log(userPassword);

		$.ajax({
			method: "POST",
			url: "phpscripts/login.php",
			data: {
				userEmail: userEmail,
				userPassword: userPassword,
			},
			dataType: "json",
			success: function (response) {
				if (response.status === "success") {
					$("button, input, select").prop("disabled", true);
					$("a")
						.addClass("disabled")
						.on("click", function (e) {
							e.preventDefault();
						});

					setTimeout(function () {
						window.location.href = "admin/dashboard";
					}, 3000);
				} else {
					console.log(response.message);
					alert(response.message);
				}
			},
			error: function (xhr, status, error) {
				console.log(error);
			},
		});
	});
}

function userRegister() {
	$(document).on("submit", "#signupForm", function (event) {
		event.preventDefault();
		var form = $(this);
		var fName = form.find("#fName").val();
		var lName = form.find("#lName").val();
		var email = form.find("#email").val();
		var password = form.find("#password").val();

		$.ajax({
			method: "POST",
			url: "phpscripts/signup.php",
			data: {
				fName: fName,
				lName: lName,
				email: email,
				password: password,
			},
			dataType: "json",
			success: function (response) {
				if (response.status === "success") {
					$("button, input, select").prop("disabled", true);
					$("a")
						.addClass("disabled")
						.on("click", function (e) {
							e.preventDefault();
						});

					setTimeout(function () {
						location.reload();
					}, 1500);
				} else {
					console.log(response.message);
					alert(response.message);
				}
			},
			error: function (xhr, status, error) {
				console.log(error);
			},
		});
	});
}
