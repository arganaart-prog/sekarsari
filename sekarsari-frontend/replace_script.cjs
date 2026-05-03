const fs = require('fs');
const filepath = 'd:\\\\Users\\\\project\\\\xampp\\\\htdocs\\\\sekarsari\\\\sekarsari-frontend\\\\pages\\\\index.vue';
let content = fs.readFileSync(filepath, 'utf8');

const targetStr = `          <div class="relative animate-on-scroll" style="animation-delay: 200ms">
            <div class="relative z-10">
              <img
                src="https://images.unsplash.com/photo-1577563908411-5077b6dc7624?auto=format&fit=crop&w=1470&q=80"
                alt="Order WhatsApp"
                class="w-full max-w-md mx-auto rounded-2xl shadow-2xl transform hover:scale-105 transition duration-500"
              />
            </div>

            <div
              class="absolute top-0 right-0 w-24 h-24 bg-yellow-200 rounded-full opacity-20 animate-pulse translate-x-1/4"
            ></div>
            <div
              class="absolute bottom-0 left-0 w-32 h-32 bg-pink-200 rounded-full opacity-20 animate-pulse -translate-x-1/4"
            ></div>
            <div
              class="absolute top-1/2 right-0 w-16 h-16 bg-green-200 rounded-full opacity-20 animate-bounce translate-x-1/4"
            ></div>
          </div>`;

const replacement = `          <div class="relative animate-on-scroll flex justify-center" style="animation-delay: 200ms">
            <div class="bg-[#FFF9FA] rounded-[2rem] p-8 pb-12 shadow-sm border border-pink-50 w-full max-w-[480px] relative mt-10 md:mt-0">
              
              <!-- Badge Top -->
              <div class="flex justify-center mb-4">
                <span class="bg-pink-100 text-[#843C52] text-[10px] font-bold px-4 py-1 rounded-full uppercase tracking-wider">
                  Cepat • Aman • Terpercaya
                </span>
              </div>

              <!-- Title -->
              <h3 class="text-2xl font-bold text-center text-[#843C52] mb-2">
                Pesanan Anda, Prioritas Kami
              </h3>
              <p class="text-center text-gray-500 text-sm mb-8">
                Setiap rangkaian dibuat dengan cinta,<br/>dikirim dengan tepat waktu.
              </p>

              <!-- Illustration Container -->
              <div class="relative flex justify-center items-end mt-12 md:mt-16">
                <!-- Arched Background -->
                <div class="absolute bottom-0 w-52 md:w-64 h-64 md:h-80 bg-pink-100 rounded-t-full -z-0"></div>
                
                <!-- Main Image -->
                <img src="/images/cat-bucket 1.png" alt="Rangkaian Bunga" class="relative z-10 w-56 md:w-64 object-contain drop-shadow-xl" />

                <!-- Floating Badges -->
                <div class="absolute -right-2 md:-right-12 top-4 md:top-10 flex flex-col gap-3 z-20 scale-90 md:scale-100 origin-right">
                  <!-- Badge 1 -->
                  <div class="bg-white rounded-xl p-3 shadow-lg border border-gray-50 flex items-center gap-3 transform hover:-translate-y-1 transition duration-300">
                    <div class="text-yellow-500 text-xl"><i class="ri-flashlight-fill"></i></div>
                    <div>
                      <h4 class="font-bold text-gray-800 text-sm leading-tight">3–5 Jam</h4>
                      <p class="text-[10px] text-gray-500">Pengiriman Cepat</p>
                    </div>
                  </div>
                  <!-- Badge 2 -->
                  <div class="bg-white rounded-xl p-3 shadow-lg border border-gray-50 flex items-center gap-3 transform hover:-translate-y-1 transition duration-300">
                    <div class="text-green-500 text-xl"><i class="ri-shield-check-fill"></i></div>
                    <div>
                      <h4 class="font-bold text-gray-800 text-sm leading-tight">100% Aman</h4>
                      <p class="text-[10px] text-gray-500">Pengiriman Terjamin</p>
                    </div>
                  </div>
                  <!-- Badge 3 -->
                  <div class="bg-white rounded-xl p-3 shadow-lg border border-gray-50 flex items-center gap-3 transform hover:-translate-y-1 transition duration-300">
                    <div class="text-pink-400 text-xl"><i class="ri-heart-pulse-fill"></i></div>
                    <div>
                      <h4 class="font-bold text-gray-800 text-sm leading-tight">Rangkaian Segar</h4>
                      <p class="text-[10px] text-gray-500">Kualitas Terbaik</p>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Rating Bottom -->
              <div class="mt-12 flex flex-col items-center justify-center text-center">
                <div class="flex items-center gap-2 mb-2">
                  <i class="ri-checkbox-circle-fill text-green-500 text-xl"></i>
                  <span class="text-sm font-semibold text-gray-700">4.8/5 <span class="font-normal text-gray-500">dari 2.500+ pelanggan puas</span></span>
                </div>
                <div class="flex text-yellow-400 text-lg">
                  <i class="ri-star-fill"></i>
                  <i class="ri-star-fill"></i>
                  <i class="ri-star-fill"></i>
                  <i class="ri-star-fill"></i>
                  <i class="ri-star-fill"></i>
                </div>
              </div>

            </div>
          </div>`;

// Normalize line endings
const normalize = str => str.replace(/\\r\\n/g, '\\n');
if (normalize(content).includes(normalize(targetStr))) {
    let newContent = normalize(content).replace(normalize(targetStr), replacement);
    fs.writeFileSync(filepath, newContent, 'utf8');
    console.log("Success");
} else {
    console.log("Target string not found in content. Please check exact match.");
}
