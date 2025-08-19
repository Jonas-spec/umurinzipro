@include('layouts.header')
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Booking Form</title>
  <style>
      * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #0A1128;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding: 20px;
    }

    .booking-section-container {
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding: 20px;
      gap: 20px;
      margin-top: 40px;
      flex-wrap: wrap;
      background: #0A1128;
      width: 100%;
      max-width: 50%;
      box-sizing: border-box;
    }

    /* Your original styles for the form */
    .booking-booking-form {
      background: #112240;
      padding: 30px 20px;
      border-radius: 8px;
      max-width: 100%;
      width: 100%;
      box-shadow: 0 4px 12px rgb(255 182 0 / 0.3);
    }

    .booking-booking-form h2 {
      color: white;
      font-family: 'Inter', sans-serif;
      font-size: 2rem; /* Slightly smaller for smaller container */
      font-weight: 600;
      margin-bottom: 25px;
      text-align: center;
    }

    .booking-booking-form label {
      display: block;
      font-size: 1rem;
      font-weight: 600;
      color: #FFB600;
      margin-bottom: 8px;
      font-family: 'Inter', sans-serif;
    }

    .booking-booking-form input[type="text"],
    .booking-booking-form input[type="date"],
    .booking-booking-form input[type="number"],
    .booking-booking-form input[type="tel"] {
      width: 100%;
      padding: 10px 0 8px 0;
      border: none;
      border-bottom: 2px solid #ced4da;  /* Only bottom border */
      border-radius: 0; /* no rounding */
      margin-bottom: 20px;
      font-size: 1rem;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: transparent;
      color: white;
      transition: border-color 0.3s ease;
    }

    .booking-booking-form input[type="text"]:focus,
    .booking-booking-form input[type="date"]:focus,
    .booking-booking-form input[type="number"]:focus,
    .booking-booking-form input[type="tel"]:focus {
      outline: none;
      border-bottom-color: #FFB600;
      box-shadow: 0 2px 6px #FFB600a0;
      background: transparent;
      color: white;
    }

    /* New styles for country code select and phone container */
    .booking-phone-group {
      display: flex;
      gap: 10px;
      margin-bottom: 20px;
      align-items: center;
    }

    .booking-phone-code {
      background: #1264b6ff;
      border: none;
      border-bottom: 2px solid #3b3b3bff;
      color: white;
      font-size: 1rem;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      padding: 10px 8px 8px 8px;
      cursor: pointer;
      min-width: 90px;
      transition: border-color 0.3s ease;
    }

    .booking-phone-code:focus {
      outline: none;
      border-bottom-color: #FFB600;
      box-shadow: 0 2px 6px #FFB600a0;
      background: transparent;
      color: white;
    }

    .booking-booking-form input[type="checkbox"] {
      margin-right: 8px;
      transform: scale(1.2);
      vertical-align: middle;
      cursor: pointer;
    }

    .booking-booking-form .booking-consent-label {
      color: white;
      font-weight: 400;
      font-size: 0.95rem;
      font-family: 'Inter', sans-serif;
      cursor: pointer;
      display: flex;
      align-items: center;
      margin-bottom: 20px;
    }

    .booking-booking-form button {
      background-color: #FFB600;
      color: #0A1128;
      border: none;
      padding: 12px 20px;
      font-weight: 700;
      font-size: 1.2rem;
      border-radius: 6px;
      width: 100%;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .booking-booking-form button:hover {
      background-color: #e6a400;
    }

    /* Responsive text and container scaling */
    @media (max-width: 480px) {
      .booking-booking-form h2 {
        font-size: 1.6rem;
      }
      .booking-booking-form button {
        font-size: 1rem;
        padding: 10px 16px;
      }
      .booking-phone-group {
        flex-direction: column;
        align-items: stretch;
      }
      .booking-phone-code {
        min-width: 100%;
      }
    }
  </style>
</head>
<body>
  <section class="booking-section-container">
    <form class="booking-booking-form" method="POST" action="{{ route('bookings.store') }}">
      @csrf
      <h2>Booking Form</h2>

      <label for="full_name">Full Name</label>
      <input id="full_name" name="full_name" type="text" required placeholder="Your full name" />

      <label for="id_number">ID Number</label>
      <input id="id_number" name="id_number" type="text" required placeholder="Your ID number" />

      <label for="phone">Phone</label>
      <div class="booking-phone-group">
        <select name="country_code" id="country_code" class="booking-phone-code" required>
          <option value="+1">+1 USA</option>
          <option value="+44">+44 UK</option>
          <option value="+250" selected>+250 Rwanda</option>
          <option value="+254">+254 Kenya</option>
          <option value="+256">+256 Uganda</option>
          <option value="+255">+255 Tanzania</option>
          <option value="+27">+27 South Africa</option>
          <option value="+20">+20 Egypt</option>
          <!-- Add more country codes as needed -->
        </select>
        <input id="phone" name="phone" type="tel" required placeholder="7XX XXX XXX" pattern="\d{7,15}" title="Enter phone number without country code" />
      </div>

      <label for="site">Site</label>
      <input id="site" name="site" type="text" required placeholder="Site location" />

      <label for="preferred_date">Preferred Date</label>
      <input id="preferred_date" name="preferred_date" type="date" required />

      <label for="age">Age</label>
      <input id="age" name="age" type="number" required min="0" max="120" placeholder="Your age" />

      <label class="booking-consent-label" for="consent">
        <input id="consent" name="consent" type="checkbox" />
        I give my consent
      </label>

      <button type="submit">Submit Booking</button>
    </form>
  </section>
</body>
</html>
