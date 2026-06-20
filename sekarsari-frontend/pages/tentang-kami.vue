<template>
  <div class="about-page bg-[#fdfafb]">
    <Header />

    <!-- ═══ HERO SECTION ═══ -->
    <section class="relative overflow-hidden bg-[#fdfafb] border-b border-pink-50">
      <div class="absolute inset-0 z-0 pointer-events-none mix-blend-multiply opacity-50">
        <img
          src="/images/floating-petals.png"
          alt=""
          class="w-full h-full object-cover object-center scale-110"
        />
      </div>

      <div class="absolute top-0 left-0 w-[18rem] sm:w-[28rem] lg:w-[40rem] h-[18rem] sm:h-[28rem] lg:h-[40rem] bg-pink-100/40 rounded-full blur-[80px] lg:blur-[100px] -translate-x-1/2 -translate-y-1/2"></div>
      <div class="absolute bottom-0 right-0 w-[20rem] sm:w-[32rem] lg:w-[50rem] h-[20rem] sm:h-[32rem] lg:h-[50rem] bg-pink-100/50 rounded-full blur-[90px] lg:blur-[120px] translate-x-1/3 translate-y-1/3"></div>

      <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-20">
        <div class="min-h-[calc(100svh-64px)] lg:min-h-[720px] xl:min-h-[760px] 2xl:min-h-[820px] py-10 sm:py-14 lg:py-16 flex items-center">
          <div class="grid grid-cols-1 lg:grid-cols-2 items-center gap-8 lg:gap-10 xl:gap-16 w-full">
            
            <!-- LEFT TEXT -->
            <div class="relative z-20 text-center lg:text-left pt-4 lg:pt-0">
              <div class="inline-flex items-center justify-center lg:justify-start gap-2 mb-3 min-[1920px]:mb-6 animate-fade-in-up text-[#B45A72]">
                <span class="text-lg min-[1920px]:text-2xl">✿</span>
                <span class="text-[11px] sm:text-xs min-[1920px]:text-base font-extrabold tracking-[0.2em] uppercase">
                  Tentang Kami
                </span>
              </div>

              <h1
                class="text-[2.45rem] sm:text-5xl md:text-6xl lg:text-[4.25rem] xl:text-[4.8rem] 2xl:text-[5.4rem] min-[1920px]:text-[6.5rem] font-medium text-[#2d2d2d] mb-4 min-[1920px]:mb-8 leading-[1.05] animate-fade-in-up"
                style="font-family: 'Playfair Display', serif;"
              >
                Merangkai Keindahan,<br/>
                <span class="text-[#c16682] italic font-light tracking-tight">
                  Menyampaikan Perasaan
                </span>
              </h1>

              <p class="text-sm sm:text-base min-[1920px]:text-xl text-gray-500 leading-relaxed mb-6 min-[1920px]:mb-10 max-w-[420px] min-[1920px]:max-w-[600px] mx-auto lg:mx-0 animate-fade-in-up font-light">
                Setiap bunga yang kami rangkai bukan sekadar hadiah, tetapi pesan penuh makna untuk orang yang Anda sayangi.
              </p>

              <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3 min-[1920px]:gap-6 mb-6 min-[1920px]:mb-10 animate-fade-in-up">
                <NuxtLink
                  to="/kategori"
                  class="w-full sm:w-auto px-6 py-3 min-[1920px]:px-10 min-[1920px]:py-5 bg-[#B45A72] hover:bg-[#9a4a5f] text-white rounded-full transition-all flex items-center justify-center gap-3 font-medium text-sm min-[1920px]:text-lg shadow-md"
                >
                  Lihat Koleksi <span class="text-xl min-[1920px]:text-3xl leading-none font-light">→</span>
                </NuxtLink>

                <a
                  :href="waMainLink"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="w-full sm:w-auto px-6 py-3 min-[1920px]:px-10 min-[1920px]:py-5 bg-white border-2 border-pink-100 text-[#B45A72] hover:bg-pink-50 hover:border-pink-200 rounded-full transition-all flex items-center justify-center gap-2 font-medium text-sm min-[1920px]:text-lg shadow-sm"
                >
                  <i class="ri-whatsapp-line text-lg min-[1920px]:text-2xl"></i> Pesan Sekarang
                </a>
              </div>

              <div class="flex items-center justify-center lg:justify-start gap-4 min-[1920px]:gap-6 animate-fade-in-up">
                <div class="flex -space-x-2 min-[1920px]:-space-x-3">
                  <img src="https://ui-avatars.com/api/?name=A&background=F7DADA&color=A45F5F" alt="Customer" class="w-8 h-8 min-[1920px]:w-12 min-[1920px]:h-12 rounded-full border-[3px] border-[#fdfafb] shadow-sm" />
                  <img src="https://ui-avatars.com/api/?name=B&background=E9A6A6&color=ffffff" alt="Customer" class="w-8 h-8 min-[1920px]:w-12 min-[1920px]:h-12 rounded-full border-[3px] border-[#fdfafb] shadow-sm" />
                  <img src="https://ui-avatars.com/api/?name=C&background=e0d1d5&color=B45A72" alt="Customer" class="w-8 h-8 min-[1920px]:w-12 min-[1920px]:h-12 rounded-full border-[3px] border-[#fdfafb] shadow-sm" />
                </div>

                <div class="text-[12px] min-[1920px]:text-[16px] text-gray-500 leading-tight text-left">
                  <span class="font-bold text-gray-700">1000+ pelanggan puas</span><br/>
                  mempercayakan momen spesialnya kepada kami ✨
                </div>
              </div>
            </div>

            <!-- RIGHT IMAGE -->
            <div class="relative z-10 flex justify-center lg:justify-end animate-fade-in-up pointer-events-none">
              <img
                src="/images/about-hero.webp"
                alt="Premium Flower Bouquet"
                class="w-full max-w-[320px] sm:max-w-[420px] md:max-w-[500px] lg:max-w-[620px] xl:max-w-[700px] 2xl:max-w-[760px] min-[1920px]:max-w-[900px] object-contain drop-shadow-2xl lg:translate-x-8 xl:translate-x-14 min-[1920px]:translate-x-20"
              />
            </div>

          </div>
        </div>
      </div>
    </section>

    <!-- ═══ TENTANG SEKARSARI FLORIST (Editorial Style) ═══ -->
    <section class="py-16 sm:py-20 lg:py-28 xl:py-32 relative overflow-hidden bg-white">
      <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 items-center lg:items-start gap-12 lg:gap-16 xl:gap-24">
          
          <!-- Editorial Image Side -->
          <div class="lg:col-span-5 relative w-full max-w-[520px] mx-auto lg:max-w-none">
            <div class="relative w-full aspect-[4/5] rounded-t-[7rem] sm:rounded-t-[10rem] lg:rounded-t-[12rem] overflow-hidden shadow-2xl">
              <img src="/images/about-story.png" alt="Cerita Kami" class="w-full h-full object-cover" />
              <div class="absolute inset-0 bg-black/10 mix-blend-overlay"></div>
            </div>
            
            <!-- Minimalist Badge -->
            <div class="absolute -bottom-5 right-4 sm:-bottom-6 sm:-right-4 lg:-right-8 bg-white p-4 sm:p-5 rounded-full shadow-xl z-20 border border-gray-50 flex items-center justify-center w-24 h-24 sm:w-32 sm:h-32 animate-float">
              <div class="text-center">
                <div
                  class="text-xl sm:text-2xl font-bold text-[#843C52] leading-none mb-1"
                  style="font-family: 'Playfair Display', serif;"
                >
                  10+
                </div>
                <div class="text-[8px] sm:text-[9px] uppercase tracking-widest text-gray-400 font-semibold">
                  Tahun<br/>Karya
                </div>
              </div>
            </div>

            <!-- Dotted Grid Decoration -->
            <div class="hidden sm:block absolute -top-8 -left-8 lg:-top-10 lg:-left-10 w-32 h-32 lg:w-40 lg:h-40 z-[-1] opacity-40">
              <svg width="100%" height="100%" viewBox="0 0 100 100" fill="none">
                <pattern id="dotGrid1" x="0" y="0" width="15" height="15" patternUnits="userSpaceOnUse">
                  <circle cx="2" cy="2" r="2" fill="#B45A72" />
                </pattern>
                <rect width="100%" height="100%" fill="url(#dotGrid1)"/>
              </svg>
            </div>
          </div>
          
          <!-- Editorial Text Side -->
          <div class="lg:col-span-7 pt-4 lg:pt-10 xl:pt-16 text-center lg:text-left">
            <div class="flex items-center justify-center lg:justify-start gap-4 mb-5 sm:mb-6 min-[1920px]:mb-10">
              <div class="h-[1px] w-10 sm:w-12 min-[1920px]:w-16 bg-[#B45A72]"></div>
              <span class="text-[11px] sm:text-xs min-[1920px]:text-base font-semibold tracking-[0.24em] sm:tracking-[0.3em] uppercase text-[#B45A72]">
                Kisah Kami
              </span>
            </div>

            <h2
              class="text-[2.15rem] sm:text-5xl md:text-6xl lg:text-[4rem] xl:text-[4.6rem] min-[1920px]:text-[5.5rem] text-gray-900 leading-[1.08] mb-6 sm:mb-8 min-[1920px]:mb-12"
              style="font-family: 'Playfair Display', serif;"
            >
              Bukan Sekadar Bunga, <br/>
              <span class="italic font-light text-[#B45A72]">
                Ini Tentang Perasaan.
              </span>
            </h2>

            <div class="text-gray-600 space-y-5 sm:space-y-6 min-[1920px]:space-y-8 text-base sm:text-lg min-[1920px]:text-xl leading-relaxed font-light max-w-3xl min-[1920px]:max-w-4xl mx-auto lg:mx-0">
              <p class="text-left">
                <span
                  class="text-4xl sm:text-5xl min-[1920px]:text-6xl float-left mr-3 min-[1920px]:mr-4 font-medium text-[#B45A72] leading-none"
                  style="font-family: 'Playfair Display', serif;"
                >
                  S
                </span>ekarsari Florist lahir dari sebuah keyakinan sederhana: setiap momen berharga layak dirayakan dengan keindahan yang bermakna. Lebih dari sekadar toko bunga, kami adalah penyambung pesan tak terucap.
              </p>

              <p class="text-left">
                Baik itu cinta yang mekar, kebahagiaan yang membuncah, atau simpati yang mendalam, rangkaian kami didesain secara eksklusif untuk merepresentasikan emosi paling tulus dari hati Anda.
              </p>

              <p class="text-left">
                Dengan pemilihan flora berkualitas premium dan sentuhan tangan profesional, kami memastikan setiap kelopak tiba dengan kesegaran sempurna dan elegansi yang memukau.
              </p>
            </div>
            
            <!-- Signature / Brand Mark -->
            <div class="mt-8 sm:mt-12 pt-6 sm:pt-8 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-5">
              <div class="text-center sm:text-left">
                <div class="text-sm font-bold text-gray-800">Sekarsari Florist</div>
                <div class="text-xs text-gray-400">Est. 2016 • Malang, ID</div>
              </div>

              <img
                src="/images/logo-sekarsari.png"
                alt="Signature"
                class="h-9 sm:h-10 opacity-40 grayscale"
              />
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- ═══ LAYANAN PILIHAN - PREMIUM RESPONSIVE ═══ -->
    <section class="selected-services relative overflow-hidden bg-[#fffaf7] py-16 sm:py-20 lg:py-28 xl:py-32">
      <!-- Soft Background -->
      <div class="pointer-events-none absolute inset-0">
        <div class="absolute -top-24 left-[-8rem] h-[22rem] w-[22rem] rounded-full bg-pink-100/70 blur-[90px]"></div>
        <div class="absolute bottom-0 right-[-10rem] h-[26rem] w-[26rem] rounded-full bg-[#f1dfc8]/70 blur-[100px]"></div>
      </div>

      <div class="container relative z-10 mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mx-auto mb-10 max-w-2xl text-center sm:mb-14 lg:mb-16">
          <div class="mb-4 inline-flex items-center gap-3 rounded-full border border-pink-100 bg-white/70 px-4 py-2 shadow-sm backdrop-blur">
            <span class="h-1.5 w-1.5 rounded-full bg-[#B45A72]"></span>
            <span class="text-[11px] font-bold uppercase tracking-[0.24em] text-[#B45A72]">
              Layanan Sekarsari
            </span>
          </div>

          <h2
            class="text-[2.35rem] leading-[1.05] text-gray-900 sm:text-5xl lg:text-6xl"
            style="font-family: 'Playfair Display', serif;"
          >
            Layanan
            <span class="italic font-light text-[#B45A72]">Pilihan</span>
          </h2>

          <p class="mx-auto mt-4 max-w-xl text-sm leading-relaxed text-gray-500 sm:text-base">
            Pilihan layanan florist premium untuk membantu Anda mengirimkan pesan,
            rasa, dan perhatian dalam bentuk rangkaian bunga yang berkesan.
          </p>
        </div>

        <!-- Cards -->
        <div class="selected-services__grid">
          <article
            v-for="(svc, index) in services"
            :key="svc.title"
            class="selected-services__card group"
          >
            <div class="selected-services__image-wrap">
              <img
                :src="svc.image"
                :alt="svc.title"
                class="selected-services__image"
              />

              <div class="selected-services__overlay"></div>

              <div class="selected-services__number">
                0{{ index + 1 }}
              </div>
            </div>

            <div class="selected-services__content">
              <div class="selected-services__meta">
                <span>Layanan Premium</span>
                <span>•</span>
                <span>Sekarsari</span>
              </div>

              <h4
                class="selected-services__title"
                style="font-family: 'Playfair Display', serif;"
              >
                {{ svc.title }}
              </h4>

              <p class="selected-services__desc">
                {{ svc.desc }}
              </p>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- ═══ MENGAPA MEMILIH KAMI (High-Contrast Block) ═══ -->
    <section class="py-24 min-[1920px]:py-32 bg-[#843C52] relative overflow-hidden">
      <!-- Decorative background floral overlay -->
      <div class="absolute inset-0 opacity-[0.03] mix-blend-overlay">
         <img src="/images/bunga.jpeg" class="w-full h-full object-cover" />
      </div>
      
      <div class="container mx-auto px-6 relative z-10">
        <div class="flex flex-col lg:flex-row items-center gap-16 min-[1920px]:gap-24">
          <div class="lg:w-1/2">
             <div class="relative rounded-t-full p-2 border border-white/20 shadow-2xl">
               <img src="/images/why-choose-florist.webp" alt="Elegance" class="w-full aspect-[4/5] object-cover rounded-t-full" />
             </div>
          </div>
          <div class="lg:w-1/2 space-y-8 min-[1920px]:space-y-12 text-white">
            <h2 class="text-4xl md:text-5xl min-[1920px]:text-6xl leading-tight" style="font-family: 'Playfair Display', serif;">
              Mengapa <br/>
              <span class="italic font-light text-pink-200">Sekarsari Florist?</span>
            </h2>
            <div class="w-12 min-[1920px]:w-16 h-[1px] bg-pink-200/50"></div>
            <p class="text-white/80 text-lg min-[1920px]:text-2xl leading-relaxed font-light">
              Membangun reputasi melalui dedikasi dan kualitas. Kami memadukan seni merangkai dengan profesionalisme layanan untuk pengalaman yang tak terlupakan.
            </p>
            
            <ul class="space-y-6 min-[1920px]:space-y-8 pt-4 min-[1920px]:pt-8">
              <li class="flex items-start gap-4 min-[1920px]:gap-6">
                <span class="mt-1 text-pink-200"><i class="ri-check-line text-xl min-[1920px]:text-3xl"></i></span>
                <div>
                  <strong class="block text-lg min-[1920px]:text-2xl font-medium" style="font-family: 'Playfair Display', serif;">Produksi Cepat & Segar</strong>
                  <span class="text-sm min-[1920px]:text-lg text-white/70 font-light">Bunga segar harian yang dirangkai langsung setelah pesanan masuk.</span>
                </div>
              </li>
              <li class="flex items-start gap-4 min-[1920px]:gap-6">
                <span class="mt-1 text-pink-200"><i class="ri-check-line text-xl min-[1920px]:text-3xl"></i></span>
                <div>
                  <strong class="block text-lg min-[1920px]:text-2xl font-medium" style="font-family: 'Playfair Display', serif;">Varian Eksklusif</strong>
                  <span class="text-sm min-[1920px]:text-lg text-white/70 font-light">Ratusan desain premium untuk setiap kategori perayaan Anda.</span>
                </div>
              </li>
              <li class="flex items-start gap-4 min-[1920px]:gap-6">
                <span class="mt-1 text-pink-200"><i class="ri-check-line text-xl min-[1920px]:text-3xl"></i></span>
                <div>
                  <strong class="block text-lg min-[1920px]:text-2xl font-medium" style="font-family: 'Playfair Display', serif;">Jangkauan Pengiriman Luas</strong>
                  <span class="text-sm min-[1920px]:text-lg text-white/70 font-light">Layanan pengantaran aman dan tepat waktu ke seluruh area Malang.</span>
                </div>
              </li>
            </ul>
            
            <div class="pt-8 min-[1920px]:pt-12">
              <a :href="waMainLink" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-3 min-[1920px]:gap-4 px-8 py-4 min-[1920px]:px-10 min-[1920px]:py-5 bg-white text-[#843C52] rounded-none hover:bg-pink-50 transition-colors uppercase tracking-wider text-xs min-[1920px]:text-base font-bold shadow-xl hover:-translate-y-1">
                Hubungi Konsultan Kami <span class="min-[1920px]:text-xl">→</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ═══ NILAI EKSKLUSIF (Asymmetric Minimalist) ═══ -->
    <section class="py-24 min-[1920px]:py-32 bg-[#FAFAFA] relative border-t border-gray-100">
      <div class="container mx-auto px-6">
        <div class="flex flex-col lg:flex-row items-start gap-16 min-[1920px]:gap-24">
          <div class="lg:w-1/3">
            <h2 class="text-3xl lg:text-4xl min-[1920px]:text-6xl text-gray-900 leading-tight mb-4 min-[1920px]:mb-6" style="font-family: 'Playfair Display', serif;">
              <span class="italic text-[#B45A72]">Standar</span><br/>Ekselensi Kami
            </h2>
            <p class="text-gray-500 text-sm min-[1920px]:text-xl leading-relaxed mb-8">
              Kualitas tanpa kompromi dalam setiap aspek pelayanan.
            </p>
          </div>
          <div class="lg:w-2/3">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 min-[1920px]:gap-x-20 gap-y-16 min-[1920px]:gap-y-24">
              <!-- Item 1 -->
              <div class="relative pl-8 min-[1920px]:pl-12 border-l border-pink-200/60">
                <div class="absolute -left-3 min-[1920px]:-left-4 top-0 w-6 h-6 min-[1920px]:w-8 min-[1920px]:h-8 rounded-full bg-[#fdfafb] border border-pink-200 flex items-center justify-center text-[#B45A72] text-xs min-[1920px]:text-sm">✦</div>
                <h4 class="font-bold text-gray-900 text-lg min-[1920px]:text-2xl mb-2 min-[1920px]:mb-4" style="font-family: 'Playfair Display', serif;">Flora Premium</h4>
                <p class="text-gray-500 text-sm min-[1920px]:text-lg leading-relaxed">Seleksi ketat untuk memastikan hanya bunga segar dengan kualitas terbaik yang sampai ke tangan Anda.</p>
              </div>
              <!-- Item 2 -->
              <div class="relative pl-8 min-[1920px]:pl-12 border-l border-pink-200/60 md:mt-12 min-[1920px]:mt-20">
                <div class="absolute -left-3 min-[1920px]:-left-4 top-0 w-6 h-6 min-[1920px]:w-8 min-[1920px]:h-8 rounded-full bg-[#fdfafb] border border-pink-200 flex items-center justify-center text-[#B45A72] text-xs min-[1920px]:text-sm">✦</div>
                <h4 class="font-bold text-gray-900 text-lg min-[1920px]:text-2xl mb-2 min-[1920px]:mb-4" style="font-family: 'Playfair Display', serif;">Seni Merangkai</h4>
                <p class="text-gray-500 text-sm min-[1920px]:text-lg leading-relaxed">Desain artistik dan elegan yang disesuaikan secara personal untuk setiap klien eksklusif kami.</p>
              </div>
              <!-- Item 3 -->
              <div class="relative pl-8 min-[1920px]:pl-12 border-l border-pink-200/60">
                <div class="absolute -left-3 min-[1920px]:-left-4 top-0 w-6 h-6 min-[1920px]:w-8 min-[1920px]:h-8 rounded-full bg-[#fdfafb] border border-pink-200 flex items-center justify-center text-[#B45A72] text-xs min-[1920px]:text-sm">✦</div>
                <h4 class="font-bold text-gray-900 text-lg min-[1920px]:text-2xl mb-2 min-[1920px]:mb-4" style="font-family: 'Playfair Display', serif;">Pelayanan Personal</h4>
                <p class="text-gray-500 text-sm min-[1920px]:text-lg leading-relaxed">Komunikasi yang hangat dan responsif, menjadikan proses pemesanan senyaman mungkin.</p>
              </div>
              <!-- Item 4 -->
              <div class="relative pl-8 min-[1920px]:pl-12 border-l border-pink-200/60 md:mt-12 min-[1920px]:mt-20">
                <div class="absolute -left-3 min-[1920px]:-left-4 top-0 w-6 h-6 min-[1920px]:w-8 min-[1920px]:h-8 rounded-full bg-[#fdfafb] border border-pink-200 flex items-center justify-center text-[#B45A72] text-xs min-[1920px]:text-sm">✦</div>
                <h4 class="font-bold text-gray-900 text-lg min-[1920px]:text-2xl mb-2 min-[1920px]:mb-4" style="font-family: 'Playfair Display', serif;">Ketepatan Waktu</h4>
                <p class="text-gray-500 text-sm min-[1920px]:text-lg leading-relaxed">Integritas dalam pengiriman. Momen Anda terlalu berharga untuk sebuah keterlambatan.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ═══ TESTIMONIAL ═══ -->
    <ClientOnly>
      <Testimonials />
    </ClientOnly>

    <!-- ═══ GALERI ═══ -->
    <GallerySection />

    <!-- ═══ STATS BAR (Editorial Style) ═══ -->
    <section class="py-20 min-[1920px]:py-28 bg-white">
      <div class="container mx-auto px-6">
        <div class="flex flex-wrap justify-center divide-x divide-gray-200 border-y border-gray-100 py-12 min-[1920px]:py-16">
          <div v-for="(stat, index) in stats" :key="stat.label" class="w-1/2 md:w-1/4 px-4 text-center group">
            <div class="text-4xl md:text-5xl lg:text-6xl min-[1920px]:text-7xl text-[#843C52] mb-4 min-[1920px]:mb-6 transition-transform duration-500 group-hover:-translate-y-1" style="font-family: 'Playfair Display', serif;">{{ stat.value }}</div>
            <div class="text-xs min-[1920px]:text-sm tracking-[0.2em] uppercase text-gray-500 font-medium">{{ stat.label }}</div>
          </div>
        </div>
      </div>
    </section>

    <!-- ═══ CTA BOTTOM (Cinematic) ═══ -->
    <section class="py-32 min-[1920px]:py-48 relative bg-black flex items-center justify-center">
      <div class="absolute inset-0 z-0">
        <!-- Reusing a background image, darkened -->
        <img src="/images/bunga.jpeg" class="w-full h-full object-cover opacity-30 grayscale" />
        <div class="absolute inset-0 bg-gradient-to-t from-[#843C52]/90 via-black/60 to-[#843C52]/90"></div>
      </div>
      
      <div class="container mx-auto px-6 relative z-10 text-center text-white">
        <h2 class="text-4xl md:text-6xl min-[1920px]:text-7xl font-normal mb-6 min-[1920px]:mb-10 leading-tight" style="font-family: 'Playfair Display', serif;">
          Ciptakan <span class="italic text-pink-200">Keajaiban</span><br/>Hari Ini.
        </h2>
        <p class="text-white/80 text-lg min-[1920px]:text-2xl font-light max-w-xl min-[1920px]:max-w-4xl mx-auto mb-10 min-[1920px]:mb-14">
          Konsultasikan kebutuhan rangkaian bunga Anda kepada florist profesional kami. Kami siap mewujudkan visualisasi impian Anda.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 min-[1920px]:gap-6 justify-center">
          <a :href="waMainLink" target="_blank" rel="noopener noreferrer" class="px-10 py-4 min-[1920px]:px-14 min-[1920px]:py-6 bg-white text-[#843C52] hover:bg-pink-50 transition-all text-sm min-[1920px]:text-base uppercase tracking-widest font-semibold rounded-none">
            Pesan via WhatsApp
          </a>
          <NuxtLink to="/kategori" class="px-10 py-4 min-[1920px]:px-14 min-[1920px]:py-6 bg-transparent border border-white/30 text-white hover:bg-white/10 transition-all text-sm min-[1920px]:text-base uppercase tracking-widest font-semibold rounded-none">
            Lihat Koleksi
          </NuxtLink>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import Header from '~/components/Header.vue'
import GallerySection from '~/components/GallerySection.vue'
import Testimonials from '~/components/Testimonials.vue'

const { waMainLink } = useSiteConfig()

const config = useRuntimeConfig()

const aboutSchema = computed(() => {
  const biz = getBusinessSchema(config)
  let _host = null
  try { _host = useRequestURL().host } catch (e) {}
  const siteUrl = resolveSiteUrl(config, _host)
  return {
    '@context': 'https://schema.org',
    '@graph': [
      biz,
      {
        '@type': 'AboutPage',
        '@id': `${siteUrl}/tentang-kami#webpage`,
        url: `${siteUrl}/tentang-kami`,
        name: 'Tentang Sekarsari Florist Malang | Toko Bunga Premium',
        description: 'Kenali Sekarsari Florist Malang, toko bunga premium untuk buket, karangan bunga, bunga papan, dekorasi acara, dan pengiriman bunga berkualitas.',
        mainEntity: {
          '@id': `${siteUrl}/#florist`
        }
      }
    ]
  }
})

useSeo({
  title: 'Tentang Sekarsari Florist Malang | Toko Bunga Premium',
  description: 'Kenali Sekarsari Florist Malang, toko bunga premium untuk buket, karangan bunga, bunga papan, dekorasi acara, dan pengiriman bunga berkualitas.',
  path: '/tentang-kami',
  image: '/images/about-hero.webp',
  schema: aboutSchema
})

const values = [
  { icon: 'ri-star-line', title: 'Kualitas Premium', desc: 'Kami selalu memilih bunga segar terbaik dengan standar premium.' },
  { icon: 'ri-heart-line', title: 'Kepercayaan Pelanggan', desc: 'Kami membangun kepercayaan pelanggan melalui pelayanan terbaik.' },
  { icon: 'ri-palette-line', title: 'Desain Elegan', desc: 'Setiap rangkaian didesain dengan sentuhan artistik dan elegan.' },
  { icon: 'ri-emotion-happy-line', title: 'Kepuasan Maksimal', desc: 'Kami berkomitmen menghadirkan kepuasan di setiap pesanan.' },
]

const services = [
  { image: '/images/layanan-unggulan/cards/card-delivery.webp', title: 'Pengiriman Cepat & Tepat Waktu', desc: 'Pesanan Anda dikirim dengan cepat dan aman untuk setiap jadwal.' },
  { image: '/images/layanan-unggulan/cards/card-professional.webp', title: 'Custom Design Sesuai Keinginan', desc: 'Kami menerima request desain sesuai referensi atau budget Anda.' },
  { image: '/images/layanan-unggulan/cards/card-fast.webp', title: 'Respon Cepat & Profesional', desc: 'Tim kami siap merespon dengan cepat melalui WhatsApp.' },
  { image: '/images/layanan-unggulan/cards/card-fresh.webp', title: 'Bunga Segar Berkualitas', desc: 'Kami hanya menggunakan bunga segar pilihan dengan standar terbaik.' },
]

const stats = [
  { value: '1000+', label: 'Pesanan Selesai' },
  { value: '500+', label: 'Pelanggan Puas' },
  { value: '5+', label: 'Tahun Pengalaman' },
  { value: '100%', label: 'Bunga Segar' },
]
</script>

<style scoped>
.about-page {
  overflow-x: hidden;
}

@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in-up {
  animation: fadeInUp 0.8s ease-out forwards;
  opacity: 0;
}

/* Float animation for badges */
@keyframes float {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-10px); }
}
.animate-float {
  animation: float 3s ease-in-out infinite;
}

@keyframes floatDelayed {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-8px); }
}
.animate-float-delayed {
  animation: floatDelayed 4s ease-in-out infinite;
  animation-delay: 1.5s;
}

.border-3 {
  border-width: 3px;
}

@media (max-width: 640px) {
  .animate-float {
    animation: none;
  }
}

/* =========================================================
   LAYANAN PILIHAN - PREMIUM RESPONSIVE
   ========================================================= */

.selected-services__grid {
  display: grid;
  grid-template-columns: 1fr;
  gap: 1rem;
}

.selected-services__card {
  overflow: hidden;
  border-radius: 1.75rem;
  background: rgba(255, 255, 255, 0.74);
  border: 1px solid rgba(238, 213, 221, 0.88);
  box-shadow:
    0 16px 42px rgba(132, 60, 82, 0.065),
    inset 0 1px 0 rgba(255, 255, 255, 0.8);
  backdrop-filter: blur(14px);
  transition:
    transform 0.35s ease,
    box-shadow 0.35s ease,
    border-color 0.35s ease;
}

.selected-services__card:hover {
  transform: translateY(-3px);
  border-color: rgba(180, 90, 114, 0.22);
  box-shadow:
    0 22px 52px rgba(132, 60, 82, 0.095),
    inset 0 1px 0 rgba(255, 255, 255, 0.9);
}

.selected-services__image-wrap {
  position: relative;
  aspect-ratio: 4 / 3;
  overflow: hidden;
  background: #f8eef2;
}

.selected-services__image {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.55s ease;
}

.selected-services__card:hover .selected-services__image {
  transform: scale(1.025);
}

.selected-services__overlay {
  position: absolute;
  inset: 0;
  background:
    linear-gradient(
      180deg,
      rgba(35, 20, 27, 0.02) 0%,
      rgba(35, 20, 27, 0.1) 55%,
      rgba(35, 20, 27, 0.24) 100%
    );
}

.selected-services__number {
  position: absolute;
  top: 1rem;
  left: 1rem;
  width: 3rem;
  height: 3rem;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.78);
  border: 1px solid rgba(255, 255, 255, 0.86);
  backdrop-filter: blur(12px);
  color: #843c52;
  display: flex;
  align-items: center;
  justify-content: center;
  font-family: 'Playfair Display', Georgia, serif;
  font-size: 1.15rem;
  font-weight: 600;
  box-shadow: 0 10px 24px rgba(50, 28, 36, 0.08);
}

.selected-services__content {
  padding: 1.25rem;
}

.selected-services__meta {
  display: flex;
  align-items: center;
  gap: 0.45rem;
  margin-bottom: 0.65rem;
  color: #b45a72;
  font-size: 0.68rem;
  font-weight: 800;
  letter-spacing: 0.14em;
  text-transform: uppercase;
}

.selected-services__title {
  margin: 0;
  color: #24171d;
  font-size: 1.45rem;
  font-weight: 700;
  line-height: 1.15;
  letter-spacing: -0.01em;
}

.selected-services__desc {
  margin: 0.75rem 0 0;
  color: #6f5c64;
  font-size: 0.9rem;
  line-height: 1.65;
}

/* Tablet */
@media (min-width: 640px) {
  .selected-services__grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1.25rem;
  }

  .selected-services__image-wrap {
    aspect-ratio: 3 / 4;
  }

  .selected-services__content {
    padding: 1.35rem;
  }
}

/* Desktop */
@media (min-width: 1024px) {
  .selected-services__grid {
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 1.35rem;
    align-items: start;
  }

  .selected-services__card:nth-child(even) {
    margin-top: 3rem;
  }

  .selected-services__image-wrap {
    aspect-ratio: 3 / 4;
  }

  .selected-services__title {
    font-size: 1.35rem;
  }

  .selected-services__desc {
    font-size: 0.86rem;
  }
}

/* Large Screen */
@media (min-width: 1440px) {
  .selected-services__grid {
    gap: 1.75rem;
  }

  .selected-services__card:nth-child(even) {
    margin-top: 4rem;
  }

  .selected-services__content {
    padding: 1.55rem;
  }

  .selected-services__title {
    font-size: 1.55rem;
  }

  .selected-services__desc {
    font-size: 0.92rem;
  }
}

/* Mobile */
@media (max-width: 639px) {
  .selected-services__card {
    border-radius: 1.45rem;
  }

  .selected-services__image-wrap {
    aspect-ratio: 16 / 11;
  }

  .selected-services__number {
    width: 2.65rem;
    height: 2.65rem;
    font-size: 1rem;
  }

  .selected-services__content {
    padding: 1.15rem;
  }

  .selected-services__title {
    font-size: 1.35rem;
  }

  .selected-services__desc {
    font-size: 0.86rem;
  }
}

/* Touch device: hover dimatikan agar mobile tetap profesional */
@media (hover: none) {
  .selected-services__card:hover {
    transform: none;
    box-shadow:
      0 16px 42px rgba(132, 60, 82, 0.065),
      inset 0 1px 0 rgba(255, 255, 255, 0.8);
  }

  .selected-services__card:hover .selected-services__image {
    transform: none;
  }
}
</style>
