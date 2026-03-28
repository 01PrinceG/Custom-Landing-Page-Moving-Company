<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Futuristic Neon Landing</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    
    body {
      background: radial-gradient(circle at 20% 30%, rgba(0,255,255,0.06), transparent 40%),
                  radial-gradient(circle at 80% 70%, rgba(255,0,204,0.06), transparent 40%),
                  #0a0a0f;
      background-repeat: no-repeat;
      background-attachment: fixed;
    }

    @keyframes gradientMove {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .glass {
      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(12px);
      border: 1px solid rgba(255,255,255,0.2);
    }

    .neon-text {
      color: #eaeaf0;
      text-shadow: 0 0 4px rgba(0,255,255,0.4), 0 0 8px rgba(0,255,255,0.25);
    }

    .cta {
      background: linear-gradient(135deg, #ff7a00, #ffb347);
      color: white;
      box-shadow: 0 0 6px rgba(255,122,0,0.5);
    }
    




.container {
    max-width: 480px;
    margin-top: 2;
    padding: 20px;
    background: transparent;
    border-radius: 15px;
    padding-bottom: 20px;
    padding-right: 20;
}


h1, h2, h3 {
    text-align: center;
    margin-bottom: 15px;
}

p {
    line-height: 1.5;
    font-size: 15px;
}



/* ----------------------------------------------------
   TOGGLE BUTTONS
---------------------------------------------------- */

.toggle-wrapper {
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;
}

.toggle-btn {
    flex: 1;
    padding: 12px;
    border: 1px solid #ccc;
    background: #FF9420;
    cursor: pointer;
    font-size: 16px;
}

.toggle-btn.active {
    background: #0073ff;
    color: #fff;
    border-color: #0073ff;
}



/* ----------------------------------------------------
   FORM ELEMENTS
---------------------------------------------------- */

label {
    display: block;
    margin-top: 12px;
    font-weight: bold;
}

input, select {
    width: 100%;
    padding: 10px;
    margin-top: 6px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

input:focus, select:focus {
    border-color: #0073ff;
    outline: none;
}




/* ----------------------------------------------------
   MULTI-STEP FORM
---------------------------------------------------- */

.multi-step-form .form-step {
    display: none;
}

.multi-step-form .form-step.active {
    display: block;
}

.next-step, .prev-step, .submit-btn {
    width: 100%;
    padding: 12px;
    margin-top: 20px;
    border: none;
    background:linear-gradient(135deg, #ff7a00, #ffb347); ;
    color: #fff;
    font-size: 16px;
    cursor: pointer;
    border-radius: 4px;
}

.prev-step {
    background: #555;
}

.submit-btn {
    background: #00a82d;
}

.submit-btn:hover {
    background: #009326;
}



/* ----------------------------------------------------
   CONSENT BOX
---------------------------------------------------- */

.consent-box {
    margin-top: 20px;
    font-size: 14px;
    display: flex;
    align-items: flex-start;
}

.consent-box input {
    width: auto;
    margin-right: 10px;
}




/* ----------------------------------------------------
   AUDIO FORM
---------------------------------------------------- */

.audio-form .recording-controls {
    text-align: center;
    margin-bottom: 20px;
}

.record-btn {
    width: 100%;
    padding: 14px;
    font-size: 18px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    margin-bottom: 10px;
}

.record-btn.start {
    background: #ff3b30;
    color: #fff;
}

.record-btn.stop {
    background: #555;
    color: #fff;
}

.record-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.timer {
    font-size: 22px;
    margin-top: 10px;
    font-weight: bold;
}

.status {
    margin-top: 8px;
    font-size: 14px;
}


/* ----------------------------------------------------
   HR DIVIDER
---------------------------------------------------- */

hr {
    margin: 25px 0;
    border: none;
    border-top: 1px solid #ddd;
}


/* ----------------------------------------------------
   AUDIO FORM INPUT STYLING
---------------------------------------------------- */
/* Basic styling for all text inputs and selects */
.audio-form input[type="text"],
.audio-form input[type="email"],
.audio-form input[type="tel"],
.audio-form input[type="date"],
form.audio-form select {
    width: 100%;
    padding: 10px 15px;
    margin-bottom: 15px;
    border: 2px solid #ccc;
    border-radius: 8px;
    font-size: 16px;
    transition: all 0.3s ease;
    background-color: transparent;
    color: #333;
    outline: none;
}

/* Focused input styling */
form.audio-form input[type="text"]:focus,
form.audio-form input[type="email"]:focus,
form.audio-form input[type="tel"]:focus,
form.audio-form input[type="date"]:focus,
form.audio-form select:focus {
    border-color: #ff7f50; /* Orange border on focus */
    box-shadow: 0 0 8px rgba(255, 127, 80, 0.5); /* Glowy effect */
    background-color: #fffbe6; /* Light yellow background on focus */
}

/* Styling for select dropdowns */
form.audio-form select {
    appearance: none; /* Remove default arrow */
    background: #f0f0f0 url("data:image/svg+xml;charset=US-ASCII,%3Csvg%20fill%3D%22%23333%22%20height%3D%2212%22%20viewBox%3D%220%200%204%205%22%20width%3D%2212%22%20xmlns%3D%22http://www.w3.org/2000/svg%22%3E%3Cpath%20d%3D%22M2%200L0%202h4L2%200zM2%205l2-2H0l2%202z%22/%3E%3C/svg%3E") no-repeat right 10px center;
    background-size: 12px;
    cursor: pointer;
}

/* Optional: Hover effect for inputs and selects */
form.audio-form input[type="text"]:hover,
form.audio-form input[type="email"]:hover,
form.audio-form input[type="tel"]:hover,
form.audio-form input[type="date"]:hover,
form.audio-form select:hover {
    border-color: #ffa07a; /* Lighter orange on hover */
}




/* ----------------------------------------------------
   MANUAL FORM INPUT STYLING
---------------------------------------------------- */
/* Basic styling for all text inputs and selects */
.multi-step-form input[type="text"],
.multi-step-form input[type="email"],
.multi-step-form input[type="tel"],
.multi-step-form input[type="date"],
form.multi-step-form select {
    width: 100%;
    padding: 10px 15px;
    margin-bottom: 15px;
    border: 2px solid #ccc;
    border-radius: 8px;
    font-size: 16px;
    transition: all 0.3s ease;
    background-color: transparent;
    color: #333;
    outline: none;
}

/* Focused input styling */
form.multi-step-form input[type="text"]:focus,
form.multi-step-form input[type="email"]:focus,
form.multi-step-form input[type="tel"]:focus,
form.multi-step-form input[type="date"]:focus,
form.multi-step-form select:focus {
    border-color: #ff7f50; /* Orange border on focus */
    box-shadow: 0 0 8px rgba(255, 127, 80, 0.5); /* Glowy effect */
    background-color: #fffbe6; /* Light yellow background on focus */
}

/* Styling for select dropdowns */
form.multi-step-form select {
    appearance: none; /* Remove default arrow */
    background: #f0f0f0 url("data:image/svg+xml;charset=US-ASCII,%3Csvg%20fill%3D%22%23333%22%20height%3D%2212%22%20viewBox%3D%220%200%204%205%22%20width%3D%2212%22%20xmlns%3D%22http://www.w3.org/2000/svg%22%3E%3Cpath%20d%3D%22M2%200L0%202h4L2%200zM2%205l2-2H0l2%202z%22/%3E%3C/svg%3E") no-repeat right 10px center;
    background-size: 12px;
    cursor: pointer;
}

/* Optional: Hover effect for inputs and selects */
form.multi-step-form input[type="text"]:hover,
form.multi-step-form input[type="email"]:hover,
form.multi-step-form input[type="tel"]:hover,
form.multi-step-form input[type="date"]:hover,
form.multi-step-form select:hover {
    border-color: #ffa07a; /* Lighter orange on hover */
}

  </style>
   <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <!-- Scripts -->
    <script src="assets/js/ui-controls.js" defer></script>
    <script src="assets/js/form-handler.js" defer></script>
    <script src="assets/js/recorder.js" defer></script>
</head>
<body class="text-white font-sans">

  <!-- Navbar -->
  <header class="flex justify-between items-center p-6 glass">
    <img src="assets/images/logo.png" alt="Logo" class="h-10 w-auto" />
    <nav class="space-x-6">
      <a href="#" class="hover:text-orange-400">About Us</a>
      <a href="#" class="hover:text-orange-400">Our Services</a>
      <a href="#" class="hover:text-orange-400">Why Choose Us</a>
      <a href="#" class="cta px-4 py-2 rounded-full">Get Started</a>
    </nav>
  </header>

  <!-- Hero Section -->
  <section class="flex flex-col md:flex-row items-center justify-between p-10 md:p-20">
    <div class="max-w-lg">
      <h2 style="text-align: left; font-size: 50px; line-height:50px; font-weight: bold; margin-bottom: 1.5rem;" class="neon-text">
        Get Your Home Moved @ Exclusive Discount
        </h2>
      <p class="mb-6 text-lg text-gray-200">
        We help you secure a home moving quote directly from AnyVan with at least £20 extra discount. You’ll also see a full month of availability options, so you can choose the cheapest and most convenient moving date.
      </p>
      <div class="space-x-4">
        <button class="cta px-6 py-3 rounded-full">Start Now</button>
        <button class="border border-white px-6 py-3 rounded-full hover:bg-white hover:text-black">
          Learn More
        </button>
      </div>
    </div>

    <div class="mt-10 md:mt-0 flex justify-center">
      <img src="https://images.unsplash.com/photo-1526378722484-bd91ca387e72" alt="Futuristic" class="rounded-2xl shadow-xl w-full max-w-md object-cover" />
    </div>
  </section>

  <!-- Form Section -->
  <section class="p-10 md:p-20">
    <div class="grid md:grid-cols-2 gap-10 items-center">
      <!-- Form Placeholder -->
      <div class="glass p-8 rounded-2xl">
        <!-- PASTE YOUR FORM CODE BELOW -->
         <div class="container">

        <section class="hero">
            <h1 class="text-3xl md:text-4xl font-bold neon-text mb-4">Get Your Discounted Moving Quotes</h1>
            <p>Choose how you want to tell us about your move.</p>
        </section>

        <!-- Toggle Buttons -->
        <div class="toggle-wrapper">
            <button id="manualToggle" class="toggle-btn active">Fill in Form</button>
            <button id="audioToggle" class="toggle-btn">Record Your Move 🎤</button>
        </div>

        <!-- Manual Form -->
        <div id="manualFormWrapper">
            <?php include 'templates/manual-form.php'; ?>
        </div>

        <!-- Audio Form -->
        <div id="audioFormWrapper" style="display:none;">
            <?php include 'templates/audio-form.php'; ?>
        </div>

    </div>
        <div class="text-gray-400 text-center">Your form will appear here</div>
      </div>

      <!-- Text Content -->
      <div>
        <h2 class="text-3xl md:text-4xl font-bold neon-text mb-4">
          Get Your Free Moving Quote
        </h2>
        <p class="text-gray-300 mb-4">
          Fill out the form and let us handle the rest. We’ll connect you with a trusted moving partner quickly and effortlessly.
        </p>
        <p class="text-gray-400">
          No stress, no endless searching — just fast, reliable service tailored to your needs.
        </p>
      </div>
    </div>
  </section>

  <!-- About Us Overview -->
  <section class="p-10 md:p-20">
    <div class="glass p-8 md:p-12 rounded-2xl max-w-4xl mx-auto text-center">
      <h2 class="text-3xl md:text-4xl font-bold neon-text mb-4">ABOUT US</h2>
      <h3 class="text-xl md:text-2xl font-semibold mb-4 text-orange-400">Fast & Affordable Moving Services</h3>
      <p class="text-gray-300 leading-relaxed">
        We take pride in the repeat business and referrals we earn, a testament to the confidence our customers place in us. Our strength lies in our deep local knowledge of the area we serve and our strong partnerships with businesses such as local self-storage providers and packaging suppliers.
      </p>
    </div>
  </section>

  <!-- Our Services -->
  <section class="p-10 md:p-20">
    <div class="text-center mb-10">
      <h2 class="text-3xl md:text-4xl font-bold neon-text">Our Services</h2>
      <p class="text-gray-300 mt-4 max-w-2xl mx-auto">
        We offer a comprehensive range of moving services across UK and beyond, aiming to ensure every step of your relocation is hassle free! From local to long distance moves, as some of the best movers in London, we’re here to make it simple.
      </p>
    </div>
    <div class="grid md:grid-cols-3 gap-8">
      <div class="glass p-6 rounded-xl text-center">🚚 Local Moves</div>
      <div class="glass p-6 rounded-xl text-center">🌍 Long Distance</div>
      <div class="glass p-6 rounded-xl text-center">📦 Packing & Storage</div>
    </div>
  </section>

  <!-- Why Choose Us -->
  <section class="p-10 md:p-20">
    <div class="glass p-8 md:p-12 rounded-2xl max-w-4xl mx-auto">
      <h2 class="text-3xl md:text-4xl font-bold neon-text mb-4 text-center">Why Choose Us</h2>
      <h3 class="text-xl text-orange-400 text-center mb-6">Trusted, Fast & Affordable</h3>
      <p class="text-gray-300 mb-6 text-center">
        iHateMoving offers reliable and affordable moving services across and the surrounding areas. Our experienced team ensures your home, office, or storage move is stress-free, on-time, and handled with care. We pride ourselves on flexibility, customer satisfaction, and transparent pricing.
      </p>
      <ul class="space-y-3 text-gray-300">
        <li>✔ Full month of availability options</li>
        <li>✔ At least<strong> £20 extra </strong>discount applied</li>
        <li>✔ Insurance included on eligible bookings</li>
        <li>✔ Simple, fast, no obligation</li>
      </ul>
    </div>
  </section>

  <!-- Message Section -->
  <section class="p-10 md:p-20 text-center">
    <div class="glass p-10 rounded-2xl max-w-4xl mx-auto">
      <h2 class="text-3xl md:text-4xl font-bold neon-text mb-6">Moving is a Headache...We Make It Simple</h2>
      <p class="text-gray-300 leading-relaxed">
        Forget spending hours comparing moving companies, chasing quotes, and worrying about availability. With iHateMoving, everything is handled for you — quickly, simply, and stress-free. We connect you directly with a trusted moving partner, helping you find the best option for your needs while unlocking exclusive savings you won’t find elsewhere.
      </p>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="text-center p-20">
    <h2 class="text-4xl neon-text mb-6">Ready to Moveout?</h2>
    <button class="cta px-8 py-4 rounded-full text-lg">Call Us Now</button>
  </section>

  <!-- Footer -->
  <footer class="text-center p-6 glass">
    <p>© 2026 iHateMoving. All rights reserved.</p>
  </footer>

</body>
</html>
