<?php
require_once("db.php");
require("functions.php");
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Inloggen / Aanmelden - Yoga Flow</title>
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600&display=swap" rel="stylesheet">
  
  <script src="https://cdn.tailwindcss.com"></script>
  
  <style>
    body {
      font-family: 'Poppins', system-ui, sans-serif;
      background: linear-gradient(135deg, #f0f7f5 0%, #e8f4f1 50%, #d1e8e2 100%);
    }
    
    .glass {
      background: rgba(255, 255, 255, 0.28);
      backdrop-filter: blur(24px);
      -webkit-backdrop-filter: blur(24px);
      border: 1px solid rgba(255, 255, 255, 0.25);
    }
    
    .input-glow {
      transition: all 0.35s ease;
    }
    
    .input-glow:focus {
      box-shadow: 0 0 0 8px rgba(181, 217, 206, 0.28);
      border-color: #B5D9CE;
    }
    
    .btn-primary {
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .btn-primary:hover {
      transform: translateY(-3px);
      box-shadow: 0 20px 40px rgba(181, 217, 206, 0.45);
    }
    
    .form-container {
      max-width: 520px;
      margin: 0 auto;
    }
    
    @media (min-width: 768px) {
      .form-container {
        max-width: 1100px;
      }
    }
  </style>
</head>
<body class="min-h-screen overflow-x-hidden pt-28 pb-24">

  <!-- === HEADER (voor alle pagina's, inclusief login/register) === -->
<header class="bg-white/85 backdrop-blur-md fixed w-full top-0 z-50 border-b border-[#E8F4F1]/60 shadow-sm">
  <nav class="max-w-7xl mx-auto px-5 sm:px-8 py-5 flex items-center justify-between">
    <!-- Logo -->
    <a href="index.html" class="flex items-center gap-3 group transition-all duration-300">
      <div class="w-10 h-10 bg-gradient-to-br from-[#B5D9CE] to-[#E8F4F1] rounded-full flex items-center justify-center shadow-sm group-hover:scale-110 transition-transform">
        <span class="text-xl font-light text-[#4A6B63]">Y</span>
      </div>
      <span class="text-2xl font-light text-[#4A6B63] tracking-tight">Yoga Flow</span>
    </a>

    <!-- Desktop navigatie -->
    <div class="hidden md:flex items-center gap-10">
      <a href="index.html" class="text-[#6B8780] hover:text-[#B5D9CE] transition font-light">Home</a>
      
      <div class="relative group">
        <a href="workouts.html" class="text-[#6B8780] hover:text-[#B5D9CE] transition font-light flex items-center gap-1">
          Workouts
          <svg class="w-4 h-4 opacity-60 group-hover:opacity-100 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
          </svg>
        </a>
        <div class="absolute top-full left-0 mt-3 w-64 bg-white/95 backdrop-blur-md rounded-2xl shadow-xl border border-[#E8F4F1]/70 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 py-4 px-6 space-y-3 text-sm">
          <a href="workouts.html#yoga" class="block text-[#6B8780] hover:text-[#B5D9CE] transition font-light">Yoga Flows</a>
          <a href="workouts.html#herstel" class="block text-[#6B8780] hover:text-[#B5D9CE] transition font-light">Herstel & Ontspanning</a>
          <a href="workouts.html#fysio" class="block text-[#6B8780] hover:text-[#B5D9CE] transition font-light">Fysio-oefeningen</a>
          <a href="workouts.html#versterking" class="block text-[#6B8780] hover:text-[#B5D9CE] transition font-light">Kracht & Stabiliteit</a>
        </div>
      </div>

      <a href="about.html" class="text-[#6B8780] hover:text-[#B5D9CE] transition font-light">Over Ons</a>
      <a href="contact.html" class="text-[#6B8780] hover:text-[#B5D9CE] transition font-light">Contact</a>
    </div>

    <!-- Auth buttons (rechts) -->
    <div class="hidden md:flex items-center gap-5">
      <a href="login.html" class="text-[#6B8780] hover:text-[#B5D9CE] transition font-light px-5 py-2">
        Inloggen
      </a>
      <a href="login.html#register" 
         class="bg-[#B5D9CE] hover:bg-[#A0C8BD] text-white px-7 py-3 rounded-full transition-all duration-300 font-light shadow-sm hover:shadow-md hover:scale-105">
        Word lid
      </a>
    </div>

    <!-- Mobiel menu knop -->
    <button id="mobile-menu-btn" class="md:hidden text-3xl text-[#4A6B63] focus:outline-none transition-transform active:scale-95">
      ☰
    </button>
  </nav>

  <!-- Mobiel menu (dropdown) -->
  <div id="mobile-menu" class="hidden md:hidden bg-white/95 backdrop-blur-lg border-t border-[#E8F4F1]/70 shadow-lg">
    <div class="max-w-7xl mx-auto px-6 py-8 space-y-6 text-center">
      <a href="index.html" class="block text-xl font-light text-[#4A6B63] hover:text-[#B5D9CE] transition">Home</a>
      
      <div class="space-y-4">
        <p class="text-lg font-light text-[#6B8780]">Workouts</p>
        <a href="workouts.html" class="block text-[#4A6B63] hover:text-[#B5D9CE] transition">Alle Workouts</a>
        <a href="workouts.html#yoga" class="block text-[#6B8780] hover:text-[#B5D9CE] transition pl-4 text-sm">Yoga Flows</a>
        <a href="workouts.html#herstel" class="block text-[#6B8780] hover:text-[#B5D9CE] transition pl-4 text-sm">Herstel & Ontspanning</a>
        <a href="workouts.html#fysio" class="block text-[#6B8780] hover:text-[#B5D9CE] transition pl-4 text-sm">Fysio-oefeningen</a>
        <a href="workouts.html#versterking" class="block text-[#6B8780] hover:text-[#B5D9CE] transition pl-4 text-sm">Kracht & Stabiliteit</a>
      </div>

      <a href="about.html" class="block text-xl font-light text-[#4A6B63] hover:text-[#B5D9CE] transition">Over Ons</a>
      <a href="contact.html" class="block text-xl font-light text-[#4A6B63] hover:text-[#B5D9CE] transition">Contact</a>

      <div class="pt-6 space-y-4">
        <a href="login.html" class="block w-full bg-white border border-[#B5D9CE] text-[#4A6B63] py-4 rounded-full transition hover:bg-[#F0F7F5]">
          Inloggen
        </a>
        <a href="login.html#register" class="block w-full bg-[#B5D9CE] text-white py-4 rounded-full transition hover:bg-[#A0C8BD]">
          Word lid
        </a>
      </div>
    </div>
  </div>
</header>
  <main class="px-5 sm:px-8 max-w-7xl mx-auto">
    <div class="text-center mb-16 md:mb-20">
      <h1 class="text-4xl sm:text-5xl md:text-6xl font-light mb-6 text-[#4A6B63]">
        Welkom bij <span class="text-[#B5D9CE] font-normal">Yoga Flow</span>
      </h1>
      <p class="text-xl md:text-2xl font-light text-[#6B8780] max-w-2xl mx-auto leading-relaxed">
        Log in of maak een account aan om toegang te krijgen tot al onze begeleide video's
      </p>
    </div>

    <div class="grid md:grid-cols-2 gap-10 lg:gap-16 form-container">
      
      <!-- === LOGIN FORM === -->
      <div class="glass rounded-3xl p-10 lg:p-12 shadow-2xl">
        <div class="text-center mb-10">
          <h2 class="text-3xl md:text-4xl font-light mb-3 text-[#4A6B63]">Inloggen</h2>
          <p class="text-[#6B8780] font-light text-lg">Bestaande leden: welkom terug</p>
        </div>

        <form id="loginForm" class="space-y-7" method="post" action="">
          <div>
            <label class="block text-sm font-light text-[#6B8780] mb-2.5">E-mailadres</label>
            <input 
              type="email" 
              name="email" 
              id="login_email"
               
              autocomplete="email"
              class="input-glow w-full px-6 py-5 rounded-2xl bg-white/60 border border-[#DDECE9]/70 text-lg placeholder-[#6B8780]/60 focus:outline-none"
              placeholder="jouw@email.nl"
            >
          </div>

          <div>
            <label class="block text-sm font-light text-[#6B8780] mb-2.5">Wachtwoord</label>
            <input 
              type="password" 
              name="password" 
              id="login_password"
               
              autocomplete="current-password"
              class="input-glow w-full px-6 py-5 rounded-2xl bg-white/60 border border-[#DDECE9]/70 text-lg placeholder-[#6B8780]/60 focus:outline-none"
              placeholder="••••••••"
            >
            <a href="#" class="text-sm text-[#B5D9CE] hover:text-[#A0C8BD] mt-2 block font-light">
              Wachtwoord vergeten?
            </a>
          </div>
          <?php if (!empty($login)) echo $login; ?>
          <button 
            type="submit"
            class="btn-primary w-full bg-gradient-to-r from-[#B5D9CE] to-[#A0C8BD] text-white py-5 rounded-2xl text-xl font-light tracking-wide shadow-lg"
          >
            Inloggen →
          </button>
        </form>
      </div>

      <!-- === REGISTER FORM === -->
      <div class="glass rounded-3xl p-10 lg:p-12 shadow-2xl">
        <div class="text-center mb-10">
          <h2 class="text-3xl md:text-4xl font-light mb-3 text-[#4A6B63]">Nieuw hier?</h2>
          <p class="text-[#6B8780] font-light text-lg">Maak een account en start met 7 dagen gratis</p>
        </div>

        <form id="registerForm" class="space-y-7" method="post">
          <div class="grid md:grid-cols-2 gap-6">
            <div>
              <label class="block text-sm font-light text-[#6B8780] mb-2.5">Voornaam</label>
              <input 
                type="text" 
                name="first_name" 
                 
                class="input-glow w-full px-6 py-5 rounded-2xl bg-white/60 border border-[#DDECE9]/70 text-lg placeholder-[#6B8780]/60 focus:outline-none"
                placeholder="Voornaam"
              >
            </div>
            <div>
              <label class="block text-sm font-light text-[#6B8780] mb-2.5">Achternaam</label>
              <input 
                type="text" 
                name="last_name" 
                 
                class="input-glow w-full px-6 py-5 rounded-2xl bg-white/60 border border-[#DDECE9]/70 text-lg placeholder-[#6B8780]/60 focus:outline-none"
                placeholder="Achternaam"
              >
            </div>
          </div>

          <div>
            <label class="block text-sm font-light text-[#6B8780] mb-2.5">E-mailadres</label>
            <input 
              type="email" 
              name="email" 
               
              autocomplete="email"
              class="input-glow w-full px-6 py-5 rounded-2xl bg-white/60 border border-[#DDECE9]/70 text-lg placeholder-[#6B8780]/60 focus:outline-none"
              placeholder="jouw@email.nl"
            >
          </div>

          <div>
            <label class="block text-sm font-light text-[#6B8780] mb-2.5">Wachtwoord</label>
            <input 
              type="password" 
              name="password" 
              id="register_password"
               
              minlength="8"
              autocomplete="new-password"
              class="input-glow w-full px-6 py-5 rounded-2xl bg-white/60 border border-[#DDECE9]/70 text-lg placeholder-[#6B8780]/60 focus:outline-none"
              placeholder="Minimaal 8 tekens"
            >
          </div>
          <?php if (!empty($echo)) echo $echo; ?>
          <div class="flex items-start gap-4 bg-white/40 p-5 rounded-2xl">
            <input 
              type="checkbox" 
              id="terms" 
              name="terms" 
               
              class="mt-1.5 w-5 h-5 text-[#B5D9CE] border-[#DDECE9] rounded focus:ring-[#B5D9CE]"
            >
            <label for="terms" class="text-sm text-[#6B8780] cursor-pointer select-none">
              Ik ga akkoord met de <a href="algemeene-voorwaarden.html" class="text-[#B5D9CE] hover:underline">algemene voorwaarden</a> 
              en accepteer de 7 dagen gratis proefperiode
            </label>
          </div>

          <button 
            type="submit"
            class="btn-primary w-full bg-gradient-to-r from-[#A0C8BD] to-[#B5D9CE] text-white py-5 rounded-2xl text-xl font-light tracking-wide shadow-lg"
          >
            Gratis starten →
          </button>
        </form>
      </div>
    </div>
  </main>

 <!-- === FOOTER (voor alle pagina's) === -->
<footer class="bg-[#4A6B63] text-white/90 py-16 px-5 sm:px-8 mt-auto">
  <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-12">
    
    <!-- Logo + korte beschrijving -->
    <div>
      <div class="flex items-center gap-3 mb-6">
        <div class="w-12 h-12 bg-gradient-to-br from-[#B5D9CE] to-[#E8F4F1] rounded-full flex items-center justify-center shadow-md">
          <span class="text-2xl font-light text-[#4A6B63]">Y</span>
        </div>
        <span class="text-3xl font-light">Yoga Flow</span>
      </div>
      <p class="text-sm leading-relaxed opacity-80 mb-6">
        Jouw rustige plek voor yoga, herstel, fysio en kracht.<br>
        Ontspanning en balans, op jouw tempo.
      </p>
      <div class="flex gap-5">
        <a href="#" class="opacity-80 hover:opacity-100 transition hover:scale-110">
          <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 1.366.062 2.633.326 3.608 1.301.975.975 1.24 2.242 1.301 3.608.058 1.266.069 1.646.069 4.85s-.012 3.584-.069 4.85c-.062 1.366-.326 2.633-1.301 3.608-.975.975-2.242 1.24-3.608 1.301-1.266.058-1.646.069-4.85.069s-3.584-.012-4.85-.069c-1.366-.062-2.633-.326-3.608-1.301-.975-.975-1.24-2.242-1.301-3.608-.058-1.266-.069-1.646-.069-4.85s.012-3.584.069-4.85c.062-1.366.326-2.633 1.301-3.608.975-.975 2.242-1.24 3.608-1.301 1.266-.058 1.646-.069 4.85-.069z"/>
            <path d="M12 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zm0 10.162a4 4 0 110-8 4 4 0 010 8z"/>
            <circle cx="18.406" cy="5.594" r="1.44"/>
          </svg>
        </a>
        <!-- Voeg eventueel Facebook, YouTube etc. toe -->
      </div>
    </div>

    <!-- Navigatie -->
    <div>
      <h3 class="text-lg font-light mb-6">Navigatie</h3>
      <ul class="space-y-3 text-sm opacity-80">
        <li><a href="index.html" class="hover:text-[#B5D9CE] transition">Home</a></li>
        <li><a href="workouts.html" class="hover:text-[#B5D9CE] transition">Workouts</a></li>
        <li><a href="about.html" class="hover:text-[#B5D9CE] transition">Over Ons</a></li>
        <li><a href="contact.html" class="hover:text-[#B5D9CE] transition">Contact</a></li>
      </ul>
    </div>

    <!-- Account & Lidmaatschap -->
    <div>
      <h3 class="text-lg font-light mb-6">Account</h3>
      <ul class="space-y-3 text-sm opacity-80">
        <li><a href="login.html" class="hover:text-[#B5D9CE] transition">Inloggen</a></li>
        <li><a href="login.html#register" class="hover:text-[#B5D9CE] transition">Lid worden</a></li>
        <li><a href="algemene-voorwaarden.html" class="hover:text-[#B5D9CE] transition">Algemene voorwaarden</a></li>
        <li><a href="privacy.html" class="hover:text-[#B5D9CE] transition">Privacybeleid</a></li>
      </ul>
    </div>

    <!-- Contact & Info -->
    <div>
      <h3 class="text-lg font-light mb-6">Contact</h3>
      <ul class="space-y-3 text-sm opacity-80">
        <li>Email: <a href="mailto:support@yogaflow.nl" class="hover:text-[#B5D9CE] transition">support@yogaflow.nl</a></li>
        <li>KvK: 12345678</li>
        <li>Locatie: Almere Stad</li>
        <li>© 2026 Yoga Flow</li>
      </ul>
    </div>
  </div>

  <!-- Onderaan copyright regel -->
  <div class="mt-16 pt-10 border-t border-white/20 text-center text-sm opacity-70">
    Met zorg gemaakt in Almere • Voor jouw welzijn en balans
  </div>
</footer>
</body>
</html>