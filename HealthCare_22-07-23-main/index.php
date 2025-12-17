<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/remixicon@3.4.0/fonts/remixicon.css" rel="stylesheet" />
  <link rel="stylesheet" href="styles.css" />
  <title>Online Doctor Appointment Booking System</title>
</head>

<body>
  <header>
    <nav class="section__container nav__container">
      <div class="nav__logo">AP4<span>Health</span></div>
      <ul class="nav__links">
        <li class="link"><a href="#home">Home</a></li>
        <li class="link"><a href="#about">About Us</a></li>
        <li class="link"><a href="#why-choose-us">Why Choose Us</a></li>
        <li class="link"><a href="#service">Services</a></li>
        <li class="link"><a href="#doctors">Our Doctors</a></li>
       <!-- <li class="link"><a href="#blog">Blog</a></li> -->
      </ul>
      <a class="btn" href="login.php">Log In</a>
    </nav>

    <div class="section__container header__container" id="home">
      <div class="header__content">
        <h1>Welcome to Online Doctor Appointment Booking system</h1>
        <p>
          Your trusted platform for hassle-free online doctor appointment booking. Easily
          search for top-rated doctors, explore specialties, check availability, and book appointments in just a few
          clicks. Whether you need a general check-up or a specialist consultation, we've got you covered! Stay healthy,
          stay connected.
        </p>

      </div>
      <div class="header__form">
        <form>
          <h4>Book Now</h4>

          <a class="btn form__btn" href="book-appointment.php">Book Appointment</a>
        </form>
      </div>
    </div>
  </header>

  <section class="section__container service__container" id="service">
    <div class="service__header">
      <div class="service__header__content">
        <h2 class="section__header">Our Special service</h2>
        <p>
          Beyond simply providing medical care, our commitment lies in
          delivering unparalleled service tailored to your unique needs.
        </p>
      </div>
    </div>
    <div class="service__grid">

      <div class="service__card">
        <span><i class="ri-bank-card-line"></i></span>
        <h4>Secure Payment System</h4>
        <p>
          Multiple payment options including credit/debit cards, Google Pay, Paytm, and net banking with SSL encryption
          for secure transactions.
        </p>
        <a href="payment.php">Learn More</a>
      </div>
      <div class="service__card">
        <span><i class="ri-notification-4-line"></i></span>
        <h4>Automated Reminders</h4>
        <p>
          Never miss an appointment with our automated email and SMS reminders sent 24 hours before your scheduled
          visit.
        </p>
        <a href="book-appointment.php">Learn More</a>
      </div>
      <div class="service__card">
        <span><i class="ri-shield-check-line"></i></span>
        <h4>Security Measures</h4>
        <p>
          Your data is protected with industry-standard encryption and security protocols to ensure your personal and
          medical information remains confidential.
        </p>
        <a href="security.php">Learn More</a>
      </div>
      <div class="service__card">
        <span><i class="ri-star-smile-line"></i></span>
        <h4>Doctor Reviews</h4>
        <p>
          Read authentic patient reviews and ratings to make informed decisions about your healthcare provider.
        </p>
        <a href="doctor-reviews.php">Learn More</a>
      </div>
    </div>
  </section>

  <section class="section__container about__container" id="about">
    <div class="about__content">
      <h2 class="section__header">About Us</h2>
      <p>
        Welcome to Doctor Appointment Booking System, your trusted partner in healthcare. Our mission is to make quality
        services accessible and convenient for everyone. With our innovative online platform, you can book appointments
        with highly qualified doctors and healthcare professionals at your convenience.
      </p>
      <p>
        Our mission is to eliminate long waiting times and the complexities of traditional appointment scheduling. With
        Online Doctor Appointment booking System, you can effortlessly book appointments with trusted doctors, ensuring
        you get the care you
        need when you need it.
      </p>
      <p>
        Experience the ease of modern healthcare with our intuitive platform, designed to put convenience and efficiency
        at the forefront. Let us help you take control of your time and health with just a few clicks.
      </p>
    </div>
    <div class="about__image">
      <img src="assets/about.jpg" alt="about" />
    </div>
  </section>

  <section class="section__container why__container" id="why-choose-us">
    <div class="why__image">
      <img src="assets/choose-us.jpg" alt="why choose us" />
    </div>
    <div class="why__content">
      <h2 class="section__header">Why Choose Us</h2>
      <p>
        With a steadfast commitment to your well-being, our team of highly
        trained healthcare professionals ensures that you receive nothing
        short of exceptional patient experiences.
      </p>
      <div class="why__grid">
        <span><i class="ri-hand-heart-line"></i></span>
        <div>
          <h4>Intensive Care</h4>
          <p>
            Our Intensive Care Unit is equipped with advanced technology and
            staffed by team of professionals
          </p>
        </div>
        <span><i class="ri-truck-line"></i></span>
        <div>
          <h4>Free Ambulance Car</h4>
          <p>
            A compassionate initiative to prioritize your health and
            well-being without any financial burden.
          </p>
        </div>
        <span><i class="ri-hospital-line"></i></span>
        <div>
          <h4>Medical and Surgical</h4>
          <p>
            Our Medical and Surgical services offer advanced healthcare
            solutions to address medical needs.
          </p>
        </div>
      </div>
    </div>
  </section>

  <section class="section__container doctors__container" id="doctors">
    <div class="doctors__header">
      <div class="doctors__header__content">
        <h2 class="section__header">Our Special Doctors</h2>
        <p>
          We take pride in our exceptional team of doctors, each a specialist
          in their respective fields.
        </p>
      </div>
      <div class="doctors__nav">
        <span><i class="ri-arrow-left-line"></i></span>
        <span><i class="ri-arrow-right-line"></i></span>
      </div>
    </div>
    <div id="loading-doctors" class="loading" style="text-align: center; padding: 40px; color: #666;">
      <i class="ri-loader-4-line"></i> Loading doctors...
    </div>
    <div id="doctors-grid" class="doctors__grid" style="display: none;">
      <!-- Doctors will be loaded here dynamically -->
    </div>
    <div id="no-doctors" style="text-align: center; padding: 40px; color: #666; display: none;">
      <i class="ri-user-line" style="font-size: 3rem; margin-bottom: 20px;"></i>
      <h3>No doctors available at the moment</h3>
      <p>Please check back later or contact us for assistance.</p>
    </div>
  </section>

  <script>
    // Load doctors when page loads
    document.addEventListener('DOMContentLoaded', function () {
      loadDoctors();
    });

    function loadDoctors() {
      fetch('process/get_doctors.php')
        .then(response => response.json())
        .then(data => {
          const loadingDiv = document.getElementById('loading-doctors');
          const doctorsGrid = document.getElementById('doctors-grid');
          const noDoctorsDiv = document.getElementById('no-doctors');

          loadingDiv.style.display = 'none';

          if (data.success && data.doctors.length > 0) {
            doctorsGrid.innerHTML = '';

            data.doctors.forEach(doctor => {
              const doctorCard = createDoctorCard(doctor);
              doctorsGrid.appendChild(doctorCard);
            });

            doctorsGrid.style.display = 'grid';
          } else {
            noDoctorsDiv.style.display = 'block';
          }
        })
        .catch(error => {
          console.error('Error:', error);
          document.getElementById('loading-doctors').style.display = 'none';
          document.getElementById('no-doctors').style.display = 'block';
        });
    }

    function createDoctorCard(doctor) {
      const card = document.createElement('div');
      card.className = 'doctors__card';

      card.innerHTML = `
        <div class="doctors__card__image">
          <img src="${doctor.profile_image}" alt="${doctor.name}" onerror="this.src='assets/doctor-default.jpg'" />
          <div class="doctors__socials">
            <span><i class="ri-instagram-line"></i></span>
            <span><i class="ri-facebook-fill"></i></span>
            <span><i class="ri-heart-fill"></i></span>
            <span><i class="ri-twitter-fill"></i></span>
          </div>
        </div>
        <h4><a href="doctor-profile.php?id=${doctor.id}">${doctor.name}</a></h4>
        <p>${doctor.specialization}</p>
        <div class="doctor-rating">
          ${doctor.stars_html}
          <span>(${doctor.rating_display})</span>
        </div>
      `;

      return card;
    }
  </script>

  <footer class="footer">
    <div class="section__container footer__container">
      <div class="footer__col">
        <h3>AP4<span>Health</span></h3>
        <p>
          We are honored to be a part of your healthcare journey and committed
          to delivering compassionate, personalized, and top-notch care every
          step of the way.
        </p>
        <p>
          Trust us with your health, and let us work together to achieve the
          best possible outcomes for you and your loved ones.
        </p>
      </div>
      <div class="footer__col">
        <h4>About Us</h4>
        <p>Home</p>
        <p>About Us</p>
        <p>Work With Us</p>
        <!-- <p>Our Blog</p> -->
        <p>Terms & Conditions</p>
      </div>
      <div class="footer__col">
        <h4>Services</h4>
        <p>Search Doctors</p>
        <p>Advance Booking</p>
        <p>Privacy Policy</p>
        <p></p>
        <p></p>
      </div>
      <div class="footer__col">
        <h4>Contact Us</h4>
        <p>
          <!-- <i class="ri-map-pin-2-fill"></i> 123 Nana Varachha, Surat, Gujarat,India.-->
        </p>
        <p><i class="ri-mail-fill"></i> ap4health@gmail.com</p>
        <p><i class="ri-phone-fill"></i> +91 9876543210</p>
      </div>
    </div>
    <div class="footer__bar">
      <div class="footer__bar__content">
        <p>Copyright © 2024 Jay sudani. All rights reserved.</p>
        <div class="footer__socials">
          <span><i class="ri-instagram-line"></i></span>
          <span><i class="ri-facebook-fill"></i></span>
          <span><i class="ri-heart-fill"></i></span>
          <span><i class="ri-twitter-fill"></i></span>
        </div>
      </div>
    </div>
  </footer>
</body>

</html> 