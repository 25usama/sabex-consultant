<!-- ====== SABEX Footer Section ====== -->
<footer class="footer bg-dark text-light pt-5 pb-3 mt-5">
  <div class="container">
    <div class="row gy-5 gx-4 align-items-start justify-content-center">

      <!-- Company Info -->
      <div class="col-lg-4 col-md-6 text-md-start text-center">
        <div class="footer-logo mb-4">
          <img src="../../assets/images/LOGO.png" alt="SABEX Logo" class="img-fluid" style="max-width:170px;">
        </div>
        <ul class="list-unstyled footer-contact small">
          <li class="mb-2 foot-strong">
            <i class="bi bi-geo-alt-fill me-2 text-primary"></i>
            <strong class="foot-strong">Address:</strong>
            <p class="foot-para">JK Shopping Mall, Abdara Road Main Stop, Opp. Azam Tower, University Road, Peshawar.</p>
          </li>
          <li class="mb-2 foot-strong">
            <i class="bi bi-telephone-fill me-2 text-primary"></i>
            <strong class="foot-strong">Phone: </strong>
            <p class="para-num">+923331234567</p>
          </li>
          <li class="foot-strong">
            <i class="bi bi-envelope-fill me-2 text-primary"></i>
            <strong class="foot-strong">Email:</strong>
            <p class="para-num"> study@sabexedu.com</p>
          </li>
        </ul>
      </div>

      <!-- Our Services -->
      <div class="col-lg-4 col-md-6 text-md-start text-center">
        <h5 class="footer-title mb-4 text-uppercase fw-bold">Our Services</h5>
        <ul class="list-unstyled foot-list footer-links">
          <li class="mb-2"><a href="services/study-abroad.php">Study Abroad</a></li>
          <li class="mb-2"><a href="services/language-courses.php">Language Courses</a></li>
          <li class="mb-2"><a href="services/Docs-and-visa-filing.php">Docs & Visa Filing</a></li>
          <li class="mb-2"><a href="services/accomodation-assistance.php">Accommodation Assistance</a></li>
        </ul>
      </div>

      <!-- Social Media -->
      <div class="col-lg-4 col-md-12 text-md-start text-center">
        <h5 class="footer-title mb-4 text-uppercase fw-bold">Follow Us</h5>

        <div class="social-links mt-3 d-flex flex-wrap justify-content-md-start justify-content-center gap-3">
          <a href="#" class="social-icon"><i class="bi bi-facebook"></i></a>
          <a href="#" class="social-icon"><i class="bi bi-instagram"></i></a>
          <a href="#" class="social-icon"><i class="bi bi-linkedin"></i></a>
          <a href="#" class="social-icon"><i class="bi bi-youtube"></i></a>
        </div>
      </div>

    </div>
  </div>
</footer>


<!-- ====== Footer Styling ====== -->
<style>
  .footer {
    background: linear-gradient(135deg, #0b0b0b, #1a1a1a);
    color: #ccc;
    font-size: 15px;
  }

  /* --- Layout Balance --- */
  .footer .row>div {
    min-height: 260px;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
  }

  .footer-logo img {
    filter: brightness(1.2);
  }

  .footer-about {
    font-size: 14px;
    color: #aaa;
    line-height: 1.6;
  }

  .footer-title {
    color: #fff;
    border-left: 3px solid #f0b82c;
    padding-left: 10px;
    letter-spacing: 0.5px;
  }

  .footer-links {
    padding: 1rem;
    width: 100%;
    margin-top: 0;
  }

  .footer-links li {
    margin-bottom: 10px;
  }

  .footer-links a {
    color: #ccc;
    text-decoration: none;
    transition: 0.3s ease;
    display: block;
  }

  .footer-links a:hover {
    color: #f0b82c;
    transform: translateX(5px);
  }

  .footer-contact li {
    font-size: 14px;
    margin-bottom: 8px;
    line-height: 1.5;
  }

  .social-links a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #ccc;
    background: #222;
    width: 38px;
    height: 38px;
    font-size: 18px;
    border-radius: 50%;
    transition: all 0.3s ease;
  }

  .social-links a:hover {
    background: #f0b82c;
    color: #fff;
    transform: translateY(-3px);
  }

  hr {
    border-color: rgba(255, 255, 255, 0.1);
  }

  /* --- Responsive Adjustments --- */
  @media (max-width: 992px) {
    .footer .row>div {
      min-height: auto;
      text-align: center;
    }

    .footer-logo img {
      margin: 0 auto 15px;
    }

    .footer-contact {
      text-align: center;
    }

    .social-links {
      justify-content: center;
    }
  }

  @media (max-width: 576px) {
    .footer {
      text-align: center;
    }

    .footer-links a {
      font-size: 14px;
    }

    .footer-title {
      margin-top: 25px;
    }
  }
</style>

<!-- JavaScript for form submission and modal display -->
<script src="../../assets/js/jquery-3.6.0.js"></script>

<script src="../../assets/js/script.js"></script>

</body>

</html>