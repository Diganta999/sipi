<section class="relative h-[80vh] w-full overflow-hidden rounded-2xl">
  <!-- Background Image -->
  <img 
    src="{{ asset('images/banner.png') }}" 
    alt="University Campus"
    class="absolute inset-0 h-full w-full object-cover rounded-2xl"
  />

  <!-- Overlay -->
  <div class="absolute inset-0 bg-black/50"></div>

  <!-- Content -->
  <div class="relative z-10 flex h-full items-center">
    <div class="container mx-auto px-6 md:px-12 max-w-3xl text-white">
      
      <span class="inline-flex items-center gap-2 text-sm uppercase tracking-widest text-purple-300">
        🎓 Future Starts Here
      </span>

      <h1 class="mt-4 text-4xl md:text-6xl font-bold leading-tight">
        SHYAMOLI IDEAL POLYTECHNIC <br />
        <span class="text-purple-400">INSTITUTE</span>
      </h1>

      <p class="mt-6 text-lg text-gray-200">
        Empowering students with world-class education, innovation,  
        and opportunities to shape a better future.
      </p>

      <div class="mt-8 flex flex-wrap gap-4">
        <a 
          href="#admission"
          class="rounded-lg bg-purple-600 px-6 py-3 font-semibold text-white hover:bg-purple-700 transition"
        >
          Apply Now
        </a>

        <a 
          href="#programs"
          class="rounded-lg border border-white/60 px-6 py-3 font-semibold text-white hover:bg-white hover:text-black transition"
        >
          View Programs
        </a>
      </div>

    </div>
  </div>
</section>
