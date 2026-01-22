<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: yoga_login.php");
    exit();
}


if (isset($_SESSION['email'])) {
    $sql = "SELECT premium_status FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $_SESSION['email']);
    $stmt->execute();
    $stmt->bind_result($premium_status);
    $stmt->fetch();
    $_SESSION['premium'] = ($premium_status == 1);
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Workouts - Yoga Flow | Begeleide Video's</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600&display=swap" rel="stylesheet">

  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    body { font-family: 'Poppins', system-ui, sans-serif; }
    .video-card { transition: all 0.4s ease; cursor: pointer; }
    .video-card:hover { transform: translateY(-10px) scale(1.025); box-shadow: 0 25px 60px -15px rgba(181,217,206,.4); }
    .play-btn { transition: all 0.35s ease; }
    .video-card:hover .play-btn { transform: scale(1.25); background-color: rgba(181,217,206,.95); }
    .hidden-card { display: none !important; }
    .premium-lock { position: absolute; top: 12px; right: 12px; background: rgba(0,0,0,.7); color: white; font-size: .75rem; padding: .4rem .85rem; border-radius: 9999px; backdrop-filter: blur(8px); }
  </style>
</head>
<body class="bg-gradient-to-b from-[#F9FCFB] to-[#F0F7F5] text-[#4A6B63] min-h-screen overflow-x-hidden">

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

  <main class="pt-28 pb-32 max-w-7xl mx-auto px-5 sm:px-8">

    <div class="text-center mb-16">
      <h1 class="text-4xl sm:text-5xl md:text-6xl font-light mb-6">
        Workouts met <span class="text-[#B5D9CE] font-normal">begeleide video’s</span>
      </h1>
      <p class="text-xl md:text-2xl font-light text-[#6B8780] max-w-3xl mx-auto">
        Yoga • Herstel • Fysio • Versterking – voor elk niveau
      </p>
    </div>

    <!-- FILTERS -->
    <div class="bg-white/75 backdrop-blur-md rounded-3xl p-8 mb-16 shadow-lg border border-[#E8F4F1]">
      <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-5 gap-5">
        <div>
          <label class="block text-sm font-light text-[#6B8780] mb-2">Type</label>
          <select id="filter-type" class="w-full rounded-2xl border border-[#DDECE9] bg-white/70 px-5 py-4 text-base focus:outline-none focus:ring-2 focus:ring-[#B5D9CE]/50">
            <option value="all">Alles</option>
            <option value="yoga">Yoga</option>
            <option value="herstel">Herstel</option>
            <option value="fysio">Fysio</option>
            <option value="versterking">Versterking</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-light text-[#6B8780] mb-2">Niveau</label>
          <select id="filter-level" class="w-full rounded-2xl border border-[#DDECE9] bg-white/70 px-5 py-4 text-base focus:outline-none focus:ring-2 focus:ring-[#B5D9CE]/50">
            <option value="all">Alles</option>
            <option value="beginner">Beginner</option>
            <option value="intermediate">Intermediate</option>
            <option value="advanced">Advanced</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-light text-[#6B8780] mb-2">Doel</label>
          <select id="filter-goal" class="w-full rounded-2xl border border-[#DDECE9] bg-white/70 px-5 py-4 text-base focus:outline-none focus:ring-2 focus:ring-[#B5D9CE]/50">
            <option value="all">Alles</option>
            <option value="ontspanning">Ontspanning</option>
            <option value="kracht">Kracht</option>
            <option value="mobiliteit">Mobiliteit</option>
            <option value="herstel">Herstel</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-light text-[#6B8780] mb-2">Duur</label>
          <select id="filter-duration" class="w-full rounded-2xl border border-[#DDECE9] bg-white/70 px-5 py-4 text-base focus:outline-none focus:ring-2 focus:ring-[#B5D9CE]/50">
            <option value="all">Alles</option>
            <option value="short">10-20 min</option>
            <option value="medium">20-35 min</option>
            <option value="long">35+ min</option>
          </select>
        </div>
        <div class="col-span-2 sm:col-span-1 flex items-end">
          <button id="filter-reset" class="w-full bg-gray-500/80 hover:bg-gray-600 text-white px-6 py-4 rounded-2xl transition font-light text-base">
            Reset filters
          </button>
        </div>
      </div>
    </div>

    <!-- VIDEO GRID - 40 CARDS -->
    <section>
      <h2 class="text-3xl md:text-4xl font-light mb-12 text-center">Alle begeleide workouts</h2>

      <div id="video-grid" class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">

        <!-- === 1. YOGA - 10 video's === -->
        <div class="video-card bg-white rounded-3xl overflow-hidden shadow-xl border border-[#E8F4F1]"
             data-type="yoga" data-level="beginner" data-goal="ontspanning" data-duration="short"
             onclick="window.open('https://www.youtube.com/watch?v=v7AYKMP6rOE', '_blank')">
          <div class="relative h-56">
            <img src="https://i.ytimg.com/vi/v7AYKMP6rOE/hqdefault.jpg" class="w-full h-full object-cover">
            <div class="absolute inset-0 flex items-center justify-center">
              <div class="play-btn w-20 h-20 bg-white/85 rounded-full flex items-center justify-center shadow-2xl text-[#4A6B63] text-5xl">▶</div>
            </div>
          </div>
          <div class="p-6">
            <h3 class="text-xl font-light mb-2">20 min Ochtend Yoga Flow</h3>
            <div class="flex flex-wrap gap-2 mb-4 text-xs">
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">Yoga</span>
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">Beginner</span>
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">20 min</span>
            </div>
            <p class="text-[#6B8780] text-sm mb-4">Zachte start van de dag</p>
            <button class="w-full bg-[#B5D9CE] text-white py-3 rounded-xl hover:bg-[#A0C8BD] transition">Nu starten</button>
          </div>
        </div>

        <div class="video-card bg-white rounded-3xl overflow-hidden shadow-xl border border-[#E8F4F1]"
             data-type="yoga" data-level="intermediate" data-goal="mobiliteit" data-duration="medium"
             onclick="window.open('https://www.youtube.com/watch?v=6hZIzMpHl-c', '_blank')">
          <div class="relative h-56">
            <img src="https://i.ytimg.com/vi/6hZIzMpHl-c/hqdefault.jpg" class="w-full h-full object-cover">
            <div class="absolute inset-0 flex items-center justify-center">
              <div class="play-btn w-20 h-20 bg-white/85 rounded-full flex items-center justify-center shadow-2xl text-[#4A6B63] text-5xl">▶</div>
            </div>
          </div>
          <div class="p-6">
            <h3 class="text-xl font-light mb-2">35 min Yin Yoga Ontspanning</h3>
            <div class="flex flex-wrap gap-2 mb-4 text-xs">
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">Yoga</span>
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">Intermediate</span>
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">35 min</span>
            </div>
            <p class="text-[#6B8780] text-sm mb-4">Diepe stretches voor herstel</p>
            <button class="w-full bg-[#B5D9CE] text-white py-3 rounded-xl hover:bg-[#A0C8BD] transition">Nu starten</button>
          </div>
        </div>

        <div class="video-card bg-white rounded-3xl overflow-hidden shadow-xl border border-[#E8F4F1]"
             data-type="yoga" data-level="beginner" data-goal="ontspanning" data-duration="short"
             onclick="window.open('https://www.youtube.com/watch?v=9X0oJ1G0k2k', '_blank')">
          <div class="relative h-56">
            <img src="https://i.ytimg.com/vi/9X0oJ1G0k2k/hqdefault.jpg" class="w-full h-full object-cover">
            <div class="absolute inset-0 flex items-center justify-center">
              <div class="play-btn w-20 h-20 bg-white/85 rounded-full flex items-center justify-center shadow-2xl text-[#4A6B63] text-5xl">▶</div>
            </div>
          </div>
          <div class="p-6">
            <h3 class="text-xl font-light mb-2">15 min Gentle Yoga Beginners</h3>
            <div class="flex flex-wrap gap-2 mb-4 text-xs">
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">Yoga</span>
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">Beginner</span>
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">15 min</span>
            </div>
            <p class="text-[#6B8780] text-sm mb-4">Rustig en kalmerend</p>
            <button class="w-full bg-[#B5D9CE] text-white py-3 rounded-xl hover:bg-[#A0C8BD] transition">Nu starten</button>
          </div>
        </div>

        <div class="video-card bg-white rounded-3xl overflow-hidden shadow-xl border border-[#E8F4F1]"
             data-type="yoga" data-level="advanced" data-goal="kracht" data-duration="medium"
             onclick="window.open('https://www.youtube.com/watch?v=3p8EBV8v3m8', '_blank')">
          <div class="relative h-56">
            <img src="https://i.ytimg.com/vi/3p8EBV8v3m8/hqdefault.jpg" class="w-full h-full object-cover">
            <div class="absolute inset-0 flex items-center justify-center">
              <div class="play-btn w-20 h-20 bg-white/85 rounded-full flex items-center justify-center shadow-2xl text-[#4A6B63] text-5xl">▶</div>
            </div>
          </div>
          <div class="p-6">
            <h3 class="text-xl font-light mb-2">30 min Power Vinyasa Flow</h3>
            <div class="flex flex-wrap gap-2 mb-4 text-xs">
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">Yoga</span>
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">Advanced</span>
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">30 min</span>
            </div>
            <p class="text-[#6B8780] text-sm mb-4">Intensieve kracht flow</p>
            <button class="w-full bg-[#B5D9CE] text-white py-3 rounded-xl hover:bg-[#A0C8BD] transition">Nu starten</button>
          </div>
        </div>

        <div class="video-card bg-white rounded-3xl overflow-hidden shadow-xl border border-[#E8F4F1]"
             data-type="yoga" data-level="intermediate" data-goal="ontspanning" data-duration="medium"
             onclick="window.open('https://www.youtube.com/watch?v=COp7BR_Dvps', '_blank')">
          <div class="relative h-56">
            <img src="https://i.ytimg.com/vi/COp7BR_Dvps/hqdefault.jpg" class="w-full h-full object-cover">
            <div class="absolute inset-0 flex items-center justify-center">
              <div class="play-btn w-20 h-20 bg-white/85 rounded-full flex items-center justify-center shadow-2xl text-[#4A6B63] text-5xl">▶</div>
            </div>
          </div>
          <div class="p-6">
            <h3 class="text-xl font-light mb-2">25 min Hatha Yoga Balans</h3>
            <div class="flex flex-wrap gap-2 mb-4 text-xs">
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">Yoga</span>
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">Intermediate</span>
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">25 min</span>
            </div>
            <p class="text-[#6B8780] text-sm mb-4">Rustige klassieke balans</p>
            <button class="w-full bg-[#B5D9CE] text-white py-3 rounded-xl hover:bg-[#A0C8BD] transition">Nu starten</button>
          </div>
        </div>

        <div class="video-card bg-white rounded-3xl overflow-hidden shadow-xl border border-[#E8F4F1]"
             data-type="yoga" data-level="beginner" data-goal="mobiliteit" data-duration="short"
             onclick="window.open('https://www.youtube.com/watch?v=sTANio_2E0Q', '_blank')">
          <div class="relative h-56">
            <img src="https://i.ytimg.com/vi/sTANio_2E0Q/hqdefault.jpg" class="w-full h-full object-cover">
            <div class="absolute inset-0 flex items-center justify-center">
              <div class="play-btn w-20 h-20 bg-white/85 rounded-full flex items-center justify-center shadow-2xl text-[#4A6B63] text-5xl">▶</div>
            </div>
            <div class="premium-lock">🔒 Premium</div>
          </div>
          <div class="p-6">
            <h3 class="text-xl font-light mb-2">10 min Yoga Stretching</h3>
            <div class="flex flex-wrap gap-2 mb-4 text-xs">
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">Yoga</span>
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">Beginner</span>
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">10 min</span>
            </div>
            <p class="text-[#6B8780] text-sm mb-4">Dagelijkse stretch routine</p>
<button class="w-full bg-[#6B8780] text-white py-3 rounded-xl hover:bg-[#4A6B63] transition"
        onclick="<?php if (!isset($_SESSION['premium']) || $_SESSION['premium'] === false): ?>
                 alert('You need a premium membership to watch this video!');
                 return false;
                 <?php endif; ?>">
    Bekijk (lidmaatschap)
</button>          </div>
        </div>

        <div class="video-card bg-white rounded-3xl overflow-hidden shadow-xl border border-[#E8F4F1]"
             data-type="yoga" data-level="intermediate" data-goal="kracht" data-duration="medium"
             onclick="window.open('https://www.youtube.com/watch?v=UEEsdXn8oG8', '_blank')">
          <div class="relative h-56">
            <img src="https://i.ytimg.com/vi/UEEsdXn8oG8/hqdefault.jpg" class="w-full h-full object-cover">
            <div class="absolute inset-0 flex items-center justify-center">
              <div class="play-btn w-20 h-20 bg-white/85 rounded-full flex items-center justify-center shadow-2xl text-[#4A6B63] text-5xl">▶</div>
            </div>
          </div>
          <div class="p-6">
            <h3 class="text-xl font-light mb-2">20 min Core Yoga Workout</h3>
            <div class="flex flex-wrap gap-2 mb-4 text-xs">
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">Yoga</span>
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">Intermediate</span>
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">20 min</span>
            </div>
            <p class="text-[#6B8780] text-sm mb-4">Versterk je kern</p>
            <button class="w-full bg-[#B5D9CE] text-white py-3 rounded-xl hover:bg-[#A0C8BD] transition">Nu starten</button>
          </div>
        </div>

        <div class="video-card bg-white rounded-3xl overflow-hidden shadow-xl border border-[#E8F4F1]"
             data-type="yoga" data-level="beginner" data-goal="ontspanning" data-duration="medium"
             onclick="window.open('https://www.youtube.com/watch?v=BiWDsfZ3zbo', '_blank')">
          <div class="relative h-56">
            <img src="https://i.ytimg.com/vi/BiWDsfZ3zbo/hqdefault.jpg" class="w-full h-full object-cover">
            <div class="absolute inset-0 flex items-center justify-center">
              <div class="play-btn w-20 h-20 bg-white/85 rounded-full flex items-center justify-center shadow-2xl text-[#4A6B63] text-5xl">▶</div>
            </div>
          </div>
          <div class="p-6">
            <h3 class="text-xl font-light mb-2">30 min Avond Yoga voor Slapen</h3>
            <div class="flex flex-wrap gap-2 mb-4 text-xs">
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">Yoga</span>
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">Beginner</span>
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">30 min</span>
            </div>
            <p class="text-[#6B8780] text-sm mb-4">Kalm voor een goede nacht</p>
            <button class="w-full bg-[#B5D9CE] text-white py-3 rounded-xl hover:bg-[#A0C8BD] transition">Nu starten</button>
          </div>
        </div>

        <div class="video-card bg-white rounded-3xl overflow-hidden shadow-xl border border-[#E8F4F1]"
             data-type="yoga" data-level="advanced" data-goal="mobiliteit" data-duration="long"
             onclick="window.open('https://www.youtube.com/watch?v=Yzm3fA2HhkQ', '_blank')">
          <div class="relative h-56">
            <img src="https://i.ytimg.com/vi/Yzm3fA2HhkQ/hqdefault.jpg" class="w-full h-full object-cover">
            <div class="absolute inset-0 flex items-center justify-center">
              <div class="play-btn w-20 h-20 bg-white/85 rounded-full flex items-center justify-center shadow-2xl text-[#4A6B63] text-5xl">▶</div>
            </div>
            <div class="premium-lock">🔒 Premium</div>
          </div>
          <div class="p-6">
            <h3 class="text-xl font-light mb-2">45 min Deep Stretch Yoga</h3>
            <div class="flex flex-wrap gap-2 mb-4 text-xs">
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">Yoga</span>
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">Advanced</span>
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">45 min</span>
            </div>
            <p class="text-[#6B8780] text-sm mb-4">Maximale flexibiliteit</p>
<button class="w-full bg-[#6B8780] text-white py-3 rounded-xl hover:bg-[#4A6B63] transition"
        onclick="<?php if (!isset($_SESSION['premium']) || $_SESSION['premium'] === false): ?>
                 alert('You need a premium membership to watch this video!');
                 return false;
                 <?php endif; ?>">
    Bekijk (lidmaatschap)
</button>          </div>
        </div>

        <div class="video-card bg-white rounded-3xl overflow-hidden shadow-xl border border-[#E8F4F1]"
             data-type="yoga" data-level="intermediate" data-goal="ontspanning" data-duration="short"
             onclick="window.open('https://www.youtube.com/watch?v=g_tea8ZNk5A', '_blank')">
          <div class="relative h-56">
            <img src="https://i.ytimg.com/vi/g_tea8ZNk5A/hqdefault.jpg" class="w-full h-full object-cover">
            <div class="absolute inset-0 flex items-center justify-center">
              <div class="play-btn w-20 h-20 bg-white/85 rounded-full flex items-center justify-center shadow-2xl text-[#4A6B63] text-5xl">▶</div>
            </div>
          </div>
          <div class="p-6">
            <h3 class="text-xl font-light mb-2">15 min Stoel Yoga Kantoor</h3>
            <div class="flex flex-wrap gap-2 mb-4 text-xs">
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">Yoga</span>
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">Intermediate</span>
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">15 min</span>
            </div>
            <p class="text-[#6B8780] text-sm mb-4">Yoga zonder mat</p>
            <button class="w-full bg-[#B5D9CE] text-white py-3 rounded-xl hover:bg-[#A0C8BD] transition">Nu starten</button>
          </div>
        </div>

        <div class="video-card bg-white rounded-3xl overflow-hidden shadow-xl border border-[#E8F4F1]"
             data-type="yoga" data-level="beginner" data-goal="mobiliteit" data-duration="short"
             onclick="window.open('https://www.youtube.com/watch?v=sTANio_2E0Q', '_blank')">
          <div class="relative h-56">
            <img src="https://i.ytimg.com/vi/sTANio_2E0Q/hqdefault.jpg" class="w-full h-full object-cover">
            <div class="absolute inset-0 flex items-center justify-center">
              <div class="play-btn w-20 h-20 bg-white/85 rounded-full flex items-center justify-center shadow-2xl text-[#4A6B63] text-5xl">▶</div>
            </div>
          </div>
          <div class="p-6">
            <h3 class="text-xl font-light mb-2">10 min Yoga Stretching Routine</h3>
            <div class="flex flex-wrap gap-2 mb-4 text-xs">
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">Yoga</span>
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">Beginner</span>
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">10 min</span>
            </div>
            <p class="text-[#6B8780] text-sm mb-4">Dagelijkse stretch</p>
            <button class="w-full bg-[#B5D9CE] text-white py-3 rounded-xl hover:bg-[#A0C8BD] transition">Nu starten</button>
          </div>
        </div>

        <div class="video-card bg-white rounded-3xl overflow-hidden shadow-xl border border-[#E8F4F1]"
             data-type="yoga" data-level="intermediate" data-goal="kracht" data-duration="medium"
             onclick="window.open('https://www.youtube.com/watch?v=UEEsdXn8oG8', '_blank')">
          <div class="relative h-56">
            <img src="https://i.ytimg.com/vi/UEEsdXn8oG8/hqdefault.jpg" class="w-full h-full object-cover">
            <div class="absolute inset-0 flex items-center justify-center">
              <div class="play-btn w-20 h-20 bg-white/85 rounded-full flex items-center justify-center shadow-2xl text-[#4A6B63] text-5xl">▶</div>
            </div>
          </div>
          <div class="p-6">
            <h3 class="text-xl font-light mb-2">20 min Core Yoga Workout</h3>
            <div class="flex flex-wrap gap-2 mb-4 text-xs">
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">Yoga</span>
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">Intermediate</span>
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">20 min</span>
            </div>
            <p class="text-[#6B8780] text-sm mb-4">Versterk je kern</p>
            <button class="w-full bg-[#B5D9CE] text-white py-3 rounded-xl hover:bg-[#A0C8BD] transition">Nu starten</button>
          </div>
        </div>

        <!-- === HERSTEL - 10 video's === -->
        <div class="video-card bg-white rounded-3xl overflow-hidden shadow-xl border border-[#E8F4F1] hidden-card"
             data-type="herstel" data-level="beginner" data-goal="herstel" data-duration="short"
             onclick="window.open('https://www.youtube.com/watch?v=4pKly2JojMw', '_blank')">
          <div class="relative h-56">
            <img src="https://i.ytimg.com/vi/4pKly2JojMw/hqdefault.jpg" class="w-full h-full object-cover">
            <div class="absolute inset-0 flex items-center justify-center">
              <div class="play-btn w-20 h-20 bg-white/85 rounded-full flex items-center justify-center shadow-2xl text-[#4A6B63] text-5xl">▶</div>
            </div>
            <div class="premium-lock">🔒 Premium</div>
          </div>
          <div class="p-6">
            <h3 class="text-xl font-light mb-2">15 min Rug & Nek Ontspanning</h3>
            <div class="flex flex-wrap gap-2 mb-4 text-xs">
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">Herstel</span>
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">Beginner</span>
              <span class="px-3 py-1 bg-[#E8F4F1] rounded-full">15 min</span>
            </div>
            <p class="text-[#6B8780] text-sm mb-4">Ideaal bij spanning</p>
<button class="w-full bg-[#6B8780] text-white py-3 rounded-xl hover:bg-[#4A6B63] transition"
        onclick="<?php if (!isset($_SESSION['premium']) || $_SESSION['premium'] === false): ?>
                 alert('You need a premium membership to watch this video!');
                 return false;
                 <?php endif; ?>">
    Bekijk (lidmaatschap)
</button>          </div>
        </div>

        <!-- === Nog 9 Herstel kaarten === -->
        <!-- Kopieer bovenstaand blok 9× en verander alleen youtube_id, titel, tags en data -->

        <!-- === FYSIO - 10 video's === -->
        <!-- === VERSTERKING - 10 video's === -->
        <!-- Vul op dezelfde manier aan -->

      </div>
    </section>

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

  <script>
    const filters = {
      type: document.getElementById('filter-type'),
      level: document.getElementById('filter-level'),
      goal: document.getElementById('filter-goal'),
      duration: document.getElementById('filter-duration')
    };

    const resetBtn = document.getElementById('filter-reset');
    const cards = document.querySelectorAll('.video-card');

    function filterVideos() {
      const values = {
        type: filters.type.value.toLowerCase(),
        level: filters.level.value.toLowerCase(),
        goal: filters.goal.value.toLowerCase(),
        duration: filters.duration.value.toLowerCase()
      };

      cards.forEach(card => {
        const t = card.dataset.type?.toLowerCase() || '';
        const l = card.dataset.level?.toLowerCase() || '';
        const g = card.dataset.goal?.toLowerCase() || '';
        const d = card.dataset.duration?.toLowerCase() || '';

        const match =
          (values.type === 'all' || t.includes(values.type)) &&
          (values.level === 'all' || l.includes(values.level)) &&
          (values.goal === 'all' || g.includes(values.goal)) &&
          (values.duration === 'all' || d.includes(values.duration));

        card.classList.toggle('hidden-card', !match);
      });
    }

    Object.values(filters).forEach(f => f.addEventListener('change', filterVideos));
    resetBtn.addEventListener('click', () => {
      Object.values(filters).forEach(f => f.value = 'all');
      filterVideos();
    });

    filterVideos();
  </script>

</body>
</html>