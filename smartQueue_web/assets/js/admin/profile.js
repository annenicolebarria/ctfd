$(document).ready(function () {
	profilePopover();
	changePassword();
});

function profilePopover() {
	$(document)
		.off("click", ".secAdmin__profile")
		.on("click", ".secAdmin__profile", function (e) {
			e.preventDefault();
			var $btn = $(this);

			var name = $btn.data("name") || "John Doe";
			var email = $btn.data("email") || "johndoe@gmail.com";
			var initials = name
				.toString()
				.split(/\s+/)
				.map((s) => s[0] || "")
				.join("")
				.slice(0, 2)
				.toUpperCase();

			var content = `
        <div class="profileCard">
          <div class="profileCard__top">
            <div class="profileCard__avatar">${initials}</div>
            <div>
              <div class="profileCard__name">${name}</div>
              <div class="profileCard__email">${email}</div>
            </div>
          </div>
          <button type="button" class="btn btn-primary w-100 profileCard__change">Change password</button>
        </div>
      `;

			var wasShown = !!$btn.attr("aria-describedby");
			var inst = bootstrap.Popover.getInstance($btn[0]);

			if (wasShown && inst) {
				inst.hide();
				return;
			}

			// (re)create with sanitize disabled so <button> stays
			if (!inst) {
				inst = new bootstrap.Popover($btn[0], {
					container: "body",
					html: true,
					content: content,
					placement: "right",
					trigger: "manual",
					customClass: "profile-popover",
					sanitize: false, // <-- important
					template:
						'<div class="popover profile-popover" role="tooltip">' +
						'  <div class="popover-arrow"></div>' +
						'  <div class="popover-body p-0"></div>' +
						"</div>",
				});
			} else {
				if (typeof inst.setContent === "function") {
					inst.setContent({ ".popover-body": content });
				} else {
					inst.dispose();
					inst = new bootstrap.Popover($btn[0], {
						container: "body",
						html: true,
						content: content,
						placement: "right",
						trigger: "manual",
						customClass: "profile-popover",
						sanitize: false, // <-- important
						template:
							'<div class="popover profile-popover" role="tooltip">' +
							'  <div class="popover-arrow"></div>' +
							'  <div class="popover-body p-0"></div>' +
							"</div>",
					});
				}
			}

			inst.show();

			$(document)
				.off("mousedown.profilepop")
				.on("mousedown.profilepop", function (ev) {
					var tip = document.querySelector(".profile-popover.show");
					if (!tip) {
						$(document).off("mousedown.profilepop");
						return;
					}
					if (!tip.contains(ev.target) && !$btn[0].contains(ev.target)) {
						inst.hide();
						$(document).off("mousedown.profilepop");
					}
				});
		});
}

function changePassword() {
	$(document)
		.off("click", ".profileCard__change")
		.on("click", ".profileCard__change", function () {
			var mEl = document.getElementById("modalChangePassword");
			var $m = $("#modalChangePassword");
			$m.find(".form-current, .form-new, .form-confirm").val("");
			var bsM = bootstrap.Modal.getOrCreateInstance(mEl);
			bsM.show();
		});

	$(document)
		.off("click", "#modalChangePassword .btn-change-password")
		.on("click", "#modalChangePassword .btn-change-password", function () {
			var $m = $("#modalChangePassword");
			var current = $m.find(".form-current").val().trim();
			var pw1 = $m.find(".form-new").val();
			var pw2 = $m.find(".form-confirm").val();

			if (!current || !pw1 || !pw2) {
				alert("All fields are required.");
				return;
			}
			if (pw1.length < 8) {
				alert("New password must be at least 8 characters.");
				return;
			}
			if (pw1 !== pw2) {
				alert("Passwords do not match.");
				return;
			}

			var $btn = $(this).prop("disabled", true).text("Updating...");

			$.ajax({
				method: "POST",
				url: "../phpscripts/admin/change-password.php",
				data: { currentPassword: current, newPassword: pw1 },
				dataType: "json",
				success: function (res) {
					if (res.status === "success") {
						bootstrap.Modal.getInstance(
							document.getElementById("modalChangePassword")
						).hide();
						alert("Password updated.");
					} else {
						alert(res.message || "Update failed.");
					}
					$btn.prop("disabled", false).text("Update Password");
				},
				error: function (xhr, status, error) {
					console.log("AJAX Error:", error);
					$btn.prop("disabled", false).text("Update Password");
				},
			});
		});
}
