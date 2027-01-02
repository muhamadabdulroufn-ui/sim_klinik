    <!-- ========================================================
         LIGHTWEIGHT AI CHATBOT BUTTON (SVG ROBOT MASCOT)
         ======================================================== -->
    <div
        id="doctorRoamWrapper"
        class="fixed bottom-3 right-3 sm:bottom-5 sm:right-8 z-50 pointer-events-auto select-none cursor-pointer group"
        onclick="window.toggleDoctorChat(true)"
        title="Klik dr. Nusa untuk Tanya Jawab AI"
        role="button"
        aria-label="Buka Chatbot AI dr. Nusa"
    >
        <!-- Floating Speech Bubble -->
        <div
            id="doctorSpeechBubble"
            class="group/bubble absolute -top-9 sm:-top-11 right-0 z-50 transition-all duration-300 hover:scale-105 active:scale-95"
        >
            <div class="relative flex items-center gap-1.5 sm:gap-2 rounded-2xl bg-gradient-to-r from-[#122314]/95 via-[#1a331d]/95 to-[#273f2b]/95 border border-sprout/70 px-2.5 sm:px-3.5 py-1 sm:py-1.5 text-white shadow-[0_8px_30px_rgba(0,0,0,0.45)] backdrop-blur-xl whitespace-nowrap">
                <span class="size-1.5 sm:size-2 rounded-full bg-sprout animate-ping shrink-0"></span>
                <span class="text-[10px] sm:text-[11px] font-black tracking-tight text-white group-hover/bubble:text-sprout transition-colors">
                    Ada yang bisa dibantu? Chat AI
                </span>
                <button
                    type="button"
                    onclick="event.stopPropagation(); document.getElementById('doctorSpeechBubble').classList.add('hidden')"
                    class="ml-0.5 sm:ml-1 text-white/60 hover:text-white text-xs leading-none p-0.5 rounded-full hover:bg-white/10 cursor-pointer"
                    aria-label="Tutup pesan"
                >&times;</button>
                <div class="absolute -bottom-1.5 right-6 sm:right-7 size-3 rotate-45 bg-[#1a331d] border-r border-b border-sprout/70"></div>
            </div>
        </div>

        <!-- Lightweight Vector Chatbot Mascot (Neo-Botanical Palette + Fluid Responsive Size) -->
        <div class="w-[clamp(3.75rem,13vw,6.25rem)] h-[clamp(3.75rem,13vw,6.25rem)] drop-shadow-[0_12px_24px_rgba(18,35,20,0.32)] transition-transform duration-200 group-hover:-translate-y-1 group-hover:scale-105 group-active:scale-95">
            <svg viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg" class="size-full">
                <!-- Neo-Botanical Mint/Sage Circular Backdrop -->
                <circle cx="106" cy="108" r="78" fill="#D5ECCB" stroke="#68EF3F" stroke-opacity="0.45" stroke-width="2.5" />

                <!-- Clip Robot Inside Backdrop Bottom -->
                <defs>
                    <clipPath id="botCircleClip">
                        <circle cx="106" cy="108" r="78" />
                    </clipPath>
                </defs>

                <g clip-path="url(#botCircleClip)">
                    <!-- Waving Left Arm -->
                    <ellipse cx="64" cy="118" rx="11" ry="26" transform="rotate(-42 64 118)" fill="#E4E9DC" />
                    <ellipse cx="63" cy="117" rx="8" ry="23" transform="rotate(-42 63 117)" fill="#F2F5EB" />

                    <!-- Body / Torso -->
                    <rect x="66" y="114" width="76" height="86" rx="38" fill="#E4E9DC" />
                    <rect x="70" y="114" width="68" height="82" rx="34" fill="#FFFFFF" />

                    <!-- Sprout Green Chest Circle -->
                    <circle cx="104" cy="144" r="11" fill="#26A200" />
                    <circle cx="104" cy="144" r="6" fill="#68EF3F" />

                    <!-- Right Arm -->
                    <ellipse cx="145" cy="142" rx="11" ry="26" transform="rotate(-24 145 142)" fill="#DDE3D4" />
                    <ellipse cx="144" cy="141" rx="8" ry="23" transform="rotate(-24 144 141)" fill="#F2F5EB" />
                </g>

                <!-- Neck -->
                <rect x="97" y="102" width="14" height="12" rx="2" fill="#122314" />
                <rect x="92" y="110" width="24" height="5" rx="2.5" fill="#122314" />

                <!-- Headset Band -->
                <path d="M68 84C68 58 84 44 104 44C124 44 140 58 140 84" stroke="#122314" stroke-width="5.5" stroke-linecap="round" />

                <!-- Head Shell -->
                <rect x="73" y="51" width="62" height="54" rx="27" fill="#E4E9DC" />
                <rect x="76" y="53" width="56" height="49" rx="24.5" fill="#FFFFFF" />

                <!-- Forest Dark Visor Face -->
                <rect x="82" y="61" width="44" height="34" rx="16" fill="#122314" />

                <!-- Happy Smiling Sprout Green Eyes -->
                <path d="M89 75C90.5 71 96.5 71 98 75" stroke="#68EF3F" stroke-width="3.6" stroke-linecap="round" />
                <path d="M110 75C111.5 71 117.5 71 119 75" stroke="#68EF3F" stroke-width="3.6" stroke-linecap="round" />

                <!-- Sprout Green Smile -->
                <path d="M97.5 82H110.5C110.5 86.2 107.6 89.2 104 89.2C100.4 89.2 97.5 86.2 97.5 82Z" fill="#68EF3F" />

                <!-- Headset Ear Cups -->
                <rect x="65" y="70" width="9" height="20" rx="4.5" fill="#122314" />
                <rect x="63" y="74" width="4" height="12" rx="2" fill="#273F2B" />
                <rect x="134" y="70" width="9" height="20" rx="4.5" fill="#122314" />
                <rect x="141" y="74" width="4" height="12" rx="2" fill="#273F2B" />

                <!-- Verdant Green Speech Bubble Top-Left -->
                <rect x="14" y="22" width="62" height="36" rx="12" fill="#26A200" />
                <path d="M55 56L68 68L63 54Z" fill="#26A200" />
                <circle cx="31" cy="40" r="4.2" fill="#FFFFFF" />
                <circle cx="45" cy="40" r="4.2" fill="#FFFFFF" />
                <circle cx="59" cy="40" r="4.2" fill="#FFFFFF" />
            </svg>
        </div>
    </div>

    <!-- ========================================================
         MINIMALIST RIGHT-SIDE CHAT DRAWER / POP-UP
         ======================================================== -->
    <div 
        id="doctorChatDrawer"
        class="fixed bottom-24 right-4 sm:right-8 z-50 w-[380px] max-w-[calc(100vw-32px)] h-[580px] max-h-[82vh] flex flex-col rounded-3xl bg-gradient-to-b from-[#062417]/98 via-[#041a10]/98 to-[#020e09]/98 backdrop-blur-3xl border border-sprout/40 shadow-[0_25px_60px_rgba(0,0,0,0.7),0_0_40px_rgba(104,239,63,0.18)] overflow-hidden transition-all duration-300 ease-out opacity-0 pointer-events-none translate-y-8 scale-95"
    >
        <!-- Header -->
        <div class="flex items-center justify-between p-4 border-b border-sprout/20 bg-gradient-to-r from-[#0c3825]/90 via-[#072d1f]/90 to-[#031910]/90">
            <div class="flex items-center gap-3">
                <div class="relative size-10 rounded-full overflow-hidden border border-sprout/60 shadow-md">
                    <img src="/images/doctor-avatar.png" alt="dr. Nusa" class="size-full object-cover object-top scale-105">
                    <span class="absolute bottom-0 right-0 size-2.5 rounded-full bg-sprout border-2 border-[#072d1f]"></span>
                </div>
                <div>
                    <h3 class="text-sm font-black text-white flex items-center gap-1.5">
                        dr. Nusa AI
                        <span class="rounded-full bg-sprout/20 text-sprout border border-sprout/40 px-1.5 py-0.2 text-[9px] font-black uppercase">Resmi</span>
                    </h3>
                    <p class="text-[10px] text-fern/90 font-medium">Asisten Medis Klinik Pratama UNUSA</p>
                </div>
            </div>
            
            <div class="flex items-center gap-1">
                <button 
                    type="button"
                    onclick="window.toggleDoctorChat(false)"
                    class="size-8 rounded-full flex items-center justify-center text-white/70 hover:text-white hover:bg-white/10 transition-colors"
                    aria-label="Tutup Chat"
                >
                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>

        <!-- Quick Question Chips -->
        <div class="px-4 py-2.5 bg-black/30 border-b border-white/5 flex gap-1.5 overflow-x-auto no-scrollbar text-[11px]">
            <button type="button" onclick="window.sendDoctorMessage('Jadwal dokter dan jam pelayanan klinik')" class="shrink-0 px-2.5 py-1 rounded-full bg-emerald-950/80 hover:bg-sprout hover:text-forest text-sprout border border-sprout/30 transition-all font-semibold cursor-pointer">
                🩺 Jadwal Dokter
            </button>
            <button type="button" onclick="window.sendDoctorMessage('Bagaimana alur dan syarat pasien BPJS Kesehatan?')" class="shrink-0 px-2.5 py-1 rounded-full bg-emerald-950/80 hover:bg-sprout hover:text-forest text-sprout border border-sprout/30 transition-all font-semibold cursor-pointer">
                💳 Alur BPJS
            </button>
            <button type="button" onclick="window.sendDoctorMessage('Apa saja layanan poli yang tersedia?')" class="shrink-0 px-2.5 py-1 rounded-full bg-emerald-950/80 hover:bg-sprout hover:text-forest text-sprout border border-sprout/30 transition-all font-semibold cursor-pointer">
                🏥 Layanan Poli
            </button>
        </div>

        <!-- Messages Body -->
        <div id="doctorChatList" class="flex-1 overflow-y-auto p-4 space-y-3 scroll-smooth text-xs">
            <!-- Initial Welcome Message -->
            <div class="flex gap-2.5 items-end justify-start">
                <img src="/images/doctor-avatar.png" alt="dr. Nusa" class="size-7 rounded-full object-cover border border-sprout/60 shadow-sm shrink-0 mb-1">
                <div class="max-w-[85%] rounded-2xl rounded-bl-xs bg-emerald-950/90 border border-sprout/25 p-3.5 text-xs text-white/95 leading-relaxed shadow-lg">
                    <p class="font-bold text-sprout mb-1">Halo Civitas &amp; Pasien UNUSA! 👋</p>
                    <p>Saya <strong>dr. Nusa</strong>, asisten AI resmi Klinik Pratama UNUSA. Ada yang bisa saya bantu hari ini mengenai informasi layanan medis, jadwal dokter, pendaftaran BPJS, atau pemeriksaan kesehatan?</p>
                </div>
            </div>

            <!-- Typing indicator (hidden by default) -->
            <div id="doctorTypingIndicator" class="hidden flex gap-2.5 items-center justify-start">
                <img src="/images/doctor-avatar.png" alt="dr. Nusa" class="size-7 rounded-full object-cover border border-sprout/60 shadow-sm shrink-0">
                <div class="rounded-2xl rounded-bl-xs bg-emerald-950/60 border border-sprout/20 px-3.5 py-2 text-[11px] text-fern flex items-center gap-1.5 shadow-sm">
                    <span>dr. Nusa sedang mengetik</span>
                    <span class="flex gap-0.5">
                        <span class="size-1 rounded-full bg-sprout animate-bounce"></span>
                        <span class="size-1 rounded-full bg-sprout animate-bounce [animation-delay:0.15s]"></span>
                        <span class="size-1 rounded-full bg-sprout animate-bounce [animation-delay:0.3s]"></span>
                    </span>
                </div>
            </div>
        </div>

        <!-- Input Bar -->
        <div class="p-3 border-t border-sprout/20 bg-gradient-to-t from-black/80 to-[#072418]/90">
            <form onsubmit="event.preventDefault(); window.sendDoctorMessage();" class="flex items-center gap-2">
                <input 
                    type="text" 
                    id="doctorChatInput"
                    placeholder="Tulis pertanyaan Anda di sini..." 
                    autocomplete="off"
                    class="flex-1 rounded-full bg-white/10 hover:bg-white/15 focus:bg-white/20 border border-sprout/30 focus:border-sprout px-4 py-2.5 text-xs text-white placeholder-white/40 focus:outline-none transition-all"
                >
                <button 
                    type="submit" 
                    id="doctorChatSendBtn"
                    class="size-10 rounded-full bg-gradient-to-r from-sprout to-sproutWash hover:opacity-90 active:scale-95 text-forest flex items-center justify-center shadow-lg transition-transform shrink-0 font-bold cursor-pointer"
                    aria-label="Kirim Pesan"
                >
                    <svg class="size-4 ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </button>
            </form>
            <p class="text-[9px] text-white/40 text-center mt-2">
                Asisten AI informasi faskes &bull; Bukan pengganti diagnosis medis langsung
            </p>
        </div>
    </div>
