<section class="relative h-[420px] md:h-[480px] w-full overflow-hidden flex items-center rounded-2xl">
  
  <!-- Background Image -->
  <div class="absolute inset-0 ">
    <img 
      src="{{ asset('images/library.png') }}" 
      alt="Students"
      class="w-full h-full object-cover object-center"
    />

    <!-- Soft Overlay -->
    <div class="absolute inset-0 bg-gradient-to-r from-[#0c3b4d]/90 via-[#0c3b4d]/70 to-transparent"></div>
  </div>

  <!-- Content -->
  <div class="relative z-10 container mx-auto px-6 md:px-12 text-white">
    
    <div class="max-w-2xl">
      <h1 class="text-4xl md:text-6xl font-extrabold mb-4 leading-tight">
        About Us
      </h1>

      <p class="text-base md:text-xl text-gray-200 mb-8 leading-relaxed">
        Empowering the next generation of leaders through academic excellence, 
        innovative research, and a vibrant campus community dedicated to 
        shaping a better future.
      </p>

      <!-- Breadcrumb -->
      <div class="inline-flex items-center gap-2 bg-[#ff7e5a] px-6 py-2 rounded-full text-sm font-semibold shadow-md">
        <a href="/" class="hover:underline">Home</a>
        <span class="opacity-70">/</span>
        <span>About Us</span>
      </div>
    </div>

    <!-- Decorative Image -->
    <div class="absolute right-10 bottom-0 opacity-10 hidden lg:block">
      <img src="{{ asset('images/background.jpg') }}" alt="" class="w-80">
    </div>

  </div>
</section>
