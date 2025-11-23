<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CMS Landing</title>

  <link rel="stylesheet" href="./resources/ol.css">
  <link rel="stylesheet" href="resources/fontawesome-all.min.css">
  <link href="resources/photon-geocoder-autocomplete.min.css" rel="stylesheet">
  <link rel="stylesheet" href="./resources/ol-layerswitcher.css">
  <link rel="stylesheet" href="./resources/qgis2web.css">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <link rel="stylesheet" href="login.css" />

  <!-- EmailJS -->
  <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>
</head>

<body>

  <!-- ======== NAVBAR ======== -->
  <nav class="navbar navbar-expand-lg navbar-light bg-warning sticky-top shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">
        <span class="d-none d-sm-inline">Blessed Saint John Memorial Gardens and Park</span>
        <span class="d-sm-none">BSJ Memorial Park</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Login</a>
          </li>
          <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#about">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="#appointment">Contact Us</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- ======== HOME SECTION ======== -->
  <section id="home" class="home-hero d-flex align-items-center justify-content-center text-center">
    <div class="hero-overlay"></div>
    <div class="container position-relative">
      <h1 class="fw-bold mb-3 fade-in">Welcome to Blessed Saint John Memorial Gardens and Park</h1>
      <p class="lead fade-in-delay">
        A sacred place of peace, remembrance, and reflection. Explore our memorial grounds and locate available lots
        with ease.
      </p>
      <a href="#map-section" class="btn btn-warning fw-semibold mt-4 shadow-sm px-4 py-2">
        View Interactive Map
      </a>
    </div>
  </section>

  <!-- ======== MAP SECTION ======== -->
  <section id="map-section" class="py-5 map-section">
    <div class="container">
      <div class="row align-items-center justify-content-center g-4 flex-lg-row-reverse">

        <!-- Right Column (Text) -->
        <div class="col-lg-5 col-md-6 text-lg-start text-center">
          <div class="map-info">
            <h3 class="fw-bold mb-2">Cemetery Interactive Map</h3>
            <p class="mb-0">
              View available lots, reserved plots, and landmarks across
              <strong>Blessed Saint John Memorial Gardens</strong>.
            </p>
          </div>
        </div>

        <!-- Left Column (Map) -->
        <div class="col-lg-7 col-md-6">
          <div class="map-container small-map ratio ratio-4x3 shadow-sm rounded-4 overflow-hidden">
            <div id="map">
              <div id="popup" class="ol-popup">
                <a href="#" id="popup-closer" class="ol-popup-closer"></a>
                <div id="popup-content"></div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ======== ABOUT SECTION ======== -->
  <section id="about" class="py-5 bg-light">
    <div class="container">
      <h2 class="mb-4 text-center">About Us</h2>
      <div class="row g-4 justify-content-center">
        <div class="col-md-6 col-lg-4">
          <div class="card shadow-sm about-card">
            <img src="2.jpg" class="card-img-top" alt="Garden 1" onclick="openModal(this)">
            <div class="card-body">
              <h5 class="card-title">Peaceful Environment</h5>
              <p class="card-text">Our memorial garden provides a serene and calm atmosphere for reflection and
                remembrance.</p>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="card shadow-sm about-card">
            <img src="1.jpg" class="card-img-top" alt="Garden 2" onclick="openModal(this)">
            <div class="card-body">
              <h5 class="card-title">Well-Maintained Grounds</h5>
              <p class="card-text">We ensure all plots, pathways, and landscapes are maintained beautifully.</p>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="card shadow-sm about-card">
            <img src="3.jpg" class="card-img-top" alt="Garden 3" onclick="openModal(this)">
            <div class="card-body">
              <h5 class="card-title">Supportive Staff</h5>
              <p class="card-text">Our team is ready to assist families with care and professionalism.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ======== IMAGE MODAL ======== -->
  <div id="modal" class="modal" onclick="closeModal()">
    <span class="close">&times;</span>
    <img id="modal-img" class="modal-content">
    <div id="caption"></div>
  </div>

  <!-- ======== CONTACT / INQUIRY SECTION ======== -->
  <section id="appointment" class="py-4 appointment-section">
    <div class="container">
      <h2 class="mb-2 text-center">Contact Us</h2>
      <p class="text-center mb-3">
        Have questions or would like to set an appointment?
        Send us a message and our staff will get back to you via email.
      </p>

      <div class="row justify-content-center">
        <div class="col-lg-8">
          <!-- Contact form -->
          <form id="contactForm" class="appointment-form">
            <div>
              <label for="user_name" class="required">Your Name</label>
              <input type="text" id="user_name" name="user_name" required aria-required="true" placeholder="Full name">
            </div>

            <div>
              <label for="user_email" class="required">Your Email</label>
              <input type="email" id="user_email" name="user_email" required placeholder="name@example.com">
            </div>

            <div>
              <label for="user_message" class="required">Message / Inquiry</label>
              <textarea id="user_message" name="user_message" rows="5" required
                placeholder="Type your question or appointment request here"></textarea>
            </div>

            <div id="contactMessage" class="text-danger small mt-2"></div>

            <div class="submit-container mt-3">
              <button type="submit" id="contactSubmit" class="submit-appointment">
                Send Message
              </button>
            </div>
          </form>

          <div class="mt-3 text-muted small">
            Note: A copy of the response will be sent to the email you’ve provided once the administrator or secretary
            replies.
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ======== EMAILJS + DATABASE SCRIPT ======== -->
  <script>
    // INIT EMAILJS
    (function () {
      emailjs.init("_fsZcnGCOzoa4Svwe");
    })();

    const contactForm = document.getElementById("contactForm");
    const contactMessage = document.getElementById("contactMessage");
    const contactSubmit = document.getElementById("contactSubmit");

    // 👉 path papunta sa cms.api/save_contact.php
    // adjust mo lang kung iba level ng folder ng file na ’to
    const SAVE_CONTACT_URL = "../../../../cms.api/save_contact.php";

    if (contactForm) {
      contactForm.addEventListener("submit", async function (e) {
        e.preventDefault();

        contactMessage.textContent = "";
        contactMessage.classList.remove("text-success");
        contactMessage.classList.add("text-danger");

        contactSubmit.disabled = true;
        contactSubmit.textContent = "Sending...";

        const name = document.getElementById("user_name").value.trim();
        const email = document.getElementById("user_email").value.trim();
        const message = document.getElementById("user_message").value.trim();

        if (!name || !email || !message) {
          contactMessage.textContent = "Please fill out all required fields.";
          contactSubmit.disabled = false;
          contactSubmit.textContent = "Send Message";
          return;
        }

        try {
          // 1) SAVE SA DATABASE (appointments table)
          const formData = new FormData();
          formData.append("user_name", name);
          formData.append("user_email", email);
          formData.append("user_message", message);

          const response = await fetch(SAVE_CONTACT_URL, {
            method: "POST",
            body: formData
          });

          if (!response.ok) {
            throw new Error("Failed to save your message. Server error.");
          }

          const data = await response.json();
          if (!data.success) {
            throw new Error(data.error || "Failed to save your message.");
          }

          // 2) SEND EMAIL VIA EMAILJS
          const SERVICE_ID = "service_6ang3rm";
          const TEMPLATE_ID = "template_5940x0e";

          // Format email body according to requirements
          const emailSubject = "New Client Inquiry Submission";
          const formattedEmailBody = `Dear Blessed Saint John Memorial Gardens and Park Management,

Good day. I am writing to submit an inquiry regarding your services. Please see the details of my concern below.

Client Information:

• Full Name: ${name}
• Email Address: ${email}

Inquiry Details:

${message}

I kindly request your assistance regarding this matter. Please feel free to respond through the contact information I have provided.

Thank you, and I look forward to your response.

Sincerely,
Client`;

          await emailjs.send(SERVICE_ID, TEMPLATE_ID, {
            user_name: name,
            user_email: email,
            user_message: message,
            email_subject: emailSubject,
            formatted_message: formattedEmailBody
          });

          // SUCCESS MESSAGE
          contactMessage.classList.remove("text-danger");
          contactMessage.classList.add("text-success");
          contactMessage.textContent =
            "Your message has been sent and recorded successfully. Please check your email for updates.";

          contactForm.reset();
        } catch (err) {
          console.error("Contact error:", err);
          contactMessage.classList.remove("text-success");
          contactMessage.classList.add("text-danger");
          contactMessage.textContent =
            "Something went wrong while sending your message. Please try again later.";
        } finally {
          contactSubmit.disabled = false;
          contactSubmit.textContent = "Send Message";
        }
      });
    }
  </script>

  <!-- ======== FOOTER ======== -->
  <footer class="text-center py-3">
    &copy; 2025 Blessed Saint John Memorial Gardens and Park. All Rights Reserved.
  </footer>

  <!-- ======== LOGIN MODAL ======== -->
  <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow-sm">
        <div class="modal-header bg-warning text-dark">
          <h5 class="modal-title fw-bold" id="loginModalLabel">Login to your Account</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <form id="loginForm">
            <div class="mb-3 position-relative">
              <i class="bi bi-envelope-fill input-icon"></i>
              <input type="text" id="email" class="form-control ps-5" placeholder="Email">
              <div class="text-danger small" id="emailError"></div>
            </div>
            <div class="mb-3 position-relative">
              <i class="bi bi-lock-fill input-icon"></i>
              <input type="password" id="password" class="form-control ps-5" placeholder="Password">
              <i class="bi bi-eye-slash password-toggle-icon" onclick="togglePassword()"></i>
              <div class="text-danger small" id="passwordError"></div>
            </div>
            <div class="text-center mb-2">
              <a href="../forgotPassword/forgotPassword.php">Forgot Password?</a>
            </div>

            <div id="serverMessage" class="mb-2"></div>
            <button type="submit" class="btn btn-warning w-100 fw-bold">Log In</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="resources/qgis2web_expressions.js"></script>
  <script src="./resources/functions.js"></script>
  <script src="./resources/ol.js"></script>
  <script src="./resources/ol-layerswitcher.js"></script>
  <script src="resources/photon-geocoder-autocomplete.min.js"></script>
  <script src="layers/nondescriptbuildings_1.js"></script>
  <script src="layers/geo_2.js"></script>
  <script src="styles/nondescriptbuildings_1_style.js"></script>
  <script src="styles/geo_2_style.js"></script>
  <script src="./layers/layers.js" type="text/javascript"></script>
  <script src="./resources/Autolinker.min.js"></script>
  <script src="./resources/qgis2web.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.min.js"></script>
  <script src="login.js"></script>
</body>

</html>