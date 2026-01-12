  <aside class="lg:col-span-3">
      <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
          <div class="mb-3 flex items-center justify-between">
              <h2 class="text-sm font-semibold">Live Calls</h2>
              <span class="text-xs text-zinc-400">v1</span>
          </div>
          <nav class="space-y-1 text-sm">
              <a href="#" class="flex items-center justify-between rounded-xl bg-white/10 px-3 py-2 text-zinc-100">
                  <span class="flex items-center gap-2">
                      <span class="text-red-300">🔴</span>
                      Mentors Online
                  </span>
                  <span
                      class="rounded-full bg-emerald-500/15 px-2 py-0.5 text-xs font-semibold text-emerald-200">3</span>
              </a>
              <a href="{{ route('live-calls') }}"
                  class="flex items-center justify-between rounded-xl px-3 py-2 text-zinc-300 hover:bg-white/10">
                  <span class="flex items-center gap-2">
                      <span class="text-zinc-400">🧪</span>
                      Free Intro Call
                  </span>
                  <span class="text-xs text-zinc-500">15 min</span>
              </a>
              <a href="#"
                  class="flex items-center justify-between rounded-xl px-3 py-2 text-zinc-300 hover:bg-white/10">
                  <span class="flex items-center gap-2">
                      <span class="text-zinc-400">🎥</span>
                      Trial Lessons
                  </span>
                  <span class="text-xs text-zinc-500">Group</span>
              </a>
              <a href="#"
                  class="flex items-center justify-between rounded-xl px-3 py-2 text-zinc-300 hover:bg-white/10">
                  <span class="flex items-center gap-2">
                      <span class="text-zinc-400">📅</span>
                      My Scheduled Lessons
                  </span>
                  <span class="text-xs text-zinc-500">2</span>
              </a>
              <a href="#"
                  class="flex items-center justify-between rounded-xl px-3 py-2 text-zinc-300 hover:bg-white/10">
                  <span class="flex items-center gap-2">
                      <span class="text-zinc-400">🗂️</span>
                      Call History
                  </span>
              </a>
          </nav>
          <div class="mt-4 rounded-2xl border border-white/10 bg-zinc-950/30 p-4">
              <div class="flex items-start gap-3">
                  <div
                      class="mt-0.5 flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-500/15 text-emerald-200">
                      ⚡
                  </div>
                  <div>
                      <p class="text-sm font-semibold">Fast onboarding</p>
                      <p class="mt-1 text-xs text-zinc-400">
                          New user? Start a free call and we’ll recommend your best path.
                      </p>
                      <button
                          class="mt-3 inline-flex items-center justify-center rounded-xl bg-emerald-500 px-3 py-2 text-xs font-semibold text-zinc-950 hover:bg-emerald-400">
                          Start Free Intro
                      </button>
                  </div>
              </div>
          </div>
      </div>
  </aside>
