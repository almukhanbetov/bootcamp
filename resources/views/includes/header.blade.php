 <header class="sticky top-0 z-40 border-b border-white/10 bg-zinc-950/70 backdrop-blur">
     <div class="mx-auto max-w-7xl px-4 py-3">
         <div class="flex items-center justify-between gap-4">
             <div class="flex items-center gap-3">
                 <div class="flex h-9 w-9 items-center justify-center rounded-xl border border-white/10 bg-white/5">
                     <!-- logo placeholder -->
                     <span class="font-mono text-sm">ED</span>
                 </div>
                 <div>
                     <div class="flex items-center gap-2">
                         <span
                             class="inline-flex items-center gap-2 rounded-full border border-red-500/30 bg-red-500/10 px-2 py-1 text-xs font-semibold text-red-200">
                             <span class="h-2 w-2 rounded-full bg-red-500"></span>
                             LIVE
                         </span>
                         <h1 class="text-sm font-semibold tracking-tight">Live Calls</h1>
                     </div>
                     <p class="text-xs text-zinc-400">Talk to real engineers. Get a plan. Start building.</p>
                 </div>
             </div>

             <div class="flex items-center gap-2">
                 <div class="hidden md:flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-2">
                     <svg class="h-4 w-4 text-zinc-400" viewBox="0 0 24 24" fill="none">
                         <path d="M21 21l-4.3-4.3m1.8-5.2a7 7 0 11-14 0 7 7 0 0114 0z" stroke="currentColor"
                             stroke-width="1.5" stroke-linecap="round" />
                     </svg>
                     <input class="w-64 bg-transparent text-sm text-zinc-200 placeholder:text-zinc-500 outline-none"
                         placeholder="Search mentors, topics…" />
                 </div>

                 <button
                     class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-sm hover:bg-white/10">
                     <span class="text-zinc-300">🔔</span>
                     <span class="hidden sm:inline text-zinc-300">Notifications</span>
                 </button>
                 @auth                    
                    <a href="{{ url('/profile') }}" class="block rounded-xl px-3 py-2 text-sm hover:bg-white/5">
                        Профиль
                    </a>                        
                    <div class="my-2 h-px bg-white/10"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full text-left rounded-xl px-3 py-2 text-sm hover:bg-white/5 text-red-300">
                            Выйти
                        </button>
                    </form>                     
                     <button
                         class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-sm hover:bg-white/10">
                         <span
                             class="inline-flex h-6 w-6 items-center justify-center rounded-lg bg-emerald-500/15 text-emerald-200 text-xs font-semibold">MA</span>
                         <span class="hidden sm:inline text-zinc-200">Mukhtar</span>
                     </button>
                 @else
                     <a href="{{ route('login') }}"
                         class="inline-flex items-center gap-2 rounded-2xl bg-emerald-500/15 ring-1 ring-emerald-500/30 hover:bg-emerald-500/20 px-4 py-2 text-sm font-semibold text-emerald-200 transition">
                         Войти
                     </a>
                 @endauth

             </div>
         </div>
     </div>
 </header>
